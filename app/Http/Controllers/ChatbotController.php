<?php

namespace App\Http\Controllers;

use App\Models\ChatbotLog;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    protected $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    public function message(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'language' => 'required|string|max:5' // e.g. 'es', 'fr', 'en'
        ]);

        $question = $request->message;
        $language = $request->language;

        // Process request through Translation/FAQ Service
        $responseString = $this->chatbotService->getResponse($question, $language);

        // Audit Logging (FR requirement)
        ChatbotLog::create([
            'user_id' => Auth::user()->user_id,
            'language' => $language,
            'question' => $question,
            'response' => $responseString,
        ]);

        return response()->json([
            'status' => 'success',
            'data' => [
                'reply' => $responseString
            ]
        ]);
    }
}
