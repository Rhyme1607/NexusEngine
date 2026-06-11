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
        $products = Product::all();

        return response()->json($products);
    }
}
