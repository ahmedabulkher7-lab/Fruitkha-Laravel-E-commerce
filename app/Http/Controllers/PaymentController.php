<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
public function success($id)
{

$order = Order::findOrFail($id);

$order->status = 'paid';

$order->save();

session()->forget('cart');

return view('success', compact('order'));

}

public function failed()
{

return view('failed');

}

}
