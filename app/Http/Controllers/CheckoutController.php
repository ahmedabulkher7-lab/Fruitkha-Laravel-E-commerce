<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function checkout()
{

$cart = session('cart', []);

$subtotal = 0;

foreach($cart as $item){
$subtotal += $item['price'] * $item['quantity'];
}

$shipping = 45;
$total = $subtotal + $shipping;

return view('checkout', compact('cart','subtotal','shipping','total'));

}
}
