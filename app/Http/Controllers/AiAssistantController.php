<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function __construct(
        protected GeminiService $gemini
    ) {}

    // ── Show chat page ────────────────────────────────
    public function index()
    {
        return view('ai-assistant.index');
    }

    // ── Handle chat message (AJAX) ────────────────────
    public function chat(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array'],
        ]);

        $response = $this->gemini->ask(
            userMessage:  $request->message,
            chatHistory:  $request->history ?? [],
        );

        return response()->json([
            'success'  => true,
            'response' => $response,
        ]);
    }
}