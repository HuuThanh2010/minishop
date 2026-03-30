<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);
        if (! $order) {
            return redirect()->back()->with('error', 'Order not found');
        }

        $current = $order->status;
        $next = $request->input('status');

        // Define allowed forward transitions
        $transitions = [
            'pending' => ['pending', 'processing', 'cancelled'],
            'processing' => ['processing', 'done', 'cancelled'],
            'done' => ['done'],
            'cancelled' => ['cancelled'],
        ];

        if (! isset($transitions[$current]) || ! in_array($next, $transitions[$current])) {
            return redirect()->back()->with('error', "Invalid transition from {$current} to {$next}");
        }

        if ($next === $current) {
            return redirect()->back()->with('info', 'No change');
        }

        $order->status = $next;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated');
    }
}
