<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $cart = session('cart', []);

        if (!is_array($cart) || empty($cart)) {
            return back()->with('status', hhLang(
                'Tas belanja Anda masih kosong.',
                'Your shopping bag is currently empty.'
            ));
        }

        $validated = $request->validate([
            'customer_name'    => ['required', 'string', 'max:120'],
            'customer_email'   => ['required', 'email', 'max:150'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'payment_method'   => ['required', 'in:bank_transfer,qris'],
            'payment_channel'  => ['nullable', 'string', 'max:50'],
            'payment_reference'=> ['nullable', 'string', 'max:100'],
        ]);

        $paymentMethod = $validated['payment_method'];
        $paymentChannel = $paymentMethod === 'qris'
            ? 'QRIS'
            : ($validated['payment_channel'] ?: 'BCA');

        try {
            $order = DB::transaction(function () use ($cart, $validated, $paymentMethod, $paymentChannel) {
                $subtotalIdr = 0;
                $orderItems = [];

                foreach ($cart as $item) {
                    $productId = (int) ($item['id'] ?? 0);
                    $qty = max(1, (int) ($item['qty'] ?? 1));

                    $product = Product::lockForUpdate()->findOrFail($productId);

                    if ((int) $product->stock < $qty) {
                        throw new \RuntimeException(hhLang(
                            'Stok tidak mencukupi untuk produk: ' . $product->name,
                            'Insufficient stock for piece: ' . $product->name
                        ));
                    }

                    $product->decrement('stock', $qty);

                    $unitPriceIdr = (int) $product->price_idr;
                    $lineTotalIdr = $unitPriceIdr * $qty;
                    $subtotalIdr += $lineTotalIdr;

                    $orderItems[] = [
                        'id'        => $product->id,
                        'name'      => $product->name,
                        'edition'   => $product->edition,
                        'price_idr' => $unitPriceIdr,
                        'qty'       => $qty,
                    ];
                }

                $orderCode = 'HH-' . strtoupper(Str::random(6));
                while (Order::where('order_code', $orderCode)->exists()) {
                    $orderCode = 'HH-' . strtoupper(Str::random(6));
                }

                return Order::create([
                    'order_code'        => $orderCode,
                    'customer_name'     => $validated['customer_name'],
                    'customer_email'    => $validated['customer_email'],
                    'shipping_address'  => $validated['shipping_address'],
                    'items'             => $orderItems,
                    'subtotal_idr'      => $subtotalIdr,
                    'payment_method'    => $paymentMethod,
                    'payment_channel'   => $paymentChannel,
                    'payment_reference' => $validated['payment_reference'] ?? null,
                    'status'            => 'pending_payment',
                ]);
            });
        } catch (\RuntimeException $e) {
            return redirect(url('/') . '#bag')->with('status', $e->getMessage());
        }

        session()->forget('cart');

        return redirect(url('/') . '?order_search=' . urlencode($order->order_code) . '#orders')
            ->with('status', hhLang(
                'Pesanan ' . $order->order_code . ' berhasil dibuat (' . $paymentChannel . '). Silakan selesaikan pembayaran.',
                'Order ' . $order->order_code . ' placed (' . $paymentChannel . '). Please complete your payment.'
            ));
    }
}