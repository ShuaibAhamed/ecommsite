<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function showOrder($product_id){
        if(Auth::user()->type !== 'buyer'){
            return redirect('/products');
        }

        $product = Product::findOrFail($product_id);
        return view('orders.place', compact('product'));
    }

    public function placeOrder(Request $request){
        if(Auth::user()->type !== 'buyer'){
            return redirect('/products');
        }

        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity'   => 'required|integer|min:5|max:100',
        ]);

        $product = Product::findOrFail($request->product_id);
        $total   = $product->product_price * $request->quantity;

        Order::create([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
            'quantity'   => $request->quantity,
            'price'      => $total,
        ]);

        return redirect('/products')->with('order_success', 'Your order for "'.$product->product_name.'" has been placed successfully!');
    }

    public function myOrders(){
        $orders = Order::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        return view('orders.index', compact('orders'));
    }
}
