<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index()
    {
        // Cache the product catalog in Redis for 60 seconds for lightning fast initial load
        $products = Cache::remember('all_products', 60, function () {
            return Product::all();
        });

        return response()->json($products);
    }
}
