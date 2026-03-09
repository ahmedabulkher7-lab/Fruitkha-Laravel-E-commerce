<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();

        if ($payload['type'] == 'checkout.session.completed') {

            $session = $payload['data']['object'];

            $order_id = $session['metadata']['order_id'];

            $order = Order::find($order_id);

            if ($order) {

                $order->status = 'paid';
                $order->save();

                foreach ($order->items as $item) {

                    $product = Product::find($item->product_id);

                    if ($product) {
                        $product->decrement('stock', $item->quantity);
                    }
                }
            }
        }

        return response()->json(['status' => 'success']);
    }
}
