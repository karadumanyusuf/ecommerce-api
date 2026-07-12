<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'ILIKE', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        return $this->success(
            ProductResource::collection(
                $query->latest()->paginate(
                    $request->get('limit', 10)
                )
            ),
            'Products listed successfully.'
        );
    }

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());

        return $this->success(
            new ProductResource($product->load('category')),
            'Product created successfully.',
            201
        );
    }

    public function show(Product $product)
    {
        return $this->success(
            new ProductResource($product->load('category')),
            'Product details.'
        );
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return $this->success(
            new ProductResource($product->load('category')),
            'Product updated successfully.'
        );
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return $this->success(
            null,
            'Product deleted successfully.'
        );
    }
}
