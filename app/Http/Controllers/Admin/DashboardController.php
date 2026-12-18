<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = (float) Order::where('status', '!=', 'cancelled')->sum('total');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 5)->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $unreadMessages = ContactMessage::where('status', 'unread')->count();

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(6)
            ->get();

        $recentCustomers = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total')
            ->latest()
            ->take(5)
            ->get();

        $bestSellingProducts = Product::with(['category', 'primaryImage'])
            ->orderByDesc('sales_count')
            ->take(5)
            ->get();

        // Sales Overview Chart: last 14 days from MySQL
        $startDate = now()->subDays(13)->startOfDay();
        $dailyRows = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as orders_count')
            )
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $chartLabels = [];
        $chartRevenue = [];
        $chartOrders = [];

        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');
            $row = $dailyRows->get($key);

            $chartLabels[] = $date->format('M d');
            $chartRevenue[] = $row ? round((float) $row->revenue, 2) : 0;
            $chartOrders[] = $row ? (int) $row->orders_count : 0;
        }

        $statusBreakdown = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'lowStockProducts',
            'totalCustomers',
            'unreadMessages',
            'recentOrders',
            'recentCustomers',
            'bestSellingProducts',
            'chartLabels',
            'chartRevenue',
            'chartOrders',
            'statusBreakdown'
        ));
    }
}
