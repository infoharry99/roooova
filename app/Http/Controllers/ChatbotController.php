<?php

namespace App\Http\Controllers;

use App\Services\RovaKnowledgeBase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function ask(Request $request, RovaKnowledgeBase $kb): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $result = $kb->answer($validated['message']);

        return response()->json([
            'ok' => true,
            'reply' => $result['reply'],
            'actions' => $result['actions'],
        ]);
    }
}
