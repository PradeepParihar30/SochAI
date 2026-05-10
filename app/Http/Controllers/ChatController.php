<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ChatHistory;
use App\Models\Chat;

class ChatController extends Controller
{
    /* ─────────────────────────────
       POST /api/chat
    ───────────────────────────────*/
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $userMessage = $request->input('message');
        $chatId      = $request->input('conversation_id');

        // Load existing or create new
        $chat = $chatId ? ChatHistory::find($chatId) : null;

        if (!$chat) {
            $chat = ChatHistory::create([
                'user_id'        => session('user_id'),
                'session_id'     => session()->getId(),
                'title'          => self::generateTitle($userMessage),
                'messages'       => [],
                'last_active_at' => now(),
            ]);
        }


        // Build conversation history for Groq (multi-turn)
        $history   = $chat->messages ?? [];
        $formatted = collect($history)->map(fn($m) => [
            'role'    => $m['role'] === 'bot' ? 'assistant' : 'user',
            'content' => $m['content'],
        ])->toArray();

        $formatted[] = ['role' => 'user', 'content' => $userMessage];

        // Call Groq
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model'    => 'llama-3.3-70b-versatile',
            'messages' => $formatted,
        ]);

        $reply = $response['choices'][0]['message']['content'] ?? 'No response';

        Chat::create([
            'message' => $userMessage,
            'reply' => $reply
        ]);

        // Append both messages to history
        $history[] = [
            'role'    => 'user',
            'content' => $userMessage,
            'time'    => now()->format('g:i A'),
        ];
        
        $history[] = [
            'role'    => 'bot',
            'content' => $reply,
            'time'    => now()->format('g:i A'),
        ];

        $chat->update([
            'messages'       => $history,
            'last_active_at' => now(),
        ]);

        return response()->json([
            'reply'           => $reply,
            'conversation_id' => $chat->id,
        ]);
    }

    /* ─────────────────────────────
       GET /api/chats  — sidebar list
    ───────────────────────────────*/
    public function index()
    {
        $chats = ChatHistory::query()
            ->when(
                session('user_id'),
                fn($q) => $q->where('user_id', session('user_id')),
                fn($q) => $q->where('session_id', session()->getId())
            )
            ->orderByDesc('last_active_at')
            ->limit(20)
            ->get(['id', 'title', 'last_active_at'])
            ->map(fn($c) => [
                'id'            => $c->id,
                'title'         => $c->title,
                'relative_time' => $c->relative_time,
            ]);

        return response()->json($chats);
    }

    /* ─────────────────────────────
       GET /api/chats/{id}  — load chat
    ───────────────────────────────*/
    public function show($id)
    {
        $chat = ChatHistory::findOrFail($id);

        if ($chat->user_id && $chat->user_id !== session('user_id')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'id'       => $chat->id,
            'title'    => $chat->title,
            'messages' => $chat->messages ?? [],
        ]);
    }

    /* ─────────────────────────────
       DELETE /api/chats/{id}
    ───────────────────────────────*/
    public function destroy($id)
    {
        $chat = ChatHistory::findOrFail($id);

        if ($chat->user_id && $chat->user_id !== session('user_id')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $chat->delete();
        return response()->json(['success' => true]);
    }

    /* ─────────────────────────────
       PRIVATE HELPERS
    ───────────────────────────────*/
    private static function generateTitle(string $message): string
    {
        return strlen($message) > 50
            ? substr($message, 0, 50) . '…'
            : $message;
    }
}