<?php

namespace App\Http\Controllers;

use App\Models\CarritoCompra;
use App\Models\DetallesPedidos;
use App\Models\Factura;
use App\Models\MetodoPago;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CarritoController extends Controller
{
    public function showProductsCatalog()
    {
        $productos = Producto::all();

        // Update Cart Number
        $userId = Auth::id();
        session(['cart' => CarritoCompra::where('usuario_id', $userId)->sum('cantidad')]);

        return view('comprar', compact('productos'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1'
        ]);

        $producto = Producto::find($request->producto_id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        if ($request->cantidad > $producto->cantidad) {
            return response()->json(['message' => 'Stock insuficiente'], 400);
        }

        $userId = Auth::id();
        $cartItem = CarritoCompra::where('usuario_id', $userId)
            ->where('producto_id', $producto->id)
            ->first();

        if ($cartItem) {
            if ($cartItem->cantidad + $request->cantidad <= $producto->cantidad) {
                $cartItem->update(['cantidad' => $cartItem->cantidad + $request->cantidad]);
            } else {
                return response()->json(['message' => 'No puedes añadir más productos de los que hay en stock'], 400);
            }
        } else {
            CarritoCompra::create([
                'usuario_id' => $userId,
                'producto_id' => $producto->id,
                'cantidad' => $request->cantidad
            ]);
        }

        // Actualizar el carrito
        $cartCount = CarritoCompra::where('usuario_id', $userId)->sum('cantidad');

        return response()->json([
            'message' => 'Producto agregado al carrito',
            'cartCount' => $cartCount
        ]);
    }


    public function showCart()
    {
        $userId = Auth::id();
        $cartItems = CarritoCompra::where('usuario_id', $userId)->with('producto')->get();
        $total = $cartItems->sum(fn($item) => $item->producto->precio * $item->cantidad);
        $metodosPago = MetodoPago::all();

        session(['cart' => CarritoCompra::where('usuario_id', $userId)->sum('cantidad')]);

        return view('carrito', compact('cartItems', 'total', 'metodosPago'));
    }

    public function updateQuantity(Request $request, $id)
    {
        $cartItem = CarritoCompra::findOrFail($id);
        $cartItem->update(['cantidad' => $request->cantidad]);

        return response()->json(['message' => 'Cantidad actualizada']);
    }

    public function removeFromCart($id)
    {
        $userId = Auth::id();
        CarritoCompra::where('id', $id)->where('usuario_id', $userId)->firstOrFail()->delete();

        return response()->json(['message' => 'Producto eliminado'], 200);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'metodo_pago_id' => 'required|in:1,2', // 1 = tarjeta, 2 = efectivo
        ]);

        $cartItems = CarritoCompra::where('usuario_id', Auth::id())->with('producto')->get();
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'El carrito está vacío.');
        }

        $total = $cartItems->sum(fn($item) => $item->producto->precio * $item->cantidad);

        // // 👉 If it's a card payment, redirect to Stripe
        // if ($request->metodo_pago_id == 1) {
        //     Stripe::setApiKey(config('services.stripe.secret'));

        //     $lineItems = $cartItems->map(function ($item) {
        //         return [
        //             'price_data' => [
        //                 'currency' => 'usd',
        //                 'product_data' => ['name' => $item->producto->nombre],
        //                 'unit_amount' => $item->producto->precio * 100,
        //             ],
        //             'quantity' => $item->cantidad,
        //         ];
        //     })->toArray();

        //     $session = Session::create([
        //         'payment_method_types' => ['card'],
        //         'line_items' => $lineItems,
        //         'mode' => 'payment',
        //         'success_url' => route('stripe.success'),
        //         'cancel_url' => route('stripe.cancel'),
        //         'metadata' => [
        //             'user_id' => Auth::id(),
        //             'metodo_pago_id' => $request->metodo_pago_id,
        //             'cart_total' => $total,
        //         ],
        //     ]);

        //     return redirect($session->url);
        // }

        // 👇 Cash Payment - continue with DB logic
        DB::beginTransaction();
        try {
            $pedido = Pedido::create([
                'usuario_id' => Auth::id(),
                'metodo_pago_id' => 2,
                'total' => $total,
                'fecha' => now(),
                'cantidad' => $cartItems->sum('cantidad'),
                'estado' => 'pendiente'
            ]);

            foreach ($cartItems as $item) {
                DetallesPedidos::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $item->producto_id,
                    'cantidad' => $item->cantidad,
                    'precio_unitario' => $item->producto->precio,
                    'subtotal' => $item->producto->precio * $item->cantidad
                ]);

                Producto::where('id', $item->producto_id)->decrement('cantidad', $item->cantidad);
            }

            CarritoCompra::where('usuario_id', Auth::id())->delete();

            DB::commit();
            return redirect()->route('pedidos.index')->with('success', 'Pedido realizado con pago en efectivo.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error en el proceso de pedido: ' . $e->getMessage());
        }
    }
}
