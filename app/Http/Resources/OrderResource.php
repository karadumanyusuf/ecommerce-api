<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'status' => $this->status,

            'total_price' => $this->total_price,

            'created_at' => $this->created_at,

            'items' => $this->items->map(function ($item) {

                return [

                    'product_id' => $item->product_id,

                    'product_name' => $item->product->name,

                    'price' => $item->price,

                    'quantity' => $item->quantity,

                    'subtotal' => $item->price * $item->quantity

                ];

            })

        ];
    }
}
