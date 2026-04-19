<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CartController extends Controller {

    public function show( Request $request ) {
        $cartItems = $request->session()->get( 'cart', [] );
        $products = Product::whereIn( 'id', array_keys( $cartItems ) )->get()->keyBy( 'id' );
        $totalPrice = $this->calculateTotalPrice( $cartItems, $products );

        // Stocker le total dans la session
        $request->session()->put( 'totalPrice', $totalPrice );

        return view( 'cart', compact( 'cartItems', 'products', 'totalPrice' ) );
    }


    public function addToCart( $id, Request $request ) {
        $cart = $request->session()->get( 'cart', [] );
        $product = Product::find( $id );

        if ( !$product ) {
            return response()->json( [ 'error' => 'Produit introuvable' ], 404 );
        }

        $cart[ $id ] = isset( $cart[ $id ] ) ? $cart[ $id ] + 1 : 1;
        $request->session()->put( 'cart', $cart );

        return response()->json( [
            'nb' => array_sum( $cart ),
            'newQuantity' => $cart[ $id ],
            'newTotal' => $cart[ $id ] * $product->prixUnit
        ] );
    }

    public function increaseQuantity($id, Request $request) {
        $cart = $request->session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id] += 1;
        }
        $request->session()->put('cart', $cart);

        $product = Product::find($id);
        $newTotalPrice = $this->calculateTotalPrice($cart);

        return response()->json([
            'newQuantity' => $cart[$id],
            'newTotal' => $cart[$id] * $product->prixUnit,
            'nb' => array_sum($cart),
            'totalPrice' => $newTotalPrice
        ]);
    }

    public function decreaseQuantity($id, Request $request) {
        $cart = $request->session()->get('cart', []);
        if (isset($cart[$id]) && $cart[$id] > 1) {
            $cart[$id] -= 1;
        }
        $request->session()->put('cart', $cart);

        $product = Product::find($id);
        $newTotalPrice = $this->calculateTotalPrice($cart);

        return response()->json([
            'newQuantity' => $cart[$id],
            'newTotal' => $cart[$id] * $product->prixUnit,
            'nb' => array_sum($cart),
            'totalPrice' => $newTotalPrice
        ]);
    }

    public function removeFromCart($id, Request $request) {
        $cart = $request->session()->get('cart', []);
        unset($cart[$id]);
        $request->session()->put('cart', $cart);

        $newTotalPrice = $this->calculateTotalPrice($cart);

        return response()->json([
            'nb' => array_sum($cart),
            'totalPrice' => $newTotalPrice
        ]);
    }

    private function calculateTotalPrice($cart) {
        $totalPrice = 0;
        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);
            $totalPrice += $product->prixUnit * $quantity;
        }
        session()->put('totalPrice', $totalPrice);
        return $totalPrice;
    }


    public function getTotalQuantity() {
        $cart = session()->get('cart', []);
        return response()->json(['totalQuantity' => array_sum($cart)]);
    }

}
