@extends('layouts.app')

@section('title', 'Chat dengan Admin')

@push('styles')
<style>
    .chat-wrapper {
        max-width: 800px;
        margin: 0 auto;
        background: var(--navy-blue);
        border-radius: var(--radius);
        border: 1px solid rgba(136, 146, 176, .15);
        display: flex;
        flex-direction: column;
        height: 75vh;
        overflow: hidden;
    }

    .chat-header {
        padding: 1rem 1.5rem;
        background: var(--midnight-blue);
        border-bottom: 1px solid rgba(136, 146, 176, .15);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .chat-header-avatar {
        width: 45px;
        height: 45px;
        background: var(--blue);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .chat-body {
        flex: 1;
        padding: 1.5rem;
        overflow-y: auto;
        background: var(--navy-blue);
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .bubble {
        max-width: 75%;
        padding: .75rem 1rem;
        border-radius: 12px;
        font-size: .95rem;
        line-height: 1.4;
        animation: fadeIn .2s ease;
    }

    .bubble-me {
        align-self: flex-end;
        background: var(--blue);
        color: white;
        border-bottom-right-radius: 2px;
    }

    .bubble-them {
        align-self: flex-start;
        background: var(--midnight-blue);
        border: 1px solid rgba(136, 146, 176, .2);
        color: var(--grey-light);
        border-bottom-left-radius: 2px;
    }

    .bubble-time {
        font-size: .7rem;
        opacity: .7;
        margin-top: .3rem;
        text-align: right;
    }

    .chat-footer {
        padding: 1rem;
        background: var(--midnight-blue);
        border-top: 1px solid rgba(136, 146, 176, .15);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@section('content')
<div class="chat-wrapper">
    <!-- Header -->
    <div class="chat-header">
        <div class="chat-header-avatar"><i class="bi bi-headset"></i></div>
        <div>
            <h5 class="mb-0 text-white-libby">Admin Libby</h5>
            <small class="text-success"><i class="bi bi-circle-fill" style="font-size: 8px;"></i> Online</small>
        </div>
    </div>

    <!-- Area Chat -->
    <div
        class="chat-body"
        id="chatBox"
        data-my-id="{{ auth()->id() }}"
        data-conversation-id="{{ $conversation->id }}">
        @forelse($messages as $msg)
        <div class="bubble {{ $msg->sender_id === auth()->id() ? 'bubble-me' : 'bubble-them' }}">
            {{ $msg->body }}
            <div class="bubble-time">{{ $msg->created_at->format('H:i') }}</div>
        </div>
        @empty
        <div class="text-center text-grey my-auto" id="emptyState">
            <i class="bi bi-chat-dots fs-1 d-block mb-2"></i>
            Belum ada pesan. Mulai percakapan sekarang.
        </div>
        @endforelse
    </div>

    <!-- Input Chat -->
    <div class="chat-footer">
        <form
            id="chatForm"
            class="d-flex gap-2"
            data-send-url="{{ route('chat.send') }}">
            @csrf
            <input type="text" id="messageInput" class="form-control-libby"
                placeholder="Ketik pesan Anda di sini..." autocomplete="off" maxlength="2000" required>
            <button class="btn btn-primary-libby px-4" type="submit">
                <i class="bi bi-send me-1"></i> Kirim
            </button>
        </form>
    </div>
</div>
@endsection


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const chatBox = document.getElementById('chatBox');
        const form = document.getElementById('chatForm');
        const input = document.getElementById('messageInput');

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

        const myId = Number(chatBox.dataset.myId);
        const convId = chatBox.dataset.conversationId;
        const sendUrl = form.dataset.sendUrl;

        // Scroll otomatis ke pesan terbaru
        function scrollBottom() {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Menghapus tampilan pesan kosong
        function removeEmpty() {
            const empty = document.getElementById('emptyState');
            if (empty) empty.remove();
        }

        // Mengamankan teks pesan
        function escapeHtml(s) {
            return String(s).replace(/[&<>"']/g, function(c) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                } [c];
            });
        }

        // Menampilkan pesan
        function appendBubble(msg, mine) {

            removeEmpty();

            const div = document.createElement('div');

            div.className = 'bubble ' + (mine ? 'bubble-me' : 'bubble-them');

            div.innerHTML =
                escapeHtml(msg.body) +
                '<div class="bubble-time">' +
                escapeHtml(msg.time ?? '') +
                '</div>';

            chatBox.appendChild(div);

            scrollBottom();
        }

        scrollBottom();

        // Mengirim pesan melalui AJAX
        form.addEventListener('submit', async function(e) {

            e.preventDefault();

            const body = input.value.trim();

            if (!body) return;

            input.value = '';

            try {

                const res = await fetch(sendUrl, {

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

                if (!res.ok) {

                    const err = await res.json().catch(() => ({}));

                    alert(err.message || 'Gagal mengirim pesan.');

                    input.value = body;

                    return;
                }

                const data = await res.json();

                // Menampilkan pesan yang berhasil dikirim
                appendBubble(data.message, true);

            } catch (err) {

                console.error(err);

                alert('Terjadi kesalahan jaringan.');

                input.value = body;

            }

        });

        // Menerima pesan secara realtime
        if (window.Echo) {

            window.Echo.private('chat.' + convId)

                .listen('.message.sent', function(e) {

                    if (Number(e.sender_id) === myId) return;

                    appendBubble(e, false);

                });

        }

    });
</script>

@endpush
