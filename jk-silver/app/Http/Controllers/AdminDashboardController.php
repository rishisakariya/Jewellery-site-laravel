<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard with comprehensive statistics
     */
    public function index()
    {
        // Get comprehensive statistics
        $stats = $this->getComprehensiveStats();
        
        // Get recent orders
        $recentOrders = Order::with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Get low stock products
        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->limit(10)
            ->get();
        
        // Get out of stock products
        $outOfStockProducts = Product::where('stock', 0)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get recent contacts
        $recentContacts = Contact::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get monthly revenue data for chart (last 12 months)
        $monthlyRevenue = $this->getMonthlyRevenue();
        
        // Get order status distribution
        $orderStatusData = $this->getOrderStatusDistribution();
        
        return view('admin.dashboard.index', compact(
            'stats',
            'recentOrders',
            'lowStockProducts',
            'outOfStockProducts',
            'recentContacts',
            'monthlyRevenue',
            'orderStatusData'
        ));
    }
    
    /**
     * Get comprehensive dashboard statistics
     */
    private function getComprehensiveStats(): array
    {
        $currentMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();
        $lastMonthEnd = now()->subMonth()->endOfMonth();
        
        // Order Statistics
        $totalOrders = Order::count();
        $currentMonthOrders = Order::where('created_at', '>=', $currentMonth)->count();
        $lastMonthOrders = Order::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->count();
        
        // Revenue Statistics
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $currentMonthRevenue = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', $currentMonth)
            ->sum('total_amount');
        $lastMonthRevenue = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$lastMonth, $lastMonthEnd])
            ->sum('total_amount');
        
        // Order Status Counts
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        
        // Payment Statistics
        $paidOrders = Order::where('payment_status', 'paid')->count();
        $pendingPayments = Order::where('payment_status', 'pending')->sum('total_amount');
        $refundedAmount = Order::where('payment_status', 'refunded')->sum('total_amount');
        
        // Product Statistics
        $totalProducts = Product::count();
        $activeProducts = $totalProducts; // Not using is_active column
        $inactiveProducts = 0; // Not using is_active column
        $lowStockCount = Product::where('stock', '<=', 10)->where('stock', '>', 0)->count();
        $outOfStockCount = Product::where('stock', 0)->count();
        $totalProductValue = Product::sum(DB::raw('price * stock'));
        
        // User Statistics
        $totalUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        $regularUsers = User::where('role', 'user')->count();
        $newUsersThisMonth = User::where('created_at', '>=', $currentMonth)->count();
        
        // Category Statistics
        $totalCategories = Category::count();
        $activeCategories = $totalCategories; // Categories don't have status/is_active column
        
        // Contact Statistics
        $totalContacts = Contact::count();
        $unreadContacts = 0; // No is_read column in contacts table
        $newContactsToday = Contact::whereDate('created_at', today())->count();
        
        // Calculate growth percentages
        $orderGrowth = $this->calculateGrowth($currentMonthOrders, $lastMonthOrders);
        $revenueGrowth = $this->calculateGrowth($currentMonthRevenue, $lastMonthRevenue);
        
        return [
            // Order Stats
            'total_orders' => $totalOrders,
            'current_month_orders' => $currentMonthOrders,
            'order_growth' => $orderGrowth,
            'pending_orders' => $pendingOrders,
            'processing_orders' => $processingOrders,
            'shipped_orders' => $shippedOrders,
            'delivered_orders' => $deliveredOrders,
            'cancelled_orders' => $cancelledOrders,
            
            // Revenue Stats
            'total_revenue' => $totalRevenue,
            'current_month_revenue' => $currentMonthRevenue,
            'revenue_growth' => $revenueGrowth,
            'pending_payments' => $pendingPayments,
            'refunded_amount' => $refundedAmount,
            'paid_orders' => $paidOrders,
            
            // Product Stats
            'total_products' => $totalProducts,
            'active_products' => $activeProducts,
            'inactive_products' => $inactiveProducts,
            'low_stock_count' => $lowStockCount,
            'out_of_stock_count' => $outOfStockCount,
            'total_product_value' => $totalProductValue,
            
            // User Stats
            'total_users' => $totalUsers,
            'admin_users' => $adminUsers,
            'regular_users' => $regularUsers,
            'new_users_this_month' => $newUsersThisMonth,
            
            // Category Stats
            'total_categories' => $totalCategories,
            'active_categories' => $activeCategories,
            
            // Contact Stats
            'total_contacts' => $totalContacts,
            'unread_contacts' => $unreadContacts,
            'new_contacts_today' => $newContactsToday,
        ];
    }
    
    /**
     * Get monthly revenue data for the last 12 months
     */
    private function getMonthlyRevenue(): array
    {
        $monthlyData = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $startOfMonth = $month->copy()->startOfMonth();
            $endOfMonth = $month->copy()->endOfMonth();
            
            $revenue = Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->sum('total_amount');
            
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'revenue' => $revenue,
            ];
        }
        
        return $monthlyData;
    }
    
    /**
     * Get order status distribution for pie chart
     */
    private function getOrderStatusDistribution(): array
    {
        return [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];
    }
    
    /**
     * Calculate growth percentage
     */
    private function calculateGrowth($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        
        return round((($current - $previous) / $previous) * 100, 1);
    }
}
