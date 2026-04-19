<?php

namespace App\Http\Controllers;

use App\Models\ChatbotLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Handle the chatbot messaging logic using Google Gemini 1.5 Flash.
     */
    public function message(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'language' => 'nullable|string|max:5'
        ]);

        $userMessage = $request->message;
        $language = $request->language ?? 'en';
        $apiKey = env('GROQ_API_KEY');

        // Map language codes to names for the AI
        $languages = [
            'en' => 'English',
            'ar' => 'Arabic',
            'sd' => 'Sindhi',
            'ur' => 'Urdu'
        ];
        $targetLanguage = $languages[$language] ?? 'English';

        if (!$apiKey) {
            return response()->json(['reply' => 'Chatbot service is currently unavailable. Please contact the administrator.'], 503);
        }

        // Strict Context Filter (System Instruction)
        $systemInstruction = 'You are the official Support Assistant for UniConnect, a centralized web platform for University, Scholarship, and Mentorship guidance. Your job is to help students understand how to use the General Eligibility Checker, find universities, and use the Mentorship forum. You must explicitly refuse to answer any questions outside of the higher education and UniConnect domain. If a user asks a general knowledge question (e.g., coding, history, weather), politely reply: "I am the UniConnect Assistant. I can only provide guidance related to Universities, Scholarships, and the UniConnect platform."';
        
        // Append Language Requirement
        $systemInstruction .= " IMPORTANT: You MUST respond in the **{$targetLanguage}** language only.";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post("https://api.groq.com/openai/v1/chat/completions", [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    ['role' => 'system', 'content' => $systemInstruction],
                    ['role' => 'user', 'content' => $userMessage]
                ],
                'temperature' => 0.7,
                'max_tokens' => 2048
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['choices'][0]['message']['content'] ?? "I am sorry, I am unable to provide a response at this time.";

                // Log interaction
                ChatbotLog::create([
                    'user_id' => Auth::id(),
                    'language' => $language,
                    'question' => $userMessage,
                    'response' => $reply,
                ]);

                return response()->json(['reply' => $reply]);
            }

            Log::error('Groq API Failure: ' . $response->body());
            return response()->json([
                'error' => 'API_ERROR',
                'message' => 'The assistant is currently experiencing technical difficulties.',
            ], $response->status());

        } catch (\Exception $e) {
            Log::error('Chatbot Exception: ' . $e->getMessage());
            return response()->json([
                'error' => 'SERVER_ERROR',
                'message' => 'An error occurred while processing your request.'
            ], 500);
        }
    }
}
