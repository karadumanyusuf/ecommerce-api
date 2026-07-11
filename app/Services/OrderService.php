<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderService
{
    public function checkout()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', auth('api')->id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            throw new Exception('Your cart is empty.');
        }

        return DB::transaction(function () use ($cart) {

            $total = 0;

            foreach ($cart->items as $item) {

                if ($item->product->stock < $item->quantity) {
                    throw new Exception(
                        $item->product->name . ' is out of stock.'
                    );
                }

                $total += $item->product->price * $item->quantity;
            }

            $order = Order::create([
                'user_id' => auth('api')->id(),
                'total_price' => $total,
                'status' => 'pending'
            ]);

            foreach ($cart->items as $item) {

                $order->items()->create([

                    'product_id' => $item->product_id,

                    'quantity' => $item->quantity,

                    'price' => $item->product->price

                ]);

                $item->product->decrement(
                    'stock',
                    $item->quantity
                );
            }

            $cart->items()->delete();

            return $order->load('items.product');
        });
    }
}
