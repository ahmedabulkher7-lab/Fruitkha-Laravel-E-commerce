<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductControlller extends Controller
{
    public function index($category_id = null)
    {
        if ($category_id) {
            $products = Product::where('category_id', $category_id)->get();
        } else {
            $products = Product::with('category')->get();
        }
        // dd($products);
        $categories = Category::all();
        return view('product', ['products' => $products, 'categories' => $categories]);
    }
    public function show_details($id)
    {   
        $product = Product::with('category')->findOrFail($id);
        ;   
        return view('product_details', ['product' => $product]);


        }

        public function search(Request $request)
        {
           $kayword = $request->kayword; 
            $products = Product::where('name', 'like', '%' . $kayword . '%')->get();

    $categories = Category::all();
    if ($products->isNotEmpty()) {
        return view('product', compact('products', 'categories'));
    } else {
        return view('product', compact('products', 'categories'))->with('message', 'No products found for the search keyword.');
    }
                }        }