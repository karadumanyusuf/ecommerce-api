<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Traits\ApiResponse;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Product;
use App\Models\CartItem;

class CartController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $cart = Cart::with('items.product')
            ->firstOrCreate([
                'user_id'=>auth('api')->id()
            ]);

        return $this->success(
            new CartResource($cart),
            'Cart retrieved successfully.'
        );
    }

    public function add(AddToCartRequest $request)
{
    $cart = Cart::firstOrCreate([
        'user_id' => auth('api')->id()
    ]);

    $product = Product::findOrFail($request->product_id);

    if ($product->stock < $request->quantity) {
        return $this->error(
            'Insufficient stock.',
            [],
            422
        );
    }

    $item = $cart->items()
        ->where('product_id', $product->id)
        ->first();

    if ($item) {

        if (($item->quantity + $request->quantity) > $product->stock) {
            return $this->error(
                'Insufficient stock.',
                [],
                422
            );
        }

        $item->increment('quantity', $request->quantity);

    } else {

        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
        ]);

    }

    return $this->success(
        new CartResource($cart->fresh('items.product')),
        'Product added to cart.'
    );
}
public function update(UpdateCartRequest $request, CartItem $item)
{
    $product = $item->product;

    if ($request->quantity > $product->stock) {

        return $this->error(
            'Insufficient stock.',
            [],
            422
        );

    }

    $item->update([
        'quantity' => $request->quantity
    ]);

    return $this->success(
        new CartResource(
            $item->cart->fresh('items.product')
        ),
        'Cart updated.'
    );
}
public function remove(CartItem $item)
{
    $cart = $item->cart;

    $item->delete();

    return $this->success(
        new CartResource(
            $cart->fresh('items.product')
        ),
        'Product removed.'
    );
}
public function clear()
{
    $cart = Cart::where(
        'user_id',
        auth('api')->id()
    )->first();

    if ($cart) {
        $cart->items()->delete();
    }

    return $this->success(
        null,
        'Cart cleared.'
    );
}
}
