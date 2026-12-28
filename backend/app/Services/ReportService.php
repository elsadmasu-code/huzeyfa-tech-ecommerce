<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function salesSummary(string $from, string $to): array
    {
        $orders = Order::whereBetween('created_at', [$from, $to])
            ->whereNotIn('status', ['cancelled'])
            ->selectRaw('COUNT(*) as total_orders, SUM(subtotal) as gross_sales, SUM(discount_amount) as discounts, SUM(delivery_fee) as delivery_fees, SUM(total) as net_sales')
            ->first();

        return [
            'total_orders' => $orders->total_orders ?? 0,
            'gross_sales' => $orders->gross_sales ?? 0,
            'discounts' => $orders->discounts ?? 0,
            'delivery_fees' => $orders->delivery_fees ?? 0,
            'net_sales' => $orders->net_sales ?? 0,
            'avg_order' => $orders->total_orders > 0 ? ($orders->net_sales / $orders->total_orders) : 0,
        ];
    }

    public function topProducts(int $limit = 10): array
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as units_sold'), DB::raw('SUM(order_items.subtotal) as revenue'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('units_sold')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public function lowStock(int $threshold = 5): array
    {
        return Product::where('stock', '<=', $threshold)
            ->where('status', 'published')
            ->select('id', 'name', 'sku', 'stock')
            ->orderBy('stock')
            ->get()
            ->toArray();
    }

    public function customerStats(): array
    {
        return [
            'total' => User::where('role', 'customer')->count(),
            'new_today' => User::where('role', 'customer')->whereDate('created_at', today())->count(),
        ];
    }
}
