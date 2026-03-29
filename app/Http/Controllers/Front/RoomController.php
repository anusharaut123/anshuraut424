<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\BookedRoom;
use Carbon\Carbon;
use Auth;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with(['rRoomPhoto', 'feedbacks']);
        
        // Apply filters
        if ($request->has('checkin') && $request->has('checkout')) {
            $checkin = $request->checkin;
            $checkout = $request->checkout;
            
            $query->whereHas('bookedRoom', function($q) use ($checkin, $checkout) {
                $q->whereNotBetween('booking_date', [
                    Carbon::parse($checkin)->format('Y-m-d'),
                    Carbon::parse($checkout)->copy()->subDay()->format('Y-m-d')
                ]);
            });
        }

        if ($request->has('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->has('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        if ($request->has('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        if ($request->has('amenities') && !empty($request->amenities)) {
            foreach ($request->amenities as $amenity) {
                $query->whereJsonContains('amenities', $amenity);
            }
        }

        $room_all = $query->latest()->paginate(12);
        
        return view('front.room', compact('room_all'));
    }

    public function single_room($id, Request $request)
    {
        try {
            $single_room_data = Room::with(['rRoomPhoto', 'feedbacks', 'orderDetails'])
                ->where('id', $id)
                ->first();

            if (!$single_room_data) {
                return redirect()->route('room')->with('error', 'Room not found');
            }

            // Get availability status
            $availability_status = $single_room_data->getAvailabilityStatus();
            
            // Get similar rooms based on price and capacity
            $similar_rooms = Room::with(['rRoomPhoto', 'feedbacks'])
                ->where('id', '!=', $id)
                ->where('price', '>=', $single_room_data->price * 0.8)
                ->where('price', '<=', $single_room_data->price * 1.2)
                ->where('capacity', '>=', $single_room_data->capacity - 1)
                ->where('capacity', '<=', $single_room_data->capacity + 1)
                ->limit(4)
                ->get();

            // Get personalized recommendations if user is logged in
            $personalized_recommendations = [];
            if (Auth::guard('customer')->check()) {
                $customer = Auth::guard('customer')->user();
                $preferences = $this->getUserPreferences($customer);
                $personalized_recommendations = Room::getRecommendations($preferences)
                    ->where('id', '!=', $id)
                    ->take(3);
            }

            return view('front.room_detail', compact(
                'single_room_data', 
                'availability_status', 
                'similar_rooms', 
                'personalized_recommendations'
            ));
            
        } catch (\Exception $e) {
            return redirect()->route('room')->with('error', 'Error loading room details: ' . $e->getMessage());
        }
    }

    /**
     * Check real-time room availability
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'checkin' => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin'
        ]);

        $room = Room::findOrFail($request->room_id);
        $isAvailable = $room->isAvailable($request->checkin, $request->checkout);
        $availableCount = $room->getAvailableRoomsCount($request->checkin, $request->checkout);

        return response()->json([
            'available' => $isAvailable,
            'available_rooms' => $availableCount,
            'total_rooms' => $room->total_rooms,
            'message' => $isAvailable ? 
                "Room available! {$availableCount} rooms left for selected dates." :
                "Room not available for selected dates."
        ]);
    }

    /**
     * Get personalized room recommendations
     */
    public function getRecommendations(Request $request)
    {
        $preferences = $request->only([
            'price_range', 'capacity', 'amenities', 'bed_type', 'view_type'
        ]);

        $recommendations = Room::getRecommendations($preferences);

        return response()->json([
            'success' => true,
            'recommendations' => $recommendations->map(function($room) {
                return [
                    'id' => $room->id,
                    'name' => $room->name,
                    'price' => $room->price,
                    'capacity' => $room->capacity,
                    'rating' => $room->getAverageRating(),
                    'reviews_count' => $room->getReviewsCount(),
                    'photo' => $room->rRoomPhoto->first()->photo ?? null,
                    'amenities' => $room->amenities
                ];
            })
        ]);
    }

    /**
     * Search rooms with advanced filters
     */
    public function search(Request $request)
    {
        $query = Room::with(['rRoomPhoto', 'feedbacks']);

        // Search by name or description
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Apply availability filter
        if ($request->has('checkin') && $request->has('checkout')) {
            $availableRoomIds = $this->getAvailableRoomIds($request->checkin, $request->checkout);
            $query->whereIn('id', $availableRoomIds);
        }

        // Apply other filters
        if ($request->has('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->has('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        if ($request->has('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        if ($request->has('bed_type')) {
            $query->where('bed_type', $request->bed_type);
        }

        if ($request->has('view_type')) {
            $query->where('view_type', $request->view_type);
        }

        if ($request->has('amenities') && !empty($request->amenities)) {
            foreach ($request->amenities as $amenity) {
                $query->whereJsonContains('amenities', $amenity);
            }
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if ($sortBy === 'rating') {
            $query->withAvg('feedbacks', 'rating')
                  ->orderBy('feedbacks_avg_rating', $sortOrder);
        } elseif ($sortBy === 'price') {
            $query->orderBy('price', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $rooms = $query->latest()->paginate(12);

        return response()->json([
            'rooms' => $rooms->items(),
            'pagination' => [
                'current_page' => $rooms->currentPage(),
                'last_page' => $rooms->lastPage(),
                'per_page' => $rooms->perPage(),
                'total' => $rooms->total()
            ]
        ]);
    }

    /**
     * Get available room IDs for date range
     */
    private function getAvailableRoomIds($checkin, $checkout)
    {
        $bookedRoomIds = BookedRoom::whereBetween('booking_date', [
                Carbon::parse($checkin)->format('Y-m-d'),
                Carbon::parse($checkout)->copy()->subDay()->format('Y-m-d')
            ])
            ->pluck('room_id')
            ->toArray();

        return Room::whereNotIn('id', $bookedRoomIds)->pluck('id')->toArray();
    }

    /**
     * Get user preferences based on booking history
     */
    private function getUserPreferences($customer)
    {
        $preferences = [];
        
        // Analyze past bookings
        $pastBookings = $customer->orders()
            ->with('orderDetails.room')
            ->where('status', 'Completed')
            ->get();

        if ($pastBookings->isNotEmpty()) {
            $rooms = $pastBookings->flatMap->orderDetails->pluck('room');
            
            // Calculate preferred price range
            $prices = $rooms->pluck('price');
            $preferences['price_range'] = [
                min($prices) * 0.8,
                max($prices) * 1.2
            ];

            // Get most common capacity
            $capacityCounts = $rooms->pluck('capacity')->countBy();
            $preferences['capacity'] = $capacityCounts->sortDesc()->keys()->first();

            // Get common amenities
            $allAmenities = $rooms->flatMap->amenities;
            $amenityCounts = $allAmenities->countBy();
            $preferences['amenities'] = $amenityCounts
                ->sortDesc()
                ->take(5)
                ->keys()
                ->toArray();
        }

        return $preferences;
    }
}
