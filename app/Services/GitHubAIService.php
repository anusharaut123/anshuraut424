<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GitHubAIService
{
    private $apiUrl;
    private $token;
    private $defaultModel;

    public function __construct()
    {
        $this->apiUrl = config('services.github_ai.url', 'https://models.github.ai/inference/chat/completions');
        $this->token = config('services.github_ai.token');
        $this->defaultModel = config('services.github_ai.default_model', 'openai/gpt-4o-mini');
    }

    /**
     * Send a chat completion request to GitHub AI API
     *
     * @param array $messages
     * @param string|null $model
     * @param array $options
     * @return array
     */
    public function chat(array $messages, ?string $model = null, array $options = []): array
    {
        try {
            $payload = [
                'model' => $model ?? $this->defaultModel,
                'messages' => $messages,
                ...$options
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->token,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, $payload);

            if (!$response->successful()) {
                Log::error('GitHub AI API Error', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'payload' => $payload
                ]);

                return [
                    'success' => false,
                    'error' => 'API request failed: ' . $response->status(),
                    'message' => $response->json('error.message') ?? 'Unknown error'
                ];
            }

            $data = $response->json();

            return [
                'success' => true,
                'data' => $data,
                'message' => $data['choices'][0]['message']['content'] ?? null
            ];

        } catch (\Exception $e) {
            Log::error('GitHub AI Service Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Service error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Simple chat method for basic Q&A
     *
     * @param string $message
     * @param array $context
     * @return array
     */
    public function ask(string $message, array $context = []): array
    {
        $messages = [
            ['role' => 'system', 'content' => $this->getSystemPrompt()],
            ['role' => 'user', 'content' => $message]
        ];

        if (!empty($context)) {
            array_splice($messages, 1, 0, [['role' => 'system', 'content' => 'Context: ' . json_encode($context)]]);
        }

        return $this->chat($messages);
    }

    /**
     * Get the system prompt for hotel booking assistant
     *
     * @return string
     */
    private function getSystemPrompt(): string
    {
        return "You are a helpful assistant for a hotel booking system. You help customers with:
        - Room availability and pricing inquiries
        - Booking process assistance
        - Hotel amenities and services information
        - General customer service questions
        - Check-in/check-out procedures
        
        Be polite, professional, and provide accurate information about hotel services.";
    }

    /**
     * Check if the service is configured properly
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
        return !empty($this->token);
    }
}
