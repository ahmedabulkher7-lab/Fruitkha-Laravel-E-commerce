    <?php

    namespace App\Http\Controllers;

    use App\Http\Controllers\Controller;
    use App\Http\Requests\CheckoutRequest;
    use App\Models\Order;
    use App\Models\OrderItme;
    use App\Models\Product;
    use Illuminate\Http\Request;
    use Stripe\Checkout\Session;
    use Stripe\Stripe;

    class OrderController extends Controller
    {
        public function store( CheckoutRequest $request)
        {
            $cart = session()->get('cart', []);
            if (empty($cart)) {
                return redirect()->route('cart')->with('error', 'Your cart is empty.');
            }
            // حساب السعر الإجمالي
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $shipping = 45;
            $total = $subtotal + $shipping;
            // dd($total);
            // إنشاء الطلب
            $order = Order::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'total' => $total,
                'note' => $request->note,
                // 'user_id' => auth()->id(),
            ]);
            // dd($order);

            // حفظ المنتجات داخل الطلب
            foreach ($cart as $itme) {

        OrderItme::create([
            'order_id' => $order->id,
            'product_id' => $itme['id'],
            'quantity' => $itme['quantity'],
            'price' => $itme['price'],
        ]);


            // dd($cart);

    }

            // إنشاء جلسة دفع Stripe
            Stripe::setApiKey(config('services.stripe.secret'));
            $session = Session::create([
                'payment_method_types' => ['card'],

                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Order #' . $order->id,
                        ],
                        'unit_amount' => $total * 100,
                    ],
                    'quantity' => 1,
                ]],

                'mode' => 'payment',

                'success_url' => route('success', $order->id) . '?success=true',
                'cancel_url' => route('failed') . '?canceled=true',
            ]);
            // إعادة توجيه المستخدم إلى صفحة الدفع
            return redirect($session->url);
        }

    public function success($id)
    {
        $order = Order::findOrFail($id);

        // تحديث حالة الطلب إلى paid
        $order->update([
            'status' => 'paid'
        ]);

        foreach ($order->items as $item) {

            $product = Product::find($item->product_id);

            if ($product) {
                $product->decrement('stock', $item->quantity);
            }
        }

        session()->forget('cart');

        return view('success', compact('order'));
    }
    }
