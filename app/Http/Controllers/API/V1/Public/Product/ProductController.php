<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\Public\Product;

use App\Core\Services\Product\ProductServices;
use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;

final class ProductController extends Controller
{
    public function __construct(private readonly ProductServices $productServices) {}

    public function index()
    {
        return $this->handleRequest(function () {
            $products = $this->productServices->index(active: true);

            return $this->sendPaginatedResponse(ProductResource::collection($products));
        });
    }

    public function show($id)
    {
        return $this->handleRequest(function () use ($id) {
            $product = $this->productServices->findById((int) $id, active: true);

            return $this->sendSuccessResponse(new ProductResource($product));
        });
    }
}
