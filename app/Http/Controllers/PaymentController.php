<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Darryldecode\Cart\Facades\CartFacade as Cart; // Si vous utilisez un package comme 'gloudemans/cart' pour gérer le panier.

class PaymentController extends Controller
{
    // Afficher le formulaire de paiement
    public function checkout()
    {
        // Calculer le montant total du panier
        $totalPrice = Cart::getTotal(); // Si vous utilisez un package de gestion de panier
        // $totalPrice = 100; // Remplacer par le calcul réel du montant du panier

        return view('checkout', compact('totalPrice'));
    }

    // Traiter le paiement
    public function processPayment(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Panier Total',
                        ],
                        'unit_amount' => $request->amount * 100, // Montant en centimes
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.success'),
                'cancel_url' => route('payment.cancel'),
            ]);

            return redirect()->away($session->url);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la création de la session Stripe.');
        }
    }
}

