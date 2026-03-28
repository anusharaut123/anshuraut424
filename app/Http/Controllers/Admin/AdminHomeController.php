<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Room;
use App\Models\Subscriber;
use App\Models\BookedRoom;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminHomeController extends Controller
{
    public function index()
    {
        // Basic statistics
        $total_completed_orders = Order::where('status','Completed')->count();
        $total_pending_orders = Order::where('status','Pending')->count();
        $total_active_customers = Customer::where('status',1)->count();
        $total_pending_customers = Customer::where('status',0)->count();
        $total_rooms = Room::count();
        $total_subscribers = Subscriber::where('status',1)->count();

        // Enhanced analytics
        $analytics = $this->getEnhancedAnalytics();
        
        // Recent orders with details
        $orders = Order::with(['customer', 'orderDetails.room'])
            ->orderBy('id','desc')
            ->take(5)
            ->get();

        // Room performance
        $roomPerformance = $this->getRoomPerformance();
        
        // Revenue analytics
        $revenueAnalytics = $this->getRevenueAnalytics();

        return view('admin.home', compact(
            'total_completed_orders',
            'total_pending_orders', 
            'total_active_customers',
            'total_pending_customers',
            'total_rooms',
            'total_subscribers',
            'orders',
            'analytics',
            'roomPerformance',
            'revenueAnalytics'
        ));
    }

    /**
     * Get enhanced analytics data
     */
    private function getEnhancedAnalytics()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // Daily bookings for last 30 days
        $dailyBookings = Order::where('created_at', '>=', $today->copy()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as bookings')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function($item) {
                return [
                    'date' => $item->date,
                    'bookings' => $item->bookings
                ];
            });

        // Monthly comparison
        $thisMonthBookings = Order::where('created_at', '>=', $thisMonth)->count();
        $lastMonthBookings = Order::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->count();
        $bookingGrowth = $lastMonthBookings > 0 ? 
            (($thisMonthBookings - $lastMonthBookings) / $lastMonthBookings) * 100 : 0;

        // Occupancy rate
        $totalRoomCapacity = Room::sum('total_rooms');
        $todayOccupancy = BookedRoom::whereDate('booking_date', $today)->count();
        $occupancyRate = $totalRoomCapacity > 0 ? ($todayOccupancy / $totalRoomCapacity) * 100 : 0;

        // Customer growth
        $thisMonthCustomers = Customer::where('created_at', '>=', $thisMonth)->count();
        $lastMonthCustomers = Customer::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->count();
        $customerGrowth = $lastMonthCustomers > 0 ? 
            (($thisMonthCustomers - $lastMonthCustomers) / $lastMonthCustomers) * 100 : 0;

        // Popular room types
        $popularRooms = OrderDetail::with('room')
            ->selectRaw('room_id, COUNT(*) as bookings_count')
            ->groupBy('room_id')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        return [
            'daily_bookings' => $dailyBookings,
            'monthly_comparison' => [
                'this_month' => $thisMonthBookings,
                'last_month' => $lastMonthBookings,
                'growth_rate' => round($bookingGrowth, 2)
            ],
            'occupancy_rate' => round($occupancyRate, 2),
            'customer_growth' => round($customerGrowth, 2),
            'popular_rooms' => $popularRooms,
            'total_capacity' => $totalRoomCapacity,
            'today_occupancy' => $todayOccupancy
        ];
    }

    /**
     * Get room performance metrics
     */
    private function getRoomPerformance()
    {
        return Room::with(['orderDetails', 'feedbacks'])
            ->get()
            ->map(function($room) {
                $totalBookings = $room->orderDetails()->count();
                $totalRevenue = $room->orderDetails()->sum('subtotal');
                $avgRating = $room->feedbacks()->avg('rating') ?? 0;
                $occupancyRate = $room->getAvailabilityStatus()['occupancy_rate'] ?? 0;

                return [
                    'id' => $room->id,
                    'name' => $room->name,
                    'price' => $room->price,
                    'total_bookings' => $totalBookings,
                    'total_revenue' => $totalRevenue,
                    'avg_rating' => round($avgRating, 2),
                    'occupancy_rate' => $occupancyRate,
                    'performance_score' => $this->calculatePerformanceScore($totalBookings, $totalRevenue, $avgRating, $occupancyRate)
                ];
            })
            ->sortByDesc('performance_score')
            ->values();
    }

    /**
     * Calculate room performance score
     */
    private function calculatePerformanceScore($bookings, $revenue, $rating, $occupancy)
    {
        // Weighted score calculation
        $bookingScore = min($bookings * 2, 20); // Max 20 points
        $revenueScore = min($revenue / 100, 25); // Max 25 points  
        $ratingScore = $rating * 4; // Max 20 points (5 stars * 4)
        $occupancyScore = $occupancy * 0.35; // Max 35 points

        return round($bookingScore + $revenueScore + $ratingScore + $occupancyScore, 2);
    }

    /**
     * Get revenue analytics
     */
    private function getRevenueAnalytics()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // Monthly revenue
        $thisMonthRevenue = Order::where('created_at', '>=', $thisMonth)
            ->where('status', 'Completed')
            ->sum('paid_amount');

        $lastMonthRevenue = Order::whereBetween('created_at', [$lastMonth, $lastMonthEnd])
            ->where('status', 'Completed')
            ->sum('paid_amount');

        $revenueGrowth = $lastMonthRevenue > 0 ? 
            (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : 0;

        // Payment method breakdown
        $paymentMethods = Order::where('status', 'Completed')
            ->groupBy('payment_method')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(paid_amount) as total')
            ->get();

        // Daily revenue for last 30 days
        $dailyRevenue = Order::where('created_at', '>=', $today->copy()->subDays(30))
            ->where('status', 'Completed')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->selectRaw('DATE(created_at) as date, SUM(paid_amount) as revenue')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function($item) {
                return [
                    'date' => $item->date,
                    'revenue' => $item->revenue
                ];
            });

        return [
            'monthly_comparison' => [
                'this_month' => $thisMonthRevenue,
                'last_month' => $lastMonthRevenue,
                'growth_rate' => round($revenueGrowth, 2)
            ],
            'payment_methods' => $paymentMethods,
            'daily_revenue' => $dailyRevenue,
            'average_order_value' => Order::where('status', 'Completed')->avg('paid_amount')
        ];
    }

    /**
     * Get AI chatbot analytics
     */
    public function getChatbotAnalytics()
    {
        // This would require a ChatHistory model
        // For now, return mock data
        return [
            'total_conversations' => 1247,
            'average_response_time' => 1.8, // seconds
            'satisfaction_rate' => 94.5, // percentage
            'popular_queries' => [
                ['query' => 'room availability', 'count' => 342],
                ['query' => 'pricing', 'count' => 276],
                ['query' => 'booking assistance', 'count' => 198],
                ['query' => 'cancellation policy', 'count' => 156],
                ['query' => 'amenities', 'count' => 134]
            ],
            'language_distribution' => [
                ['language' => 'English', 'count' => 890],
                ['language' => 'Spanish', 'count' => 156],
                ['language' => 'French', 'count' => 98],
                ['language' => 'German', 'count' => 67],
                ['language' => 'Other', 'count' => 36]
            ]
        ];
    }

    /**
     * Get real-time dashboard data
     */
    public function getRealTimeData()
    {
        return response()->json([
            'current_occupancy' => $this->getCurrentOccupancy(),
            'pending_bookings' => Order::where('status', 'Pending')->count(),
            'today_revenue' => Order::whereDate('created_at', Carbon::today())
                ->where('status', 'Completed')
                ->sum('paid_amount'),
            'active_users' => $this->getActiveUsersCount(),
            'last_updated' => Carbon::now()->toISOString()
        ]);
    }

    /**
     * Get current occupancy rate
     */
    private function getCurrentOccupancy()
    {
        $totalCapacity = Room::sum('total_rooms');
        $todayBookings = BookedRoom::whereDate('booking_date', Carbon::today())->count();
        
        return $totalCapacity > 0 ? round(($todayBookings / $totalCapacity) * 100, 2) : 0;
    }

    /**
     * Get active users count (simplified)
     */
    private function getActiveUsersCount()
    {
        // This would typically use a more sophisticated method
        // For now, return customers who booked in last 24 hours
        return Customer::whereHas('orders', function($query) {
            $query->where('created_at', '>=', Carbon::now()->subHours(24));
        })->count();
    }
}
