<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Channel percakapan — hanya user pemilik & admin yang boleh akses
Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    $conversation = Conversation::find($conversationId);
    if (! $conversation) return false;

    if ($user->is_admin) return true;

    return $conversation->user_id === $user->id;
});

// Channel notifikasi admin
Broadcast::channel('admin.notifications', function ($user) {
    return (bool) $user->is_admin;
});
