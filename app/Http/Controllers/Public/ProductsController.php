<?php

namespace App\Http\Controllers\Public;

use App\Models\Product;
use App\Http\Controllers\Controller;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::OrderBy('id', 'DESC')->paginate(2)->toArray();

        return response()->json([
            'total_count' => $products['total'],
            'limit'       => $products['per_page'],
            'pagination'  => [
                'next_page'    => $products['next_page_url'],
                'current_page' => $products['current_page']
            ],
            'data' => $products['data'],
        ], 200);
    }

    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) { abort(404); }
        return response()->json($product, 200);
    }
}