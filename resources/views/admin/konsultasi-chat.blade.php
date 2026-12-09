<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Balas Konsultasi {{ $pengguna->username }} - Admin Urban Farming</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('/img/bg.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #304238;
        }
        .chat-header {
            background: linear-gradient(110deg, #2d7559, #49b88e);
        }
        #chatContainer::-webkit-scrollbar {
            width: 6px;
        }
        #chatContainer::-webkit-scrollbar-track {
            background: transparent;
        }
        #chatContainer::-webkit-scrollbar-thumb {
            background: #c3decb;
            border-radius: 9999px;
        }
        #chatContainer::-webkit-scrollbar-thumb:hover {
            background: #95c5a5;
        }
        @keyframes chatShellIn {
            0% {
                opacity: 0;
                transform: translateY(24px) scale(0.975);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .chat-shell {
            animation: chatShellIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes msgInLeft {
            0% {
                opacity: 0;
                transform: translateX(-16px) translateY(6px);
            }
            100% {
                opacity: 1;
                transform: translateX(0) translateY(0);
            }
        }
        @keyframes msgInRight {
            0% {
                opacity: 0;
                transform: translateX(16px) translateY(6px);
            }
            100% {
                opacity: 1;
                transform: translateX(0) translateY(0);
            }
        }
        .msg-in-left {
            animation: msgInLeft 0.38s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .msg-in-right {
            animation: msgInRight 0.38s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes emojiPop {
            0% {
                opacity: 0;
                transform: translateY(10px) scale(0.94);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .emoji-pop {
            animation: emojiPop 0.22s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
    </style>
</head>
<body class="w-screen h-screen m-0 overflow-hidden p-3 sm:p-5 md:p-8 flex items-center justify-center">

    <div class="chat-shell w-full max-w-5xl h-full bg-white/95 backdrop-blur-md border border-[#dbeae0] rounded-3xl shadow-2xl overflow-hidden flex flex-col">

        <!-- Header Ruang Chat Admin -->
        <header class="chat-header px-5 py-4 md:px-7 md:py-5 text-white flex items-center justify-between gap-4 shrink-0 shadow-sm">
            <div class="flex items-center gap-3.5 md:gap-4 min-w-0">
                <a href="{{ route('admin.konsultasi', ['tab' => $sessionStatus === 'selesai' ? 'selesai' : 'berjalan']) }}"
                   title="Kembali ke Daftar Konsultasi"
                   class="w-10 h-10 md:w-11 md:h-11 shrink-0 rounded-xl border border-white/30 bg-white/15 hover:bg-white/25 flex items-center justify-center text-white transition">
                    <i class="fa-solid fa-arrow-left text-base md:text-lg"></i>
                </a>

                <div class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-white/20 border border-white/35 flex items-center justify-center shrink-0 shadow-inner">
                    <i class="fa-solid fa-user text-white text-lg md:text-xl"></i>
                </div>

                <div class="min-w-0">
                    <h2 class="font-bold text-base md:text-xl leading-tight truncate">
                        {{ $pengguna->username }}
                    </h2>
                    <div class="text-xs text-white/90 flex flex-wrap items-center gap-2 mt-0.5">
                        <span class="truncate">{{ $pengguna->email }}</span>
                        <span class="text-white/40">•</span>
                        <span class="inline-flex items-center gap-1 bg-white/15 border border-white/25 px-2.5 py-0.5 rounded-full text-[11px] font-medium">
                            <i class="fa-solid fa-lock text-[10px]"></i> Terenkripsi AES-256
                        </span>
                    </div>
                </div>
            </div>

            @if($sessionStatus !== 'selesai' && $sessionStatus !== 'ditolak')
                <form action="{{ route('admin.konsultasi.status', $pengguna->id_pemilik_tanaman) }}" method="POST" class="shrink-0">
                    @csrf
                    <input type="hidden" name="status" value="selesai">
                    <button type="submit" class="px-4 py-2 bg-[#f48b84] hover:bg-red-500 text-white text-xs md:text-sm font-bold rounded-xl transition cursor-pointer shadow-sm flex items-center gap-1.5 border border-white/20">
                        <i class="fa-solid fa-circle-check"></i>
                        <span class="hidden sm:inline">Selesai Konsultasi</span>
                        <span class="sm:hidden">Selesai</span>
                    </button>
                </form>
            @else
                <span class="px-4 py-1.5 bg-white/20 text-white text-xs font-bold rounded-full border border-white/30 shrink-0">
                    Sesi Ditutup
                </span>
            @endif
        </header>

        <!-- Area Chat Container -->
        <div id="chatContainer" class="flex-1 overflow-y-auto bg-[#f4faf6] px-4 py-5 md:px-7 md:py-6 space-y-5">
            @forelse($messages as $msg)
                @php
                    $jam = !empty($msg->waktu_konsultasi)
                        ? \Carbon\Carbon::parse($msg->waktu_konsultasi)->format('H:i')
                        : '';
                @endphp

                @if(!empty($msg->pertanyaan_konsultasi))
                    <!-- Bubble Pertanyaan Pengguna (Kiri) -->
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-[#e8f0eb] border border-[#d0dfd5] flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                            <i class="fa-solid fa-user text-[#2d6a4f] text-sm md:text-base"></i>
                        </div>
                        <div class="max-w-[82%] md:max-w-[65%]">
                            <div class="bg-white text-[#283a30] border border-[#dceadf] px-4 py-3 md:px-5 md:py-3.5 rounded-2xl rounded-tl-sm text-sm md:text-[15px] leading-relaxed shadow-sm break-words">
                                {{ $msg->pertanyaan_konsultasi }}
                            </div>
                            <span class="block text-[11px] text-[#7c9084] mt-1 ml-1">
                                {{ $pengguna->username }}{{ $jam ? ' • ' . $jam : '' }}
                            </span>
                        </div>
                    </div>
                @endif

                @if(!empty($msg->jawaban_konsultasi))
                    <!-- Bubble Balasan Admin (Kanan) -->
                    <div class="flex items-start justify-end gap-3">
                        <div class="max-w-[82%] md:max-w-[65%] flex flex-col items-end">
                            <div class="bg-gradient-to-br from-[#2d6a4f] to-[#40916c] text-white px-4 py-3 md:px-5 md:py-3.5 rounded-2xl rounded-tr-sm text-sm md:text-[15px] leading-relaxed shadow-sm break-words">
                                {{ $msg->jawaban_konsultasi }}
                            </div>
                            <span class="text-[11px] text-[#7c9084] mt-1 mr-1">
                                Admin{{ $jam ? ' • ' . $jam : '' }}
                            </span>
                        </div>
                        <div class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-[#e2f4e9] border border-[#bde2cb] flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                            <i class="fa-solid fa-seedling text-[#2d6a4f] text-base md:text-lg"></i>
                        </div>
                    </div>
                @endif
            @empty
                <div class="text-center py-14 text-[#7c9084]">
                    <i class="fa-regular fa-comments text-4xl text-[#c5d8cb] mb-2"></i>
                    <p class="text-sm font-medium">Belum ada pesan dalam sesi konsultasi ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Form Input Balasan Admin + Emoji Picker -->
        <footer class="relative bg-white border-t border-[#e2eee6] px-4 py-3.5 md:px-6 md:py-4 shrink-0">
            <div id="emojiPicker" class="emoji-pop hidden absolute bottom-20 left-4 md:left-6 bg-white border border-[#cde6d5] rounded-2xl shadow-xl p-3 z-50 w-72">
                <div class="text-xs font-semibold text-[#2d6a4f] mb-2 px-1">Pilih Emoji</div>
                <div class="grid grid-cols-6 gap-1.5 text-xl text-center">
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">🌱</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">🌿</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">🍅</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">💧</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">☀️</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">🐛</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">😊</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">🙏</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">👍</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">✅</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">🪴</button>
                    <button type="button" class="emoji-btn hover:bg-[#eaf6ee] rounded-lg p-1 transition">✨</button>
                </div>
            </div>

            <form id="adminChatForm" action="javascript:void(0);" class="flex items-center gap-2.5 md:gap-3.5">
                <button type="button" id="emojiToggleBtn" title="Sisipkan Emoji"
                        class="w-10 h-10 md:w-11 md:h-11 rounded-full text-[#2d6a4f] hover:bg-[#eaf6ee] text-xl md:text-2xl flex items-center justify-center transition shrink-0 cursor-pointer">
                    <i class="fa-regular fa-face-smile"></i>
                </button>

                <div class="flex-1 bg-[#f4faf6] border border-[#cde6d5] rounded-full flex items-center px-5 py-2.5 md:py-3 focus-within:border-[#2d6a4f] focus-within:ring-2 focus-within:ring-[#2d6a4f]/15 transition-all">
                    <input type="text"
                           id="replyInput"
                           placeholder="Tulis saran atau balasan untuk {{ $pengguna->username }}..."
                           class="w-full text-sm md:text-[15px] text-gray-800 bg-transparent focus:outline-none placeholder:text-[#8aa194] font-medium"
                           autocomplete="off"
                           required>
                </div>

                <button type="submit" title="Kirim Balasan"
                        class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-[#2d6a4f] hover:bg-[#1b4332] hover:scale-105 active:scale-95 text-white text-base md:text-lg flex items-center justify-center transition cursor-pointer shrink-0 shadow-sm">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </footer>

    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const chatForm = document.getElementById('adminChatForm');
        const replyInput = document.getElementById('replyInput');
        const chatContainer = document.getElementById('chatContainer');
        const emojiToggleBtn = document.getElementById('emojiToggleBtn');
        const emojiPicker = document.getElementById('emojiPicker');
        const userId = "{{ $pengguna->id_pemilik_tanaman }}";
        const userName = @json($pengguna->username);
        let lastRenderHash = "";

        chatContainer.scrollTop = chatContainer.scrollHeight;

        emojiToggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            emojiPicker.classList.toggle('hidden');
        });

        document.querySelectorAll('.emoji-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                replyInput.value += this.textContent;
                replyInput.focus();
            });
        });

        document.addEventListener('click', function (e) {
            if (!emojiPicker.contains(e.target) && !emojiToggleBtn.contains(e.target)) {
                emojiPicker.classList.add('hidden');
            }
        });

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatJam(waktu) {
            if (!waktu) return '';
            const match = String(waktu).match(/(\d{2}:\d{2})/);
            return match ? match[1] : '';
        }

        function renderAllMessages(messages) {
            const currentHash = JSON.stringify(messages);
            if (currentHash === lastRenderHash) return;
            lastRenderHash = currentHash;

            let html = '';
            messages.forEach(msg => {
                const jam = formatJam(msg.waktu_konsultasi);

                if (msg.pertanyaan_konsultasi) {
                    html += `
                        <div class="flex items-start gap-3 msg-in-left">
                            <div class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-[#e8f0eb] border border-[#d0dfd5] flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                                <i class="fa-solid fa-user text-[#2d6a4f] text-sm md:text-base"></i>
                            </div>
                            <div class="max-w-[82%] md:max-w-[65%]">
                                <div class="bg-white text-[#283a30] border border-[#dceadf] px-4 py-3 md:px-5 md:py-3.5 rounded-2xl rounded-tl-sm text-sm md:text-[15px] leading-relaxed shadow-sm break-words">
                                    ${escapeHtml(msg.pertanyaan_konsultasi)}
                                </div>
                                <span class="block text-[11px] text-[#7c9084] mt-1 ml-1">${escapeHtml(userName)}${jam ? ' • ' + jam : ''}</span>
                            </div>
                        </div>
                    `;
                }
                if (msg.jawaban_konsultasi) {
                    html += `
                        <div class="flex items-start justify-end gap-3 msg-in-right">
                            <div class="max-w-[82%] md:max-w-[65%] flex flex-col items-end">
                                <div class="bg-gradient-to-br from-[#2d6a4f] to-[#40916c] text-white px-4 py-3 md:px-5 md:py-3.5 rounded-2xl rounded-tr-sm text-sm md:text-[15px] leading-relaxed shadow-sm break-words">
                                    ${escapeHtml(msg.jawaban_konsultasi)}
                                </div>
                                <span class="text-[11px] text-[#7c9084] mt-1 mr-1">Admin${jam ? ' • ' + jam : ''}</span>
                            </div>
                            <div class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-[#e2f4e9] border border-[#bde2cb] flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                                <i class="fa-solid fa-seedling text-[#2d6a4f] text-base md:text-lg"></i>
                            </div>
                        </div>
                    `;
                }
            });

            if (html !== '') {
                chatContainer.innerHTML = html;
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        }

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const messageText = replyInput.value.trim();
            if (!messageText) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            emojiPicker.classList.add('hidden');

            fetch(`/admin/konsultasi/${userId}/reply`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({ message: messageText })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    replyInput.value = '';
                    fetchLatestMessages();
                } else {
                    alert('Gagal mengirim balasan.');
                }
            })
            .catch(err => console.error('Error:', err));
        });

        function fetchLatestMessages() {
            fetch(`/admin/konsultasi/${userId}/messages`, {
                headers: { "Accept": "application/json" }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' && data.messages) {
                    renderAllMessages(data.messages);
                }
            })
            .catch(err => console.error('Polling error:', err));
        }

        setInterval(fetchLatestMessages, 3000);
    });
    </script>

</body>
</html>
