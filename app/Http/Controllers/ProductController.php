<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::get();
        return view('products',compact('product'));
    }

    public function create()
    {
        return view('add_product');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'cats'=>'required',
            'price'=>'required',
            'quantity'=>'required',
            'details'=>'required',
        ]);

        $product = Product::create([
            'name'=>$request->name,
            'cats'=>$request->cats,
            'price'=>$request->price,
            'quantity'=>$request->quantity,
            'details'=>$request->details
        ]);

        return redirect()->route('products');
    }
}
