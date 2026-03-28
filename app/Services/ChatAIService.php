<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\Room;
use App\Models\Customer;
use Carbon\Carbon;

class ChatAIService 
{
    private string $apiUrl;
    private string $token;
    private string $model;
    private array $supportedLanguages = ['en', 'es', 'fr', 'de', 'it', 'pt', 'zh', 'ja', 'ko', 'ar'];

    public function __construct()
    {
        $this->apiUrl = config('services.github_ai.url', 'https://models.github.ai/inference/chat/completions');
        $this->token = config('services.github_ai.token');
        $this->model = config('services.github_ai.default_model', 'openai/gpt-4o-mini');
        
        if (!$this->token) {
            throw new Exception('GitHub AI token not configured');
        }
    }

    /**
     * Make API request to GitHub AI with enhanced context
     */
    private function makeRequest(array $messages, array $context = []): array
    {
        try {
            // Add system context
            $systemMessage = [
                'role' => 'system',
                'content' => $this->buildSystemPrompt($context)
            ];

            array_unshift($messages, $systemMessage);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->token,
                'Content-Type' => 'application/json',
            ])->withoutVerifying()->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => $messages,
                'max_tokens' => 1500,
                'temperature' => 0.7,
            ]);

            if (!$response->successful()) {
                Log::error('GitHub AI API request failed', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                throw new Exception('GitHub AI API request failed: ' . $response->body());
            }

            $data = $response->json();
            
            if (!isset($data['choices'][0]['message']['content'])) {
                throw new Exception('Invalid response format from GitHub AI');
            }

            return $data;
        } catch (Exception $e) {
            // Fallback to rule-based responses
            Log::warning('API failed, using fallback response', ['error' => $e->getMessage()]);
            return $this->getFallbackResponse($messages, $context);
        }
    }

    /**
     * Build comprehensive system prompt with hotel context
     */
    private function buildSystemPrompt(array $context): string
    {
        $hotelInfo = $this->getHotelContext();
        $language = $context['language'] ?? 'en';
        
        $prompt = "You are an advanced AI hotel assistant for {$hotelInfo['name']}. ";
        
        if ($language !== 'en') {
            $prompt .= "Please respond in {$language}. ";
        }
        
        $prompt .= "You have access to real-time hotel data including room availability, pricing, and booking information. 
        
Hotel Information:
- Name: {$hotelInfo['name']}
- Location: {$hotelInfo['location']}
- Total Rooms: {$hotelInfo['total_rooms']}
- Check-in: 3:00 PM, Check-out: 11:00 AM
- Amenities: " . implode(', ', $hotelInfo['amenities']) . "

Current Context:
- Date: " . Carbon::now()->format('Y-m-d') . "
- Available Rooms: {$hotelInfo['available_rooms']}
- Occupancy Rate: {$hotelInfo['occupancy_rate']}%

Your capabilities:
1. Provide accurate room availability and pricing
2. Make personalized recommendations based on user preferences
3. Answer hotel policies and procedures
4. Give travel tips and local information
5. Assist with booking process step-by-step
6. Handle multi-language conversations
7. Learn from user interactions for better personalization

Always be helpful, professional, and provide actionable information. If you don't know something, be honest and suggest alternatives.";
        
        return $prompt;
    }

    /**
     * Get real-time hotel context
     */
    private function getHotelContext(): array
    {
        return Cache::remember('hotel_context', 300, function() {
            $totalRooms = Room::sum('total_rooms');
            $availableRooms = Room::count();
            $todayBookings = Room::join('booked_rooms', 'rooms.id', '=', 'booked_rooms.room_id')
                ->whereDate('booked_rooms.booking_date', Carbon::today())
                ->count();
            
            $occupancyRate = $totalRooms > 0 ? ($todayBookings / $totalRooms) * 100 : 0;

            return [
                'name' => 'Luxury Hotel Booking System',
                'location' => 'Kathmandu, Nepal',
                'total_rooms' => $totalRooms,
                'available_rooms' => $availableRooms,
                'occupancy_rate' => round($occupancyRate, 2),
                'amenities' => ['Free WiFi', '24/7 Room Service', 'Swimming Pool', 'Spa', 'Restaurant', 'Gym']
            ];
        });
    }

    /**
     * Detect language from user input
     */
    private function detectLanguage(string $text): string
    {
        // Simple language detection based on common words
        $languagePatterns = [
            'es' => ['hola', 'gracias', 'por favor', 'habitación'],
            'fr' => ['bonjour', 'merci', 's\'il vous plaît', 'chambre'],
            'de' => ['hallo', 'danke', 'bitte', 'zimmer'],
            'it' => ['ciao', 'grazie', 'per favore', 'camera'],
            'pt' => ['olá', 'obrigado', 'por favor', 'quarto'],
            'zh' => ['你好', '谢谢', '房间'],
            'ja' => ['こんにちは', 'ありがとう', '部屋'],
            'ko' => ['안녕하세요', '감사합니다', '방'],
            'ar' => ['مرحبا', 'شكرا', 'غرفة']
        ];

        $text = strtolower($text);
        
        foreach ($languagePatterns as $lang => $patterns) {
            foreach ($patterns as $pattern) {
                if (strpos($text, $pattern) !== false) {
                    return $lang;
                }
            }
        }
        
        return 'en';
    }

    /**
     * Handle general customer service queries with enhanced context
     */
    public function handleCustomerQuery(string $query, ?int $customerId = null): string
    {
        $language = $this->detectLanguage($query);
        $context = ['language' => $language];
        
        // Add user context if logged in
        if ($customerId) {
            $customer = Customer::find($customerId);
            if ($customer) {
                $context['customer'] = [
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'past_bookings' => $customer->orders()->count()
                ];
            }
        }

        // Check for room availability queries
        if (preg_match('/(available|room|vacant|free)/i', $query)) {
            $roomData = $this->getRoomAvailabilityData();
            $context['room_data'] = $roomData;
        }

        $messages = [
            [
                'role' => 'user',
                'content' => $query
            ]
        ];
        
        try {
            $response = $this->makeRequest($messages, $context);
            return $response['choices'][0]['message']['content'];
        } catch (Exception $e) {
            Log::error('Failed to handle customer query', [
                'query' => $query,
                'error' => $e->getMessage()
            ]);
            return $this->getFallbackResponse($language);
        }
    }

    /**
     * Get enhanced hotel recommendations with ML-like personalization
     */
    public function getHotelRecommendations(string $preferences, ?int $customerId = null): string
    {
        $language = $this->detectLanguage($preferences);
        $context = ['language' => $language];

        // Parse preferences and get room data
        $parsedPreferences = $this->parsePreferences($preferences);
        $recommendedRooms = Room::getRecommendations($parsedPreferences);
        
        $context['recommendations'] = $recommendedRooms->map(function($room) {
            return [
                'id' => $room->id,
                'name' => $room->name,
                'price' => $room->price,
                'capacity' => $room->capacity,
                'rating' => $room->getAverageRating(),
                'amenities' => $room->amenities,
                'availability' => $room->getAvailabilityStatus()
            ];
        })->toArray();

        // Add user personalization
        if ($customerId) {
            $customer = Customer::find($customerId);
            if ($customer) {
                $context['user_history'] = $this->getUserBookingHistory($customer);
            }
        }

        $messages = [
            [
                'role' => 'system',
                'content' => 'You are a hotel recommendation expert. Based on the user preferences and available room data, provide personalized recommendations. Consider price, amenities, ratings, and availability. Be specific and helpful.'
            ],
            [
                'role' => 'user',
                'content' => $preferences
            ]
        ];
        
        try {
            $response = $this->makeRequest($messages, $context);
            return $response['choices'][0]['message']['content'];
        } catch (Exception $e) {
            Log::error('Failed to get hotel recommendations', [
                'preferences' => $preferences,
                'error' => $e->getMessage()
            ]);
            return $this->getFallbackResponse($language);
        }
    }

    /**
     * Answer policy questions with comprehensive hotel policies
     */
    public function answerPolicyQuestions(string $question, ?int $customerId = null): string
    {
        $language = $this->detectLanguage($question);
        $context = [
            'language' => $language,
            'policies' => $this->getHotelPolicies()
        ];

        $messages = [
            [
                'role' => 'system',
                'content' => 'You are an expert on hotel policies. Provide clear, accurate information about cancellation policies, check-in/check-out procedures, payment methods, and other hotel policies. Be thorough and helpful.'
            ],
            [
                'role' => 'user',
                'content' => $question
            ]
        ];
        
        try {
            $response = $this->makeRequest($messages, $context);
            return $response['choices'][0]['message']['content'];
        } catch (Exception $e) {
            Log::error('Failed to answer policy question', [
                'question' => $question,
                'error' => $e->getMessage()
            ]);
            return $this->getFallbackResponse($language);
        }
    }

    /**
     * Provide enhanced travel tips with local information
     */
    public function provideTravelTips(string $destination, ?int $customerId = null): string
    {
        $language = $this->detectLanguage($destination);
        $context = [
            'language' => $language,
            'destination' => $destination,
            'local_info' => $this->getLocalInformation($destination)
        ];

        $messages = [
            [
                'role' => 'system',
                'content' => 'You are a travel expert providing helpful tips and information about destinations. Include advice about local attractions, transportation, weather, cultural considerations, and practical travel tips. Be informative and engaging.'
            ],
            [
                'role' => 'user',
                'content' => $destination
            ]
        ];
        
        try {
            $response = $this->makeRequest($messages, $context);
            return $response['choices'][0]['message']['content'];
        } catch (Exception $e) {
            Log::error('Failed to provide travel tips', [
                'destination' => $destination,
                'error' => $e->getMessage()
            ]);
            return $this->getFallbackResponse($language);
        }
    }

    /**
     * Enhanced booking assistance with step-by-step guidance
     */
    public function assistWithBooking(string $bookingRequest, ?int $customerId = null): string
    {
        $language = $this->detectLanguage($bookingRequest);
        $context = [
            'language' => $language,
            'booking_process' => $this->getBookingProcessSteps()
        ];

        // Add user context if logged in
        if ($customerId) {
            $customer = Customer::find($customerId);
            if ($customer) {
                $context['customer_info'] = [
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'previous_bookings' => $customer->orders()->with('orderDetails.room')->get()
                ];
            }
        }

        $messages = [
            [
                'role' => 'system',
                'content' => 'You are a booking assistant helping users navigate the hotel booking process. Guide them through finding rooms, understanding pricing, selecting dates, and completing their booking. Be patient, clear, and helpful throughout the process.'
            ],
            [
                'role' => 'user',
                'content' => $bookingRequest
            ]
        ];
        
        try {
            $response = $this->makeRequest($messages, $context);
            return $response['choices'][0]['message']['content'];
        } catch (Exception $e) {
            Log::error('Failed to assist with booking', [
                'bookingRequest' => $bookingRequest,
                'error' => $e->getMessage()
            ]);
            return $this->getFallbackResponse($language);
        }
    }

    /**
     * Get room availability data
     */
    private function getRoomAvailabilityData(): array
    {
        $rooms = Room::with(['rRoomPhoto', 'feedbacks'])->get();
        
        return $rooms->map(function($room) {
            return [
                'id' => $room->id,
                'name' => $room->name,
                'price' => $room->price,
                'capacity' => $room->capacity,
                'total_rooms' => $room->total_rooms,
                'availability_status' => $room->getAvailabilityStatus(),
                'rating' => $room->getAverageRating()
            ];
        })->toArray();
    }

    /**
     * Parse user preferences from natural language
     */
    private function parsePreferences(string $preferences): array
    {
        $parsed = [];
        
        // Extract price range
        if (preg_match('/(\d+)\s*-\s*(\d+)/', $preferences, $matches)) {
            $parsed['price_range'] = [(int)$matches[1], (int)$matches[2]];
        } elseif (preg_match('/under\s*(\d+)/i', $preferences, $matches)) {
            $parsed['price_range'] = [0, (int)$matches[1]];
        } elseif (preg_match('/over\s*(\d+)/i', $preferences, $matches)) {
            $parsed['price_range'] = [(int)$matches[1], 9999];
        }

        // Extract capacity
        if (preg_match('/(\d+)\s*(people|person|guest)/i', $preferences, $matches)) {
            $parsed['capacity'] = (int)$matches[1];
        }

        // Extract amenities
        $amenities = ['wifi', 'pool', 'spa', 'gym', 'restaurant', 'parking', 'pet-friendly'];
        foreach ($amenities as $amenity) {
            if (preg_match("/\b{$amenity}\b/i", $preferences)) {
                $parsed['amenities'][] = $amenity;
            }
        }

        return $parsed;
    }

    /**
     * Get user booking history for personalization
     */
    private function getUserBookingHistory(Customer $customer): array
    {
        return $customer->orders()
            ->with('orderDetails.room')
            ->where('status', 'Completed')
            ->get()
            ->map(function($order) {
                return [
                    'order_no' => $order->order_no,
                    'booking_date' => $order->booking_date,
                    'rooms' => $order->orderDetails->map(function($detail) {
                        return [
                            'room_name' => $detail->room->name,
                            'price' => $detail->room->price,
                            'checkin' => $detail->checkin_date,
                            'checkout' => $detail->checkout_date
                        ];
                    })
                ];
            })
            ->toArray();
    }

    /**
     * Get comprehensive hotel policies
     */
    private function getHotelPolicies(): array
    {
        return [
            'cancellation' => [
                'free_cancellation' => '24 hours before check-in',
                'late_cancellation_fee' => '50% of first night',
                'no_show_fee' => '100% of reservation'
            ],
            'check_in_out' => [
                'check_in_time' => '3:00 PM',
                'check_out_time' => '11:00 AM',
                'early_check_in' => 'Subject to availability, additional fee may apply',
                'late_check_out' => 'Subject to availability, additional fee may apply'
            ],
            'payment' => [
                'accepted_methods' => ['Credit Card', 'Debit Card', 'PayPal', 'Cash'],
                'deposit_required' => 'First night stay',
                'payment_due' => 'At check-in'
            ],
            'pet_policy' => [
                'pets_allowed' => 'Yes, small pets only',
                'pet_fee' => '$25 per night',
                'pet_restrictions' => 'Must be well-behaved, vaccinated'
            ]
        ];
    }

    /**
     * Get local destination information
     */
    private function getLocalInformation(string $destination): array
    {
        $info = [
            'kathmandu' => [
                'attractions' => ['Pashupatinath Temple', 'Boudhanath Stupa', 'Swayambhunath', 'Durbar Square'],
                'transportation' => ['Taxi', 'Ride-sharing apps', 'Public buses', 'Walking'],
                'weather' => 'Pleasant spring and autumn, monsoon in summer',
                'culture' => 'Rich Hindu and Buddhist heritage, friendly people',
                'tips' => 'Bargain at markets, dress modestly at temples'
            ],
            'pokhara' => [
                'attractions' => ['Phewa Lake', 'Sarangkot', 'Peace Pagoda', 'Davis Falls'],
                'transportation' => ['Taxi', 'Boat', 'Bicycle rental'],
                'weather' => 'Mild climate year-round',
                'culture' => 'Laid-back atmosphere, adventure sports hub',
                'tips' => 'Try paragliding, visit lakeside cafes'
            ]
        ];

        $key = strtolower($destination);
        return $info[$key] ?? $info['kathmandu']; // Default to Kathmandu
    }

    /**
     * Get booking process steps
     */
    private function getBookingProcessSteps(): array
    {
        return [
            1 => 'Search for available rooms',
            2 => 'Select room and dates',
            3 => 'Review booking details',
            4 => 'Enter guest information',
            5 => 'Choose payment method',
            6 => 'Complete payment',
            7 => 'Receive confirmation'
        ];
    }

    /**
     * Get fallback response based on rule-based logic
     */
    private function getFallbackResponse(array $messages, array $context): array
    {
        $userMessage = '';
        foreach ($messages as $message) {
            if ($message['role'] === 'user') {
                $userMessage = strtolower($message['content']);
                break;
            }
        }

        $language = $context['language'] ?? 'en';
        $response = $this->generateRuleBasedResponse($userMessage, $language);

        return [
            'choices' => [
                [
                    'message' => [
                        'content' => $response
                    ]
                ]
            ]
        ];
    }

    /**
     * Generate rule-based responses for common queries
     */
    private function generateRuleBasedResponse(string $message, string $language): string
    {
        // Room availability queries
        if (preg_match('/(available|vacant|free)/i', $message) && !preg_match('/(price|cost|rate|how much)/i', $message)) {
            return "We have various rooms available including Standard, Deluxe, and Suite rooms. Prices start from $50 per night. Would you like to check specific dates for availability?";
        }
        //Room comfort queries       
         if (preg_match('/(comfortable|comfort|amenities|facilities)/i', $message)) {
            return "Our rooms are designed for maximum comfort with high-quality bedding, climate control, soundproofing, and modern amenities. We also offer additional services like room service, spa access, and more to enhance your stay.";
        }

        // Price queries
        if (preg_match('/(price|cost|rate|how much)/i', $message)) {
            return "Our room rates are:\n- Standard Room: $50-80 per night\n- Deluxe Room: $80-120 per night\n- Suite: $150-250 per night\nPrices vary based on season and availability.";
        }

        // Booking queries
        if (preg_match('/(book|booking|reserve|reservation)/i', $message)) {
            return "To make a booking:\n1. Browse available rooms\n2. Select your preferred room and dates\n3. Fill in guest details\n4. Choose payment method\n5. Complete payment\nYou'll receive a confirmation email once booking is complete.";
        }

        // Amenities queries
        if (preg_match('/(amenit|facilities|service|wifi|pool|spa)/i', $message)) {
            return "We offer:\n- Free WiFi throughout the hotel\n- 24/7 Room Service\n- Swimming Pool\n- Spa and Wellness Center\n- Restaurant and Bar\n- Fitness Center\n- Complimentary breakfast\n- Airport shuttle (additional charge)";
        }

        // Check-in/check-out queries
        if (preg_match('/(check-?in|check-?out)/i', $message)) {
            return "Check-in time is 3:00 PM and check-out time is 11:00 AM. Early check-in and late check-out may be available upon request, subject to availability and additional charges.";
        }

        // Cancellation queries
        if (preg_match('/(cancel|cancellation|refund)/i', $message)) {
            return "Free cancellation is available up to 24 hours before check-in. Cancellations made within 24 hours may incur a charge equivalent to one night's stay.";
        }

        // Location queries
        if (preg_match('/(location|address|where)/i', $message)) {
            return "We are located in Kathmandu, Nepal. Our hotel is easily accessible from the airport (30 minutes) and major tourist attractions.";
        }

        // Contact queries
        if (preg_match('/(contact|phone|email)/i', $message)) {
            return "You can reach us at:\nPhone: +977-1-XXXXXXX\nEmail: info@luxuryhotel.com\nWe're available 24/7 for your assistance.";
        }

        // Default response
        return "Thank you for your inquiry! I'm here to help with room bookings, availability, pricing, and hotel services. What specific information would you like to know?";
    }
}
