<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of all orders for admin.
     */
  public function index(Request $request)
    {
        // Optional filtering
        $status = $request->get('status');

        $query = Order::with('user', 'items.product'); // eager load

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->orderBy('created_at', 'asc')->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }


public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,shipped,completed',
    ]);

    $order->update([
        'status' => $request->status,
    ]);

    return redirect()->route('admin.orders.index')->with('success', 'Order status updated successfully!');
}

public function userOrders()
{
    $orders = \App\Models\Order::where('user_id', auth()->id())
        ->with('items.product') // if you have relationships set up
        ->latest()
        ->get();

    return view('orders.user', compact('orders'));
}}