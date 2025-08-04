<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pedidos = Pedido::paginate(20);
        return view('pedidos.index', compact('pedidos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productos = Producto::all();
        return view('pedidos.create', compact('productos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pedido = Pedido::find($id);

        if (!$pedido) {
            return redirect()->route('pedidos.index')->with('message', 'Pedido no encontrado');
        }

        return view('pedidos.show', compact('pedido'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function makeInvoice(string $id)
    {
        // Iniciar transacción por seguridad
        DB::beginTransaction();

        try {
            // Buscar el pedido por ID
            $pedido = Pedido::findOrFail($id);

            // Crear la factura con los datos del pedido
            $factura = Factura::create([
                'usuario_id' => $pedido->usuario_id,
                'pedido_id' => $pedido->id,
                'metodo_pago_id' => $pedido->metodo_pago_id,
                'total' => $pedido->total,
                'fecha' => now(), // o Carbon::now() si prefieres usar Carbon explícitamente
            ]);
            $pedido->estado = 'facturado';
            $pedido->save();

            DB::commit();

            return redirect()->route('facturas.index')->with('message', 'Factura generada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error al generar la factura.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function cancelOrder(string $id)
    {
        $pedido = Pedido::find($id);

        if (!$pedido) {
            return redirect()->route('pedidos.index')->with('message', 'Pedido no encontrado');
        }
        DB::beginTransaction();
        try {
            // Actualizar el estado del pedido a 'cancelado'
            $pedido->estado = 'cancelado';
            $pedido->save();

            $detalles = $pedido->detalles;
            foreach ($detalles as $detalle) {
                // Actualizar el stock del producto
                $producto = Producto::find($detalle->producto_id);
                if ($producto) {
                    $producto->cantidad += $detalle->cantidad;
                    $producto->save();
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al cancelar el pedido: ' . $e->getMessage());
            return redirect()->route('pedidos.index')->with('message', 'Error al cancelar el pedido');
        }

        return redirect()->route('pedidos.index')->with('message', 'Pedido cancelado correctamente');
    }
}
