<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $users = $this->getChatThreads();

        $activeUser = null;
        $messages = collect();

        if ($request->filled('user_id')) {
            $activeUser = User::find($request->input('user_id'));
        } elseif ($users->isNotEmpty()) {
            $activeUser = $users->first();
        }

        if ($activeUser) {
            ChatMessage::where('user_id', $activeUser->id)
                ->where('sender', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true]);

            $messages = ChatMessage::where('user_id', $activeUser->id)
                ->orderBy('created_at', 'asc')
                ->get();
        }

        return view('admin.chat.index', compact('users', 'activeUser', 'messages'));
    }

    public function threads()
    {
        $threads = $this->getChatThreads()->map(function ($u) {
            $last = $u->chatMessages->first();
            return [
                'id'           => $u->id,
                'name'         => $u->name,
                'email'        => $u->email,
                'phone'        => $u->phone,
                'unread_count' => $u->unread_count,
                'last_message' => $last ? ($last->sender === 'admin' ? 'Anda: ' : '') . $last->message : '',
                'last_time'    => $last ? $last->created_at->format('d M, H:i') : '',
            ];
        })->values();

        $totalUnread = $threads->sum('unread_count');

        return response()->json([
            'threads'      => $threads,
            'total_unread' => $totalUnread,
        ]);
    }

    public function messages(User $user)
    {
        ChatMessage::where('user_id', $user->id)
            ->where('sender', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = ChatMessage::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($m) {
                return [
                    'id'      => $m->id,
                    'sender'  => $m->sender,
                    'message' => $m->message,
                    'time'    => $m->created_at->format('d M, H:i'),
                ];
            });

        return response()->json([
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'messages' => $messages,
        ]);
    }

    public function reply(Request $request, User $user)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ], [
            'message.required' => 'Balasan tidak boleh kosong.',
        ]);

        $msg = ChatMessage::create([
            'user_id' => $user->id,
            'sender'  => 'admin',
            'message' => trim($validated['message']),
            'is_read' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => [
                    'id'      => $msg->id,
                    'sender'  => $msg->sender,
                    'message' => $msg->message,
                    'time'    => $msg->created_at->format('d M, H:i'),
                ],
            ], 201);
        }

        return redirect()->route('admin.chat.index', ['user_id' => $user->id])
            ->with('success', 'Balasan terkirim ke ' . $user->name . '.');
    }

    private function getChatThreads()
    {
        return User::whereHas('chatMessages')
            ->withCount(['chatMessages as unread_count' => function ($q) {
                $q->where('sender', 'user')->where('is_read', false);
            }])
            ->with(['chatMessages' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->get()
            ->sortByDesc(function ($u) {
                return optional($u->chatMessages->first())->created_at;
            })
            ->values();
    }
}
