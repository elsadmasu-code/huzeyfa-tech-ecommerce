<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function index()
    {
        $today = today()->toDateString();

        return response()->json(['data' => [
            'total_products'    => Product::where('status', 'published')->count(),
            'total_orders'      => Order::count(),
            'orders_today'      => Order::whereDate('created_at', $today)->count(),
            'total_customers'   => User::where('role', 'customer')->count(),
            'low_stock_count'   => Product::where('stock', '<=', 5)->where('status', 'published')->count(),
            'pending_orders'    => Order::where('status', 'pending')->count(),
            'sales_summary'     => $this->reports->salesSummary(now()->startOfMonth(), now()),
            'top_products'      => $this->reports->topProducts(5),
        ]]);
    }
}
