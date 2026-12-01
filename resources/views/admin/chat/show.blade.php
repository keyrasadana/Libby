@extends('layouts.app')

@section('title', 'Chat: ' . $conversation->user->name)

@section('content')

<style>
    /* Header halaman */
    .chat-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 1.5rem;
    }

    .chat-page-title {
        color: white;
        margin-bottom: 0.25rem;
    }

    .chat-page-email {
        color: #8892b0;
        margin-bottom: 0;
    }

    /* Container chat */
    .chat-container {
        background: #112240;
        border-radius: 12px;
        padding: 1.5rem;
    }

    /* Area pesan */
    .chat-box {
        height: 55vh;
        min-height: 300px;
        overflow-y: auto;
        padding: 1.25rem;
        background: #0a192f;
        border: 1px solid rgba(136, 146, 176, 0.15);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    /* Bubble pesan */
    .chat-bubble {
        max-width: 75%;
        padding: 0.65rem 1rem;
        border-radius: 14px;
        font-size: 0.95rem;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .chat-bubble--mine {
        align-self: flex-end;
        background: #1e3a8a;
        color: white;
    }

    .chat-bubble--other {
        align-self: flex-start;
        background: #1a2f4f;
        color: #ccd6f6;
    }

    /* Waktu pesan */
    .bubble-time {
        font-size: 0.7rem;
        opacity: 0.7;
        margin-top: 0.25rem;
        text-align: right;
    }

    /* Form balasan */
    .chat-reply-form {
        display: flex;
        gap: 0.5rem;
    }

    .chat-message-input {
        flex: 1;
        min-width: 0;
    }

    .chat-message-input:focus {
        outline: none;
        border-color: #2563eb;
    }

    .chat-send-button {
        flex-shrink: 0;
    }

    .chat-send-button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Responsive */
    @media (max-width: 576px) {

        .chat-page-header {
            align-items: flex-start;
        }

        .chat-page-title {
            font-size: 1.25rem;
        }

        .chat-container {
            padding: 0.75rem;
        }

        .chat-box {
            height: 60vh;
            padding: 0.75rem;
        }

        .chat-bubble {
            max-width: 90%;
        }

        .chat-send-button {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
    }
</style>

{{-- Header Halaman --}}
<div class="chat-page-header">

    <div>

        <h2 class="chat-page-title">
            Chat: {{ $conversation->user->name }}
        </h2>

        <p class="chat-page-email small">
            {{ $conversation->user->email }}
        </p>

    </div>

    <a
        href="{{ route('admin.chat.index') }}"
        class="btn btn-outline-libby">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>

</div>

{{-- Container Chat --}}
<div class="chat-container">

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

    {{-- Form Kirim Pesan --}}
    <form
        id="replyForm"
        class="chat-reply-form"
        data-reply-url="{{ route('admin.chat.reply', $conversation) }}">

        @csrf

        <input
            type="text"
            id="messageInput"
            class="form-control-libby chat-message-input"
            placeholder="Balas pesan..."
            autocomplete="off"
            maxlength="2000"
            required>

        <button
            class="btn btn-primary-libby px-4 chat-send-button"
            type="submit"
            id="sendButton">
            <i class="bi bi-send"></i>
        </button>

    </form>

</div>

@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const chatBox = document.getElementById('chatBox');
        const form = document.getElementById('replyForm');
        const input = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');

        // Periksa elemen
        if (!chatBox || !form || !input) {
            return;
        }

        // Ambil data percakapan
        const myId = Number(chatBox.dataset.myId);
        const convId = chatBox.dataset.conversationId;
        const replyUrl = form.dataset.replyUrl;

        // Ambil CSRF Token
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

        // Scroll otomatis ke bawah
        function scrollBottom() {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Format waktu pesan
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

        // Menampilkan bubble pesan
        function appendBubble(msg, mine) {

            if (!msg || typeof msg.body !== 'string') {
                return;
            }

            const div = document.createElement('div');

            div.className = 'chat-bubble ' +
                (mine ? 'chat-bubble--mine' : 'chat-bubble--other');

            // Isi pesan
            const messageText = document.createElement('div');

            messageText.textContent = msg.body;

            // Waktu pesan
            const time = document.createElement('div');

            time.className = 'bubble-time';

            time.textContent = getMessageTime(msg);

            // Gabungkan elemen
            div.appendChild(messageText);
            div.appendChild(time);

            // Masukkan ke chat
            chatBox.appendChild(div);

            scrollBottom();
        }

        // Scroll ke pesan paling baru saat halaman dibuka
        scrollBottom();

        // Proses pengiriman pesan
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

            // Kosongkan input sementara
            input.value = '';

            input.disabled = true;

            sendButton.disabled = true;

            try {

                // Request ke Laravel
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

                // Jika gagal
                if (!res.ok) {

                    alert(data.message || 'Gagal mengirim balasan.');

                    input.value = body;

                    return;
                }

                // Jika berhasil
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

        // Menerima pesan realtime
        if (window.Echo) {

            window.Echo.private('chat.' + convId)

                .listen('.message.sent', function(e) {

                    // Jangan tampilkan pesan sendiri dua kali
                    if (Number(e.sender_id) === myId) {
                        return;
                    }

                    appendBubble(e, false);

                });

        }

    });
</script>

@endpush
