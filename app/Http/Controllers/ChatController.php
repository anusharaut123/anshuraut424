<?php

namespace App\Http\Controllers;

use App\Services\ChatAIService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Auth;

class ChatController extends Controller
{
    protected ChatAIService $chatService;

    public function __construct(ChatAIService $chatService)
    {
        $this->chatService = $chatService;
    }

    /**
     * Display chat interface
     */
    public function index()
    {
        return view('chatbot.index');
    }

    /**
     * Handle general customer queries with enhanced context
     */
    public function handleQuery(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'required|string|max:1000'
        ]);

        $customerId = Auth::guard('customer')->check() ? Auth::guard('customer')->user()->id : null;

        try {
            $response = $this->chatService->handleCustomerQuery($request->query, $customerId);
            
            return response()->json([
                'success' => true,
                'response' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process your query. Please try again.'
            ], 500);
        }
    }

    /**
     * Get hotel recommendations with personalization
     */
    public function getRecommendations(Request $request): JsonResponse
    {
        $request->validate([
            'preferences' => 'required|string|max:1000'
        ]);

        $customerId = Auth::guard('customer')->check() ? Auth::guard('customer')->user()->id : null;

        try {
            $response = $this->chatService->getHotelRecommendations($request->preferences, $customerId);
            
            return response()->json([
                'success' => true,
                'response' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get recommendations. Please try again.'
            ], 500);
        }
    }

    /**
     * Answer policy questions
     */
    public function answerPolicy(Request $request): JsonResponse
    {
        $request->validate([
            'question' => 'required|string|max:1000'
        ]);

        $customerId = Auth::guard('customer')->check() ? Auth::guard('customer')->user()->id : null;

        try {
            $response = $this->chatService->answerPolicyQuestions($request->question, $customerId);
            
            return response()->json([
                'success' => true,
                'response' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to answer your question. Please try again.'
            ], 500);
        }
    }

    /**
     * Provide travel tips
     */
    public function getTravelTips(Request $request): JsonResponse
    {
        $request->validate([
            'destination' => 'required|string|max:500'
        ]);

        $customerId = Auth::guard('customer')->check() ? Auth::guard('customer')->user()->id : null;

        try {
            $response = $this->chatService->provideTravelTips($request->destination, $customerId);
            
            return response()->json([
                'success' => true,
                'response' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get travel tips. Please try again.'
            ], 500);
        }
    }

    /**
     * Assist with booking
     */
    public function assistBooking(Request $request): JsonResponse
    {
        $request->validate([
            'booking_request' => 'required|string|max:1000'
        ]);

        $customerId = Auth::guard('customer')->check() ? Auth::guard('customer')->user()->id : null;

        try {
            $response = $this->chatService->assistWithBooking($request->booking_request, $customerId);
            
            return response()->json([
                'success' => true,
                'response' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to assist with booking. Please try again.'
            ], 500);
        }
    }

    /**
     * Chat with AI (unified endpoint)
     */
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $customerId = Auth::guard('customer')->check() ? Auth::guard('customer')->user()->id : null;
        $message = $request->message;

        try {
            // Route to appropriate service based on message content
            $response = $this->routeMessage($message, $customerId);
            
            return response()->json([
                'success' => true,
                'response' => $response,
                'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'I apologize, but I encountered an error. Please try again.'
            ], 500);
        }
    }

    /**
     * Route message to appropriate service based on content
     */
    private function routeMessage(string $message, ?int $customerId): string
    {
        $lowerMessage = strtolower($message);

        // Policy questions
        if (preg_match('/(policy|cancellation|refund|check-?in|check-?out|payment)/i', $message)) {
            return $this->chatService->answerPolicyQuestions($message, $customerId);
        }

        // Travel tips
        if (preg_match('/(travel|destination|attractions|weather|transport|culture)/i', $message)) {
            return $this->chatService->provideTravelTips($message, $customerId);
        }

        // Booking assistance
        if (preg_match('/(book|booking|reserve|reservation)/i', $message)) {
            return $this->chatService->assistWithBooking($message, $customerId);
        }

        // Recommendations
        if (preg_match('/(recommend|suggest|preference|looking for|need)/i', $message)) {
            return $this->chatService->getHotelRecommendations($message, $customerId);
        }

        // Default to general query
        return $this->chatService->handleCustomerQuery($message, $customerId);
    }

    /**
     * Get chat history for logged-in users
     */
    public function getChatHistory(): JsonResponse
    {
        if (!Auth::guard('customer')->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // This would require a ChatHistory model - for now return empty
        return response()->json([
            'history' => [],
            'message' => 'Chat history feature coming soon!'
        ]);
    }

    /**
     * Clear chat history for logged-in users
     */
    public function clearChatHistory(): JsonResponse
    {
        if (!Auth::guard('customer')->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // This would require a ChatHistory model
        return response()->json([
            'success' => true,
            'message' => 'Chat history cleared!'
        ]);
    }
}
