<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function messages()
    {
        $userId = Auth::id();

        ChatMessage::where('user_id', $userId)
            ->where('sender', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = ChatMessage::where('user_id', $userId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($m) {
                return [
                    'id'      => $m->id,
                    'sender'  => $m->sender,
                    'message' => $m->message,
                    'time'    => $m->created_at->format('H:i'),
                    'date'    => $m->created_at->format('d M'),
                ];
            });

        return response()->json([
            'messages' => $messages,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ], [
            'message.required' => 'Pesan tidak boleh kosong.',
            'message.max'      => 'Pesan maksimal 1000 karakter.',
        ]);

        $msg = ChatMessage::create([
            'user_id' => Auth::id(),
            'sender'  => 'user',
            'message' => trim($validated['message']),
            'is_read' => false,
        ]);

        return response()->json([
            'message' => [
                'id'      => $msg->id,
                'sender'  => $msg->sender,
                'message' => $msg->message,
                'time'    => $msg->created_at->format('H:i'),
                'date'    => $msg->created_at->format('d M'),
            ],
        ], 201);
    }
}
