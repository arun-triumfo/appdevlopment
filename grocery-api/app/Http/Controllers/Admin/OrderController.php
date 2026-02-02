<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()->with(['user', 'items.product', 'payments']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                ->orWhere('shipping_email', 'like', '%' . $request->search . '%')
                ->orWhere('shipping_name', 'like', '%' . $request->search . '%');
        }

        $orders = $query->latest()->paginate(20);
        $users = User::where('role', 'customer')->orderBy('name')->get();

        return view('admin.orders.index', compact('orders', 'users'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.variant', 'payments', 'coupon', 'assignedTo']);
        $admins = User::whereIn('role', ['admin', 'sub_admin'])->orderBy('name')->get();

        return view('admin.orders.show', compact('order', 'admins'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,shipped,delivered,cancelled'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldStatus = $order->status;
        $order->update($validated);

        // Update timestamps based on status
        if ($validated['status'] === 'paid' && $oldStatus !== 'paid') {
            $order->update(['paid_at' => now()]);
        }

        if ($validated['status'] === 'shipped' && $oldStatus !== 'shipped') {
            $order->update(['shipped_at' => now()]);
        }

        if ($validated['status'] === 'delivered' && $oldStatus !== 'delivered') {
            $order->update(['delivered_at' => now()]);
        }

        if ($validated['status'] === 'cancelled' && $oldStatus !== 'cancelled') {
            $order->update(['cancelled_at' => now()]);
            
            // Restore stock
            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    $variant = \App\Models\ProductVariant::find($item->product_variant_id);
                    if ($variant) {
                        $variant->increment('stock_quantity', $item->quantity);
                    }
                }
            }
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }

    public function assign(Request $request, Order $order)
    {
        $validated = $request->validate([
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order assigned successfully.');
    }

    public function invoice(Order $order)
    {
        $order->load(['user', 'items.product', 'items.variant', 'payments', 'coupon']);
        
        return view('admin.orders.invoice', compact('order'));
    }
}
