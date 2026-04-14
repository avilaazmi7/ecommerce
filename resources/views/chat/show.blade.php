{{-- resources/views/chat/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat - {{ auth()->user()->role === 'user' ? $chat->penjual->name : $chat->user->name }} - Glow Beauty</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', 'Inter', sans-serif;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #f472b6, #ec489a);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #ec489a, #db2777);
        }

        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            background: #ffffff;
            scroll-behavior: smooth;
            position: relative;
        }

        /* GLOW BEAUTY Watermark */
        .messages-container::before {
            content: 'GLOW BEAUTY';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            font-size: 72px;
            font-weight: 800;
            letter-spacing: 6px;
            color: #f472b6;
            opacity: 0.06;
            pointer-events: none;
            z-index: 0;
            white-space: nowrap;
            user-select: none;
        }

        /* Message Bubble Styles */
        .message-bubble {
            max-width: 75%;
            width: fit-content;
            word-wrap: break-word;
            animation: messageSlideIn 0.3s cubic-bezier(0.34, 1.2, 0.64, 1);
            position: relative;
            transition: transform 0.2s ease;
            z-index: 1;
        }

        .message-bubble:hover {
            transform: scale(1.02);
        }

        @keyframes messageSlideIn {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .message-sent {
            background: linear-gradient(135deg, #f472b6, #ec489a);
            color: #fff;
            border-radius: 20px 20px 5px 20px;
            box-shadow: 0 2px 8px rgba(236, 72, 153, 0.15);
        }

        .message-received {
            background: #f0f0f0;
            color: #1f2937;
            border-radius: 20px 20px 20px 5px;
            border: 1px solid #fbcfe8;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .message-time {
            font-size: 0.65rem;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }

        .message-sent .message-time {
            color: rgba(255, 255, 255, 0.8);
            justify-content: flex-end;
        }

        .message-received .message-time {
            color: #9ca3af;
        }

        /* Typing Indicator */
        .typing-indicator {
            display: flex;
            gap: 5px;
            padding: 8px 0;
        }

        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: #f472b6;
            border-radius: 50%;
            animation: typingPulse 1.4s infinite ease-in-out;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingPulse {
            0%, 60%, 100% {
                transform: translateY(0);
                opacity: 0.4;
            }
            30% {
                transform: translateY(-8px);
                opacity: 1;
            }
        }

        /* Date Separator */
        .date-separator {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 24px 0;
            position: relative;
            z-index: 1;
        }

        .date-separator::before,
        .date-separator::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, #f472b6, transparent);
        }

        .date-separator span {
            font-size: 0.7rem;
            color: #f472b6;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: #fef2f8;
            padding: 5px 12px;
            border-radius: 20px;
        }

        /* Input Styles */
        #messageInput {
            transition: all 0.2s ease;
            background: #f9fafb;
            border: 2px solid #fbcfe8;
            color: #1f2937;
            resize: none;
        }

        #messageInput:focus {
            border-color: #f472b6;
            outline: none;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(244, 114, 182, 0.1);
        }

        #messageInput::placeholder {
            color: #9ca3af;
        }

        /* Avatar Styles */
        .avatar {
            transition: all 0.3s ease;
        }

        .avatar:hover {
            transform: scale(1.05);
        }

        /* Quick Replies */
        .quick-reply-btn {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fef2f8;
            color: #f472b6;
            border: 1px solid #fbcfe8;
        }

        .quick-reply-btn:hover {
            transform: translateY(-2px);
            background: #f472b6;
            color: white;
            border-color: #f472b6;
        }

        /* Button Animations */
        .action-btn {
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #f472b6, #ec489a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Message Status Icons */
        .status-icon {
            transition: all 0.2s ease;
        }

        /* Card Styles */
        .light-card {
            background: #fef2f8;
            border: 1px solid #fbcfe8;
        }
        
        .bg-gradient-pink {
            background: linear-gradient(135deg, #fdf2f8 0%, #fff1f3 100%);
        }
        
        .border-pink-light {
            border-color: #fbcfe8;
        }
    </style>
</head>
<body class="h-screen overflow-hidden" style="background:#fef2f8">

    <div class="flex h-screen flex-col relative">

        <!-- CHAT HEADER - Light Theme -->
        <div class="relative overflow-hidden flex-shrink-0" style="background: white; border-bottom: 2px solid #fef2f8;">
            <div class="absolute top-0 right-0 w-96 h-96 opacity-5 pointer-events-none">
                <i class="fas fa-spa text-9xl absolute top-10 right-10" style="color: #f472b6;"></i>
                <i class="fas fa-leaf text-8xl absolute bottom-10 right-32" style="color: #f472b6;"></i>
                <i class="fas fa-fill-drip text-7xl absolute top-20 right-48" style="color: #f472b6;"></i>
            </div>

            <div class="relative px-6 py-5">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    {{-- User Info --}}
                    <div class="flex items-center gap-4">
                        @php
                            if (auth()->user()->role === 'user') {
                                $otherParty = $chat->penjual;
                                $otherName  = $otherParty->name ?? 'Penjual Skincare';
                                $otherRole  = 'Penjual';
                            } else {
                                $otherParty = $chat->user;
                                $otherName  = $otherParty->name ?? 'Pembeli';
                                $otherRole  = 'Pembeli';
                            }
                            $otherInitial = strtoupper(substr($otherName, 0, 1));
                        @endphp

                        <div class="relative avatar">
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-white font-bold text-3xl shadow-lg"
                                 style="background: linear-gradient(135deg, #f472b6, #ec489a);">
                                {{ $otherInitial }}
                            </div>
                            <span class="absolute bottom-0 right-0 w-4 h-4 bg-green-500 rounded-full border-2 border-white shadow-lg"></span>
                        </div>

                        <div>
                            <h2 class="font-bold text-gray-900 text-2xl flex items-center gap-2">
                                {{ $otherName }}
                                <i class="fas fa-check-circle text-pink-500 text-sm"></i>
                            </h2>
                            <div class="flex items-center gap-2 mt-2 flex-wrap">
                                <span class="text-xs px-3 py-1.5 rounded-full inline-flex items-center gap-2 bg-pink-50 text-pink-600">
                                    <i class="fas fa-user-tie text-xs"></i>
                                    <span>{{ $otherRole }}</span>
                                </span>
                                <span class="text-xs px-3 py-1.5 rounded-full inline-flex items-center gap-2 bg-gray-100 text-gray-600">
                                    <i class="fas fa-hashtag text-xs"></i>
                                    <span>{{ $chat->pesanan->kode_pesanan ?? '#' . $chat->pesanan_id }}</span>
                                </span>
                                <span class="text-xs px-3 py-1.5 rounded-full inline-flex items-center gap-2 bg-green-50 text-green-600">
                                    <i class="fas fa-circle text-green-500 text-[8px]"></i>
                                    <span>Online</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <a href="{{ route('chat.index') }}" 
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-xl font-semibold transition-all shadow-md hover:shadow-lg transform hover:scale-105 duration-200">
                            <i class="fas fa-arrow-left text-sm"></i> 
                            <span>Kembali Ke Chat</span>
                        </a>

                        @php
                            $pesananId   = $chat->pesanan_id;
                            $linkPesanan = auth()->user()->role === 'user'
                                ? route('pesanan.show', $pesananId)
                                : route('pesanan.masuk.detail', $pesananId);
                        @endphp
                        <a href="{{ $linkPesanan }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-pink-400 to-pink-500 text-white rounded-xl font-semibold transition-all shadow-md hover:shadow-lg transform hover:scale-105 duration-200">
                            <i class="fas fa-shopping-bag text-sm"></i>
                            <span>Detail Pesanan Skincare</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- MESSAGES CONTAINER -->
        <div id="messagesContainer" class="messages-container">
            @php $lastDate = null; @endphp

            @foreach($messages as $message)
                @php
                    $isSent      = $message->sender_id == auth()->id();
                    $messageText = $message->pesan ?? $message->message ?? '';
                    $currentDate = $message->created_at->format('Y-m-d');

                    if ($lastDate != $currentDate) {
                        $dateDisplay = $message->created_at->isToday()
                            ? 'Hari Ini'
                            : ($message->created_at->isYesterday()
                                ? 'Kemarin'
                                : $message->created_at->format('d F Y'));
                        echo '<div class="date-separator"><span>' . $dateDisplay . '</span></div>';
                        $lastDate = $currentDate;
                    }
                @endphp

                <div class="flex {{ $isSent ? 'justify-end' : 'justify-start' }} mb-4 items-end gap-2 relative z-10">

                    @if(!$isSent)
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0 mb-4 avatar"
                             style="background: linear-gradient(135deg, #f472b6, #ec489a);">
                            {{ $otherInitial }}
                        </div>
                    @endif

                    <div class="message-bubble {{ $isSent ? 'message-sent' : 'message-received' }} px-5 py-3">
                        <p class="text-sm leading-relaxed whitespace-pre-wrap">{{ $messageText }}</p>
                        <div class="message-time">
                            {{-- HAPUS icon jam, ganti dengan ceklis --}}
                            <span>{{ $message->created_at->format('H:i') }}</span>
                            @if($isSent)
                                @if($message->is_read)
                                    <i class="fas fa-check-double text-[10px] status-icon text-green-500"></i>
                                @else
                                    <i class="fas fa-check-double text-[10px] status-icon" style="color: rgba(255,255,255,0.8);"></i>
                                @endif
                            @endif
                        </div>
                    </div>

                @if($isSent)
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0 mb-4 avatar"
                        style="background: linear-gradient(135deg, #f472b6, #ec489a);">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                @endif
            </div>
        @endforeach

        <div id="typingIndicator" class="hidden justify-start mb-4 items-end gap-2 relative z-10">
            <div class="message-bubble message-received px-5 py-3">
                <div class="typing-indicator">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <div class="message-time mt-1">
                    <span>mengetik...</span>
                </div>
            </div>
        </div>
    </div>

    {{-- QUICK REPLIES - Light Theme --}}
    @if(auth()->user()->role === 'user')
    <div id="quickRepliesPanel" class="flex-shrink-0" style="background: white; border-top: 2px solid #fef2f8;">
        @if(session('welcome_pesanan'))
        @php $wp = session('welcome_pesanan'); $fotos = $wp['fotos'] ?? []; @endphp
        <div class="mx-4 mt-4 mb-3 rounded-2xl p-4 light-card">
            <div class="flex gap-3">

                {{-- FOTO PRODUK / FALLBACK ICON --}}
                <div class="flex flex-col items-start justify-center flex-shrink-0">
                    @if(count($fotos) > 0)
                        <div class="flex gap-1">
                            @foreach($fotos as $foto)
                                <div class="rounded-xl overflow-hidden border border-pink-100 flex-shrink-0"
                                    style="width: 44px; height: 44px;">
                                    <img src="{{ asset('storage/' . $foto) }}"
                                        alt="Foto produk skincare"
                                        class="w-full h-full object-cover"
                                        onerror="this.parentElement.innerHTML='<div style=\'width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#f472b6,#ec489a);display:flex;align-items:center;justify-content:center\'><i class=\'fas fa-box\' style=\'color:white;font-size:18px\'></i></div>'">
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0"
                            style="background: linear-gradient(135deg, #f472b6, #ec489a);">
                            <i class="fas fa-box text-white text-xl"></i>
                        </div>
                    @endif
                </div>

                {{-- INFO PESANAN --}}
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold mb-1 text-pink-600">Pesanan Skincare Aktif</p>
                    <p class="font-bold text-gray-900 text-sm truncate" title="{{ $wp['nama'] }}">
                        {{ $wp['nama'] }}
                    </p>
                    <div class="flex gap-3 mt-2 text-xs">
                        <span class="text-gray-500">{{ $wp['jumlah'] }} item</span>
                        <span class="text-gray-300">•</span>
                        <span class="text-pink-600 font-semibold">{{ $wp['total'] }}</span>
                    </div>
                    <span class="inline-block mt-2 text-xs px-3 py-1 rounded-full bg-green-50 text-green-600 font-semibold">
                        {{ $wp['status'] }}
                    </span>
                </div>

                {{-- KODE & WAKTU --}}
                <div class="text-right flex-shrink-0">
                    <p class="text-xs text-gray-400">{{ $wp['kode'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $wp['waktu'] }}</p>
                </div>

            </div>
        </div>
        @endif

        <div class="px-4 py-3">
            <p class="text-xs font-semibold mb-3 text-gray-500 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-bolt text-pink-500"></i>
                Pertanyaan Cepat Skincare
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach([
                    'Kapan pesanan skincare saya akan sampai?',
                    'Bisa ganti varian produk?',
                    'Batalkan pesanan skincare',
                    'Produk tidak sesuai dengan deskripsi',
                    'Cek status pembatalan pesanan',
                    'Request packing aman untuk skincare',
                    'Kustomisasi produk skincare'
                ] as $opt)
                    <button onclick="useQuickReply(this)"
                            data-text="{{ $opt }}"
                            class="quick-reply-btn text-xs font-semibold rounded-full px-4 py-2 transition-all duration-200">
                        <i class="fas fa-comment-dots mr-1 text-[10px]"></i>
                        {{ $opt }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- MESSAGE INPUT - Light Theme -->
    <div class="flex-shrink-0" style="background: white; border-top: 2px solid #fef2f8;">
        <form id="messageForm" class="p-4 flex gap-3 items-end">
            @csrf
            <input type="hidden" id="chat_id" value="{{ $chat->id }}">
            <input type="hidden" id="last_message_id" value="{{ $messages->last()->id ?? 0 }}">

            <div class="flex-1 relative">
                <textarea id="messageInput"
                    rows="1"
                    placeholder="Ketik pesan... (Shift+Enter untuk new line)"
                    class="w-full resize-none rounded-2xl px-5 py-3 outline-none transition-all text-sm"
                    style="background: #f9fafb; border: 2px solid #fbcfe8; color: #1f2937; max-height: 120px; line-height: 1.5;"></textarea>
            </div>

            <button type="submit"
                class="w-12 h-12 text-white rounded-2xl flex items-center justify-center flex-shrink-0 transition-all duration-200 hover:scale-105 active:scale-95"
                    style="background: linear-gradient(135deg, #f472b6, #ec489a); box-shadow: 0 2px 8px rgba(244, 114, 182, 0.2);">
                <i class="fas fa-paper-plane text-base"></i>
            </button>
        </form>
        <div class="text-center pb-3" style="font-size: 10px; color: #9ca3af;">
            <i class="fas fa-shield-alt mr-1"></i>
            Pesan terenkripsi end-to-end
        </div>
        </div>
    </div>

    <script>
    const chatId        = {{ $chat->id }};
    const currentUserId = {{ auth()->id() }};
    let lastMessageId   = {{ $messages->last()->id ?? 0 }};
    let isLoading       = false;
    let isSending       = false;
    let hasUserSentMessage = false;

    const messagesContainer = document.getElementById('messagesContainer');
    const messageForm       = document.getElementById('messageForm');
    const messageInput      = document.getElementById('messageInput');
    const typingIndicator   = document.getElementById('typingIndicator');
    const submitBtn         = messageForm.querySelector('button[type="submit"]');
    const quickRepliesPanel = document.getElementById('quickRepliesPanel');

    function scrollToBottom(smooth = true) {
        messagesContainer.scrollTo({
            top: messagesContainer.scrollHeight,
            behavior: smooth ? 'smooth' : 'auto'
        });
    }

    function hideQuickReplies() {
        if (!quickRepliesPanel) return;
        quickRepliesPanel.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
        quickRepliesPanel.style.opacity = '0';
        quickRepliesPanel.style.transform = 'translateY(20px)';
        setTimeout(() => {
            if (quickRepliesPanel) quickRepliesPanel.remove();
        }, 400);
    }

    function useQuickReply(btn) {
        messageInput.value = btn.dataset.text;
        messageInput.focus();
        messageInput.dispatchEvent(new Event('input'));
        messageInput.style.height = 'auto';
        messageInput.style.height = messageInput.scrollHeight + 'px';
    }

    async function sendMessage(message) {
        if (isSending || !message.trim()) return;
        isSending = true;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-pulse text-base"></i>';

        try {
            const response = await fetch(`/chat/${chatId}/send`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ pesan: message })
            });
            const data = await response.json();
            if (data.success) {
                appendMessage(data.message, true);
                messageInput.value = '';
                messageInput.style.height = 'auto';
                lastMessageId = data.message.id;
                scrollToBottom();
                if (!hasUserSentMessage) {
                    hasUserSentMessage = true;
                    hideQuickReplies();
                }
            }
        } catch (error) {
            console.error('Error sending message:', error);
        } finally {
            isSending = false;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane text-base"></i>';
        }
    }

    function appendMessage(message, isSent) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `flex ${isSent ? 'justify-end' : 'justify-start'} mb-4 items-end gap-2 relative z-10`;

        const messageText  = message.pesan || message.message || '';
        const timeText     = message.formatted_time || message.waktu
                           || new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        const otherInitial = '{{ $otherInitial }}';
        const userInitial  = '{{ substr(auth()->user()->name, 0, 1) }}';

        let html = '';
        if (!isSent) {
            html += `<div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0 mb-4 avatar" style="background: linear-gradient(135deg, #f472b6, #ec489a);">${otherInitial}</div>`;
        }
        html += `
            <div class="message-bubble ${isSent ? 'message-sent' : 'message-received'} px-5 py-3">
                <p class="text-sm leading-relaxed whitespace-pre-wrap">${escapeHtml(messageText)}</p>
                <div class="message-time">
                    <span>${timeText}</span>
                    ${isSent ? '<i class="fas fa-check-double text-[10px] status-icon" style="color: rgba(255,255,255,0.8);"></i>' : ''}
                </div>
            </div>`;
        if (isSent) {
            html += `<div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0 mb-4 avatar" style="background: linear-gradient(135deg, #f472b6, #ec489a);">${userInitial}</div>`;
        }

        messageDiv.innerHTML = html;
        messagesContainer.insertBefore(messageDiv, typingIndicator);

        // Add fade-in animation
        messageDiv.style.animation = 'messageSlideIn 0.3s ease-out';
    }

    function escapeHtml(s) {
        if (!s) return '';
        return s.replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;')
                .replace(/\n/g, '<br>');
    }

    async function getNewMessages() {
        if (isLoading) return;
        try {
            isLoading = true;
            const response = await fetch(`/chat/${chatId}/poll?since=${lastMessageId}`);
            const data = await response.json();
            if (data.success && data.messages.length > 0) {
                data.messages.forEach(msg => {
                    appendMessage(msg, msg.is_me);
                    if (msg.id > lastMessageId) lastMessageId = msg.id;
                });
                scrollToBottom();
            }
        } catch(e) {
            console.error('Error fetching messages:', e);
        } finally {
            isLoading = false;
        }
    }

    // Auto-resize textarea
    messageInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 120) + 'px';
    });

    messageForm.addEventListener('submit', e => {
        e.preventDefault();
        const msg = messageInput.value.trim();
        if (msg) sendMessage(msg);
    });

    messageInput.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            const msg = messageInput.value.trim();
            if (msg) sendMessage(msg);
        }
    });

    // Polling for new messages
    setInterval(getNewMessages, 3000);

    // Initial scroll to bottom
    setTimeout(() => {
        scrollToBottom(false);
        messageInput.focus();
    }, 100);
    </script>
</body>
</html>