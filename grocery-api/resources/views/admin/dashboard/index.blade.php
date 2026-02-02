@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Products</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_products'] }}</p>
                    <p class="text-sm text-green-600 mt-1">{{ $stats['active_products'] }} active</p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-box text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Orders</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_orders'] }}</p>
                    <p class="text-sm text-blue-600 mt-1">{{ $stats['today_orders'] }} today</p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-shopping-cart text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Revenue</p>
                    <p class="text-3xl font-bold text-gray-800">${{ number_format($stats['total_revenue'], 2) }}</p>
                    <p class="text-sm text-green-600 mt-1">${{ number_format($stats['today_revenue'], 2) }} today</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-4">
                    <i class="fas fa-dollar-sign text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Low Stock Items</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['low_stock_items'] }}</p>
                    <p class="text-sm text-red-600 mt-1">Needs attention</p>
                </div>
                <div class="bg-red-100 rounded-full p-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Low Stock -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentOrders as $order)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                    {{ $order->user->name ?? 'Guest' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                    ${{ number_format($order->total, 2) }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">No recent orders</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline text-sm">
                        View all orders →
                    </a>
                </div>
            </div>
        </div>

        <!-- Low Stock Products -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Low Stock Alert</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($lowStockProducts as $variant)
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded">
                        <div>
                            <p class="font-medium text-gray-800">{{ $variant->product->name }}</p>
                            <p class="text-sm text-gray-600">{{ $variant->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-red-600 font-bold">{{ $variant->stock_quantity }}</p>
                            <p class="text-xs text-gray-500">in stock</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-gray-500 py-8">No low stock items</p>
                    @endforelse
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.inventory.index', ['low_stock' => 1]) }}" class="text-blue-600 hover:underline text-sm">
                        View all inventory →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
