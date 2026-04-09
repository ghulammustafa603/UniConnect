<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    /**
     * Determines intent, fetches answer, and translates if necessary.
     */
    public function getResponse(string $question, string $languageCode = 'en')
    {
        $lowercaseQuestion = strtolower($question);
        
        // --- 1. Identify Intent Based on English Keywords ---
        // (In a real system, we would translate the question to English first to detect intent)
        $answerEn = "I'm sorry, I didn't quite catch that. You can ask me about 'admissions' or 'scholarships'.";
        
        if (str_contains($lowercaseQuestion, 'admission') || str_contains($lowercaseQuestion, 'apply')) {
            $answerEn = "To apply for admission, you generally need your high school transcripts, a statement of purpose, and identity documents. Would you like a link to the application portal?";
        } elseif (str_contains($lowercaseQuestion, 'scholarship') || str_contains($lowercaseQuestion, 'funding')) {
            $answerEn = "Scholarships are purely merit-based. We use an automated Eligibility Checker that evaluates your Program and Country against the criteria. Try out the Scholarships search panel!";
        }

        // --- 2. Translation Logic ---
        $apiKey = env('GOOGLE_TRANSLATE_API_KEY');

        // Safe Fallback if API Key is missing or user requested English
        if (empty($apiKey) || $languageCode === 'en') {
            if ($languageCode !== 'en' && empty($apiKey)) {
                return "[Mock Translation to {$languageCode}] " . $answerEn;
            }
            return $answerEn;
        }

        // Execute Real Google Translate API request
        try {
            $response = Http::post('https://translation.googleapis.com/language/translate/v2', [
                'key' => $apiKey,
                'q' => $answerEn,
                'target' => $languageCode,
                'source' => 'en',
                'format' => 'text' // Plain text translation
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data']['translations'][0]['translatedText'] ?? $answerEn;
            } else {
                Log::error("Chatbot Translation Error: " . $response->body());
                return "🌍 (I am having trouble translating this right now, but here is your answer in English): " . $answerEn;
            }
        } catch (\Exception $e) {
            Log::error("Chatbot Exception: " . $e->getMessage());
            return "🌍 (Translation service unavailable. Technical support has been notified. Answer in English): " . $answerEn;
        }
    }
}
