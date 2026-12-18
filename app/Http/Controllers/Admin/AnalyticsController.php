<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Chart-ready data for the admin Analytics page. Kept deliberately on
     * plain Eloquent/query-builder aggregation (no extra packages) so it
     * runs anywhere this app is deployed, including the free Render tier.
     */
    public function index()
    {
        $days = 14;
        $since = now()->subDays($days - 1)->startOfDay();

        // --- Revenue trend: last 14 days, one point per day ---
        $revenueRows = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, SUM(total) as revenue, COUNT(*) as orders_count')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $revenueLabels = [];
        $revenueData = [];
        $ordersCountData = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $since->copy()->addDays($i);
            $key = $date->format('Y-m-d');
            $revenueLabels[] = $date->format('d M');
            $revenueData[] = (float) ($revenueRows[$key]->revenue ?? 0);
            $ordersCountData[] = (int) ($revenueRows[$key]->orders_count ?? 0);
        }

        // --- Top 5 selling products (by quantity sold) ---
        $topProducts = OrderItem::select('product_name')
            ->selectRaw('SUM(quantity) as total_qty')
            ->selectRaw('SUM(price * quantity) as total_revenue')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // --- Order status breakdown ---
        $statusCounts = Order::select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // --- Revenue by category ---
        $categoryRevenue = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category, SUM(order_items.price * order_items.quantity) as revenue')
            ->groupBy('categories.name')
            ->orderByDesc('revenue')
            ->get();

        // --- Top sellers by revenue ---
        $topSellers = OrderItem::join('users', 'order_items.seller_id', '=', 'users.id')
            ->selectRaw('users.name as seller_name, SUM(order_items.price * order_items.quantity) as revenue, SUM(order_items.quantity) as items_sold')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();

        return view('admin.analytics', [
            'revenueLabels' => $revenueLabels,
            'revenueData' => $revenueData,
            'ordersCountData' => $ordersCountData,
            'topProducts' => $topProducts,
            'statusCounts' => $statusCounts,
            'categoryRevenue' => $categoryRevenue,
            'topSellers' => $topSellers,
        ]);
    }
}
