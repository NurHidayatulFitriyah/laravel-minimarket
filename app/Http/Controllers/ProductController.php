<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the list of products.
     */
    public function index(): View
    {
        $products = Product::all();

        return view('admin.products', [
            'products' => $products,
        ]);
    }
}
