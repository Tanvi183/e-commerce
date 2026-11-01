<?php

namespace App\Helpers;

use App\Models\OrderDetails;
use Cart;

class OrderHelper
{
    /** Put an order's items back in stock (used when an unshipped order is removed or its payment fails). */
    public static function restock($orderId): void
    {
        foreach (OrderDetails::where('order_id', $orderId)->with('product:id,stock')->get() as $row) {
            if ($row->product) {
                $row->product->increment('stock', $row->qty);
            }
        }
    }

    /** Cancel an unpaid gateway order once and release its stock. Paid orders are left alone. */
    public static function releaseFailedPayment($order): void
    {
        if (! $order || $order->payment_status === 'paid' || (int) $order->order_status === 11) {
            return;
        }
        self::restock($order->id);
        $order->order_status = 11;
        $order->payment_status = 'failed';
        $order->save();
        optional($order->payment)->update(['payment_status' => 'failed']);
    }

    public static function saveOrderDetails($order)
    {
        foreach (Cart::instance('shopping')->content() as $cart) {
            $detail = new OrderDetails();
            $detail->order_id = $order->id;
            $detail->product_id = $cart->id;
            $detail->product_name = $cart->name;
            $detail->purchase_price = $cart->options->purchase_price ?? null;
            $detail->sale_price = $cart->price;
            $detail->qty = $cart->qty;

            // 🟢 এই তিনটা গুরুত্বপূর্ণ লাইন
            $detail->product_color = $cart->options->color_id ?? null;
            $detail->product_size = $cart->options->size_id ?? null;
            $detail->variant_price_id = $cart->options->variant_price_id ?? null;

            $detail->save();
        }

        // ✅ সব অর্ডার হয়ে গেলে কার্ট খালি করে দাও
        Cart::instance('shopping')->destroy();
    }
}
