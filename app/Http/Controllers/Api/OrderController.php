<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use App\Traits\ApiResponse;

class OrderController extends Controller
{
    use ApiResponse;

    public function checkout(OrderService $service)
    {
        $order = $service->checkout();

        return $this->success(
            new OrderResource($order),
            'Order created successfully.',
            201
        );
    }

    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth('api')->id())
            ->latest()
            ->get();

        return $this->success(
            OrderResource::collection($orders),
            'Orders retrieved successfully.'
        );
    }

    public function show(Order $order)
    {
        if ($order->user_id != auth('api')->id()) {

            return $this->error(
                'Unauthorized.',
                [],
                403
            );

        }

        return $this->success(
            new OrderResource(
                $order->load('items.product')
            ),
            'Order retrieved successfully.'
        );
    }
}
