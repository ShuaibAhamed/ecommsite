<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(){
        $products = Product::where('status','active')->get();
        return view('products.index', compact('products'));
    }

    public function create(){
        if(Auth::user()->type !== 'merchant'){
            return redirect('/products');
        }
        return view('products.create');
    }

    public function store(Request $request){
        if(Auth::user()->type !== 'merchant'){
            return redirect('/products');
        }

        $request->validate([
            'product_name'  => 'required|string|max:255',
            'product_price' => 'required|numeric|min:0',
            'product_stock' => 'required|integer|min:0',
            'quantity'      => 'required|integer|min:5|max:100',
            'status'        => 'required|in:active,inactive',
        ]);

        $image = null;
        $video = null;

        if($request->hasFile('product_img')){
            $image = $request->file('product_img')->store('products','public');
        }
        if($request->hasFile('product_video')){
            $video = $request->file('product_video')->store('videos','public');
        }

        Product::create([
            'user_id'       => Auth::id(),
            'product_name'  => $request->product_name,
            'product_price' => $request->product_price,
            'product_stock' => $request->product_stock,
            'product_image' => $image,
            'product_video' => $video,
            'quantity'      => $request->quantity,
            'status'        => $request->status,
        ]);

        return redirect('/products')->with('success','Product added successfully!');
    }
}
