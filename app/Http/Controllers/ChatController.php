<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\NewChatNotification;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /* ============================================================
       USER
       ============================================================ */

    public function index()
    {
        $conversation = Conversation::forUser(Auth::id());

        // Tandai pesan dari admin sudah dibaca oleh user
        $conversation->messages()
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $conversation->messages()
            ->with('sender')
            ->get();

        return view('chat.index', compact('conversation', 'messages'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Pesan tidak boleh kosong.',
            'body.max'      => 'Pesan maksimal 2000 karakter.',
        ]);

        $conversation = Conversation::forUser(Auth::id());

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'body'            => $request->body,
        ]);

        $message->load('sender');

        $conversation->update([
            'last_message_at' => $message->created_at
        ]);

        // Broadcast ke channel percakapan
        broadcast(new MessageSent($message))->toOthers();

        // Notifikasi ke semua admin online
        broadcast(new NewChatNotification($message));

        return response()->json([
            'message' => [
                'id'        => $message->id,
                'body'      => $message->body,
                'sender_id' => $message->sender_id,
                'time'      => $message->created_at->format('H:i'),
            ],
        ]);
    }

    /* ============================================================
       ADMIN
    ============================================================ */

    public function adminIndex()
    {
        $conversations = Conversation::with(['user', 'latestMessage'])
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        // Otomatis buka chat pertama jika ada
        $conversation = $conversations->first();

        if ($conversation) {

            // Tandai pesan dari user sudah dibaca admin
            $conversation->messages()
                ->where('sender_id', $conversation->user_id)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            $messages = $conversation->messages()
                ->with('sender')
                ->get();
        } else {
            $messages = collect();
        }

        return view(
            'admin.chat.index',
            compact('conversations', 'conversation', 'messages')
        );
    }

    public function adminShow(Conversation $conversation)
    {
        // Tandai pesan dari user pada percakapan ini sudah dibaca
        $conversation->messages()
            ->where('sender_id', $conversation->user_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if (is_null($conversation->admin_id)) {
            $conversation->update([
                'admin_id' => Auth::id()
            ]);
        }

        $messages = $conversation->messages()
            ->with('sender')
            ->get();

        return view(
            'admin.chat.show',
            compact('conversation', 'messages')
        );
    }

    public function adminReply(Request $request, Conversation $conversation)
    {
        $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'body'            => $request->body,
            'is_read'         => false,
        ]);

        $message->load('sender');

        $conversation->update([
            'last_message_at' => $message->created_at,
            'updated_at'      => $message->created_at
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'message' => [
                'id'        => $message->id,
                'body'      => $message->body,
                'sender_id' => $message->sender_id,
                'time'      => $message->created_at->format('H:i'),
            ],
        ]);
    }
}
