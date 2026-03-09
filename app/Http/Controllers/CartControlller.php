<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartControlller extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if($cart){
           
        
        $subtotal = 0;
        $shipping = 45;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $total = $subtotal + $shipping;

        return view('cart', compact('cart', 'subtotal', 'shipping', 'total'));
        }else{
            return view('empty_cart');
        }
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        $id = $request->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "id" => $id,
                "name" => $request->name,
                "quantity" => 1,
                "price" => $request->price,
                "image" => $request->image
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }
    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart');
    }
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        $quantity = max(1, $request->quantity);
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $quantity;
            session()->put('cart', $cart);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart');
    }
}
