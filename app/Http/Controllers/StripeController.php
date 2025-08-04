<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeController extends Controller
{
    public function checkout()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'USD',
                    'product_data' => [
                        'name' => 'Pedido en Tienda Online',
                    ],
                    'unit_amount' => session('carrito_total', 0) * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('stripe.success'),
            'cancel_url' => route('stripe.cancel'),
        ]);
        return redirect($checkout_session->url);
    }
    public function success()
    {
        return redirect()->route('pedidos.index')->with('success', 'Pago con Stripe exitoso.');
    }
    public function cancel()
    {
        return redirect()->route('pedidos.index')->with('error', 'Pago cancelado.');
    }
}
