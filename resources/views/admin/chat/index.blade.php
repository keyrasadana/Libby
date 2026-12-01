@extends('layouts.app')

@section('title', 'Pesan Masuk')

@section('content')

<style>
    /* Container utama */
    .chat-layout {
        display: flex;
        height: 75vh;
        min-height: 500px;
        background: #112240;
        border: 1px solid rgba(136, 146, 176, 0.2);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    /* Sidebar kontak */
    .chat-sidebar {
        width: 320px;
        min-width: 280px;
        display: flex;
        flex-direction: column;
        background: #0a192f;
        border-right: 1px solid rgba(136, 146, 176, 0.2);
    }

    .chat-sidebar-header {
        padding: 1.2rem;
        border-bottom: 1px solid rgba(136, 146, 176, 0.2);
        color: white;
        font-weight: bold;
    }

    .chat-contact-list {
        flex: 1;
        overflow-y: auto;
    }

    .chat-contact {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 1rem;
        border-bottom: 1px solid rgba(136, 146, 176, 0.1);
        border-left: 4px solid transparent;
        text-decoration: none;
        transition: background 0.2s;
    }

    .chat-contact:hover {
        background: #1a2f4f;
    }

    .chat-contact.active {
        background: #1a2f4f;
        border-left-color: #2563eb;
    }

    .chat-avatar {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 50%;
        background: #2563eb;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .chat-contact-info {
        flex: 1;
        min-width: 0;
        overflow: hidden;
    }

    .chat-contact-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 3px;
    }

    .chat-contact-name {
        color: #ccd6f6;
        font-size: 0.95rem;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .chat-contact.active .chat-contact-name {
        color: #ffffff;
    }

    .chat-unread {
        background: #ef4444;
        color: white;
        padding: 2px 8px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: bold;
        flex-shrink: 0;
    }

    .chat-last-message {
        color: #8892b0;
        font-size: 0.8rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Ruang chat */
    .chat-main {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        background: #112240;
    }

    .chat-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid rgba(136, 146, 176, 0.2);
        display: flex;
        align-items: center;
        gap: 15px;
        background: #0a192f;
    }

    .chat-header-avatar {
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 50%;
        background: #2563eb;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .chat-header-name {
        margin: 0;
        color: white;
        font-weight: bold;
    }

    .chat-header-email {
        color: #8892b0;
    }

    /* Area pesan */
    .chat-box {
        flex: 1;
        min-height: 0;
        padding: 1.5rem;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .chat-bubble {
        max-width: 70%;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-size: 0.95rem;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .chat-bubble--mine {
        align-self: flex-end;
        background: #1e3a8a;
        color: white;
        border-bottom-right-radius: 2px;
    }

    .chat-bubble--other {
        align-self: flex-start;
        background: #1a2f4f;
        color: #ccd6f6;
        border-bottom-left-radius: 2px;
    }

    .bubble-time {
        font-size: 0.7rem;
        opacity: 0.7;
        margin-top: 5px;
        text-align: right;
    }

    /* Form kirim pesan */
    .chat-input-area {
        padding: 1rem;
        border-top: 1px solid rgba(136, 146, 176, 0.2);
        background: #0a192f;
    }

    .chat-reply-form {
        display: flex;
        gap: 10px;
    }

    .chat-message-input {
        flex: 1;
        min-width: 0;
        background: #112240;
        border: 1px solid rgba(136, 146, 176, 0.3);
        color: white;
        padding: 0.6rem 1rem;
        border-radius: 8px;
    }

    .chat-message-input::placeholder {
        color: #8892b0;
    }

    .chat-message-input:focus {
        outline: none;
        border-color: #2563eb;
    }

    .chat-send-button {
        padding: 0.6rem 1.5rem;
        background: #1e3a8a;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .chat-send-button:hover {
        background: #2563eb;
    }

    .chat-send-button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Tampilan kosong */
    .chat-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #8892b0;
        text-align: center;
        padding: 2rem;
    }

    .chat-empty-icon {
        font-size: 4rem;
        opacity: 0.5;
        margin-bottom: 1rem;
    }

    .chat-empty h5 {
        color: #ccd6f6;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .chat-layout {
            height: 80vh;
            min-height: 450px;
        }

        .chat-sidebar {
            width: 110px;
            min-width: 110px;
        }

        .chat-sidebar-header {
            padding: 1rem 0.5rem;
            font-size: 0.75rem;
            text-align: center;
        }

        .chat-contact {
            padding: 0.8rem 0.4rem;
            flex-direction: column;
            gap: 5px;
            border-left-width: 3px;
        }

        .chat-contact-info {
            width: 100%;
            text-align: center;
        }

        .chat-contact-top {
            justify-content: center;
            flex-wrap: wrap;
        }

        .chat-contact-name {
            font-size: 0.75rem;
        }

        .chat-last-message {
            display: none;
        }

        .chat-bubble {
            max-width: 90%;
        }

        .chat-header {
            padding: 0.8rem;
        }

        .chat-box {
            padding: 1rem;
        }

        .chat-send-button {
            padding: 0.6rem 1rem;
        }
    }
</style>

<div class="chat-layout">

    {{-- KIRI: Sidebar Kontak --}}
    <div class="chat-sidebar">

        <div class="chat-sidebar-header">
            <i class="bi bi-chat-dots me-2"></i>
            Kontak Pelanggan
        </div>

        <div class="chat-contact-list">

            @forelse($conversations as $c)

            <a
                href="{{ route('admin.chat.show', $c) }}"
                class="chat-contact {{ isset($conversation) && $conversation->id === $c->id ? 'active' : '' }}">

                {{-- Avatar --}}
                <div class="chat-avatar">
                    {{ strtoupper(substr($c->user->name, 0, 1)) }}
                </div>

                {{-- Informasi Kontak --}}
                <div class="chat-contact-info">

                    <div class="chat-contact-top">

                        <strong class="chat-contact-name">
                            {{ $c->user->name }}
                        </strong>

                        @php
                        $unread = $c->unreadCountFor(auth()->id());
                        @endphp

                        @if($unread > 0)
                        <span class="chat-unread">
                            {{ $unread }}
                        </span>
                        @endif

                    </div>

                    <div class="chat-last-message">
                        {{ \Illuminate\Support\Str::limit($c->latestMessage->body ?? 'Belum ada pesan', 30) }}
                    </div>

                </div>

            </a>

            @empty

            <div class="p-4 text-center" style="color: #8892b0;">
                Belum ada chat masuk.
            </div>

            @endforelse

        </div>

    </div>

    {{-- KANAN: Ruang Chat --}}
    <div class="chat-main">

        @if(isset($conversation) && $conversation)

        {{-- Header Chat --}}
        <div class="chat-header">

            <div class="chat-header-avatar">
                {{ strtoupper(substr($conversation->user->name, 0, 1)) }}
            </div>

            <div>
                <h6 class="chat-header-name">
                    {{ $conversation->user->name }}
                </h6>

                <small class="chat-header-email">
                    {{ $conversation->user->email }}
                </small>
            </div>

        </div>

        {{-- Area Pesan --}}
        <div
            id="chatBox"
            class="chat-box"
            data-my-id="{{ auth()->id() }}"
            data-conversation-id="{{ $conversation->id }}">

            @foreach($messages as $msg)

            @php
            $isMine = (int) $msg->sender_id === (int) auth()->id();
            @endphp

            <div class="chat-bubble {{ $isMine ? 'chat-bubble--mine' : 'chat-bubble--other' }}">

                {{ $msg->body }}

                <div class="bubble-time">
                    {{ $msg->created_at->format('H:i') }}
                </div>

            </div>

            @endforeach

        </div>

        {{-- Input Chat --}}
        <div class="chat-input-area">

            <form
                id="replyForm"
                class="chat-reply-form"
                data-reply-url="{{ route('admin.chat.reply', $conversation) }}">

                @csrf

                <input
                    type="text"
                    id="messageInput"
                    class="chat-message-input"
                    placeholder="Ketik pesan Anda di sini..."
                    autocomplete="off"
                    maxlength="2000"
                    required>

                <button
                    class="chat-send-button"
                    type="submit"
                    id="sendButton">
                    <i class="bi bi-send me-1"></i>
                    Kirim
                </button>

            </form>

        </div>

        @else

        {{-- Layar Kosong --}}
        <div class="chat-empty">

            <i class="bi bi-chat-square-text chat-empty-icon"></i>

            <h5>
                Pilih kontak untuk mulai membalas pesan
            </h5>

        </div>

        @endif

    </div>

</div>

@endsection

@push('scripts')

@if(isset($conversation) && $conversation)

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const chatBox = document.getElementById('chatBox');
        const form = document.getElementById('replyForm');
        const input = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');

        // Pastikan elemen tersedia
        if (!chatBox || !form || !input) {
            return;
        }

        // Data pengguna dan percakapan
        const myId = Number(chatBox.dataset.myId);
        const convId = chatBox.dataset.conversationId;
        const replyUrl = form.dataset.replyUrl;

        // CSRF Token Laravel
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

        // Scroll otomatis ke pesan terbaru
        function scrollBottom() {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Mengambil waktu pesan
        function getMessageTime(msg) {

            if (msg.time) {
                return msg.time;
            }

            if (msg.created_at) {
                const date = new Date(msg.created_at);

                if (!isNaN(date.getTime())) {
                    return date.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    });
                }
            }

            return '';
        }

        // Membuat bubble pesan
        function appendBubble(msg, mine) {

            if (!msg || typeof msg.body !== 'string') {
                return;
            }

            const div = document.createElement('div');

            div.className = 'chat-bubble ' +
                (mine ? 'chat-bubble--mine' : 'chat-bubble--other');

            // Tampilkan pesan dengan aman
            const messageText = document.createElement('div');
            messageText.textContent = msg.body;

            const time = document.createElement('div');
            time.className = 'bubble-time';
            time.textContent = getMessageTime(msg);

            div.appendChild(messageText);
            div.appendChild(time);

            chatBox.appendChild(div);

            scrollBottom();
        }

        // Scroll saat halaman pertama dibuka
        scrollBottom();

        // Mengirim pesan menggunakan AJAX
        form.addEventListener('submit', async function(e) {

            e.preventDefault();

            const body = input.value.trim();

            if (!body) {
                return;
            }

            if (!replyUrl) {
                alert('URL pengiriman pesan tidak ditemukan.');
                return;
            }

            const originalButtonText = sendButton.innerHTML;

            input.value = '';
            input.disabled = true;
            sendButton.disabled = true;

            try {

                const res = await fetch(replyUrl, {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },

                    body: JSON.stringify({
                        body: body
                    })

                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {

                    alert(data.message || 'Gagal mengirim pesan.');

                    input.value = body;

                    return;
                }

                // Tampilkan pesan setelah berhasil disimpan
                appendBubble(data.message, true);

            } catch (err) {

                console.error('Kesalahan pengiriman pesan:', err);

                alert('Terjadi kesalahan jaringan.');

                input.value = body;

            } finally {

                input.disabled = false;
                sendButton.disabled = false;
                sendButton.innerHTML = originalButtonText;

                input.focus();

            }

        });

        // Menerima pesan secara realtime menggunakan Laravel Echo
        if (window.Echo) {

            window.Echo.private('chat.' + convId)

                .listen('.message.sent', function(e) {

                    // Hindari menampilkan pesan sendiri dua kali
                    if (Number(e.sender_id) === myId) {
                        return;
                    }

                    appendBubble(e, false);

                });

        }

    });
</script>

@endif

@endpush
