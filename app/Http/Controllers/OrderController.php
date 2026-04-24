<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // Mendapatkan peran user yang login
        $userRoles = Auth::user()->roles->pluck('role')->toArray();
        
        if(in_array('admin', $userRoles) || in_array('owner', $userRoles)){
            // Admin/Owner melihat semua pesanan
            $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
        }
        else{
            // Customer hanya melihat pesanan miliknya sendiri
            $orders = Order::with('user')->where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        }

        return view('store.orders', compact('orders', 'userRoles'));
    }

    public function order_details($order_id){
        $order = Order::with('user', 'order_details.product')->findOrFail($order_id);

        $userRoles = Auth::user()->roles->pluck('role')->toArray();
        if(Auth::id() != $order->user_id && !in_array('admin', $userRoles) && !in_array('owner', $userRoles)){
            abort(403);
        }

        return view('store.order_details', compact('order', 'userRoles'));
    }
}