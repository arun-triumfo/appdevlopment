<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index()
    {
        $stats = $this->dashboardService->getStats();
        $recentOrders = $this->dashboardService->getRecentOrders(10);
        $lowStockProducts = $this->dashboardService->getLowStockProducts(10);
        $revenueChart = $this->dashboardService->getRevenueChart(30);
        $orderStatusDistribution = $this->dashboardService->getOrderStatusDistribution();

        return view('admin.dashboard.index', compact(
            'stats',
            'recentOrders',
            'lowStockProducts',
            'revenueChart',
            'orderStatusDistribution'
        ));
    }
}
