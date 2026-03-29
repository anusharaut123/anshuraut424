<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Room extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'name', 'description', 'price', 'total_rooms', 'capacity', 
        'amenities', 'size', 'bed_type', 'view_type', 'smoking_allowed',
        'total_beds', 'total_bathrooms', 'total_balconies', 'total_guests', 
        'total_children', 'featured_photo', 'video_id'
    ];

    protected $casts = [
        'amenities' => 'array',
        'price' => 'decimal:2',
        'smoking_allowed' => 'boolean'
    ];

    public function rRoomPhoto()
    {
        return $this->hasMany(RoomPhoto::class);
    }

    public function bookedRoom()
    {
        return $this->hasMany(BookedRoom::class,'room_id');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class,'room_id');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'room_id');
    }

    /**
     * Check room availability for given date range
     */
    public function isAvailable($checkin, $checkout)
    {
        $checkin = Carbon::parse($checkin);
        $checkout = Carbon::parse($checkout);
        
        $bookedRooms = $this->bookedRoom()
            ->whereBetween('booking_date', [$checkin->format('Y-m-d'), $checkout->copy()->subDay()->format('Y-m-d')])
            ->count();

        return $bookedRooms < $this->total_rooms;
    }

    /**
     * Get available rooms count for date range
     */
    public function getAvailableRoomsCount($checkin, $checkout)
    {
        $checkin = Carbon::parse($checkin);
        $checkout = Carbon::parse($checkout);
        
        $bookedRooms = $this->bookedRoom()
            ->whereBetween('booking_date', [$checkin->format('Y-m-d'), $checkout->copy()->subDay()->format('Y-m-d')])
            ->count();

        return max(0, $this->total_rooms - $bookedRooms);
    }

    /**
     * Get room recommendations based on user preferences
     */
    public static function getRecommendations($preferences = [])
    {
        $query = self::with(['rRoomPhoto', 'feedbacks']);

        // Apply preference filters
        if (isset($preferences['price_range'])) {
            $query->whereBetween('price', $preferences['price_range']);
        }

        if (isset($preferences['capacity'])) {
            $query->where('capacity', '>=', $preferences['capacity']);
        }

        if (isset($preferences['amenities']) && !empty($preferences['amenities'])) {
            foreach ($preferences['amenities'] as $amenity) {
                $query->whereJsonContains('amenities', $amenity);
            }
        }

        if (isset($preferences['bed_type'])) {
            $query->where('bed_type', $preferences['bed_type']);
        }

        // Sort by rating and availability
        return $query->withAvg('feedbacks', 'rating')
                    ->orderByDesc('feedbacks_avg_rating')
                    ->get();
    }

    /**
     * Get real-time room availability status
     */
    public function getAvailabilityStatus()
    {
        $today = Carbon::today();
        $nextMonth = Carbon::today()->addMonth();
        
        $bookingsThisMonth = $this->bookedRoom()
            ->whereBetween('booking_date', [$today->format('Y-m-d'), $nextMonth->format('Y-m-d')])
            ->count();

        $occupancyRate = ($bookingsThisMonth / ($this->total_rooms * 30)) * 100;

        return [
            'total_rooms' => $this->total_rooms,
            'booked_this_month' => $bookingsThisMonth,
            'occupancy_rate' => round($occupancyRate, 2),
            'status' => $occupancyRate > 80 ? 'high_demand' : ($occupancyRate > 50 ? 'moderate' : 'available')
        ];
    }

    /**
     * Get average rating
     */
    public function getAverageRating()
    {
        return $this->feedbacks()->avg('rating') ?? 0;
    }

    /**
     * Get total reviews count
     */
    public function getReviewsCount()
    {
        return $this->feedbacks()->count();
    }
}
