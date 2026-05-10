<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SochAI — AI Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Sora', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        ink: {
                            50: '#F4F3F0',
                            100: '#E4E2DB',
                            200: '#C9C6BC',
                            300: '#AAA79B',
                            400: '#88857A',
                            500: '#66635A',
                            600: '#4A4840',
                            700: '#32302A',
                            800: '#201F1A',
                            900: '#110F0C',
                        },
                        sage: {
                            50: '#EEF5EE',
                            100: '#C8DEC8',
                            200: '#9EC4A0',
                            300: '#72A875',
                            400: '#4A8C4E',
                            500: '#2D7033',
                            600: '#1B571F',
                            700: '#0D3F11',
                            800: '#052808',
                            900: '#021504',
                        },
                        amber: {
                            50: '#FFF8EC',
                            100: '#FDECC8',
                            200: '#FBDA8F',
                            300: '#F5C04A',
                            400: '#ECA01A',
                            500: '#D07F06',
                            600: '#A86003',
                            700: '#7D4402',
                            800: '#522C01',
                            900: '#2A1500',
                        }
                    },
                    animation: {
                        'bounce-sm': 'bounceSm 1s infinite',
                        'fade-up': 'fadeUp 0.35s ease-out forwards',
                        'slide-in': 'slideIn 0.3s ease-out forwards',
                    },
                    keyframes: {
                        bounceSm: {
                            '0%, 100%': { transform: 'translateY(0px)', opacity: '0.5' },
                            '50%': { transform: 'translateY(-4px)', opacity: '1' },
                        },
                        fadeUp: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideIn: {
                            '0%': { opacity: '0', transform: 'translateX(-8px)' },
                            '100%': { opacity: '1', transform: 'translateX(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Sora', sans-serif;
            background-color: #F4F3F0;
            margin: 0;
        }

        /* Sidebar scrollbar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 3px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #C9C6BC;
            border-radius: 99px;
        }

        /* Chat scrollbar */
        .chat-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .chat-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .chat-scroll::-webkit-scrollbar-thumb {
            background: #E4E2DB;
            border-radius: 99px;
        }

        /* Typing dots staggered */
        .dot-1 {
            animation: bounceSm 1s 0s infinite;
        }

        .dot-2 {
            animation: bounceSm 1s 0.2s infinite;
        }

        .dot-3 {
            animation: bounceSm 1s 0.4s infinite;
        }

        @keyframes bounceSm {

            0%,
            100% {
                transform: translateY(0);
                opacity: 0.4;
            }

            50% {
                transform: translateY(-5px);
                opacity: 1;
            }
        }

        /* Message bubbles */
        .msg-user {
            animation: fadeUp 0.3s ease-out forwards;
        }

        .msg-bot {
            animation: fadeUp 0.3s ease-out forwards;
        }

        /* Code blocks inside messages */
        .prose-msg pre {
            background: #201F1A;
            color: #C9C6BC;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            padding: 12px 14px;
            border-radius: 8px;
            overflow-x: auto;
            margin: 8px 0;
            white-space: pre-wrap;
        }

        .prose-msg code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            background: #E4E2DB;
            color: #2D7033;
            padding: 1px 5px;
            border-radius: 4px;
        }

        .prose-msg pre code {
            background: none;
            color: inherit;
            padding: 0;
        }

        textarea {
            resize: none;
        }

        textarea:focus {
            outline: none;
        }

        .subject-pill {
            transition: background 0.15s, color 0.15s;
            cursor: pointer;
        }

        .subject-pill:hover {
            background: #C8DEC8;
            color: #0D3F11;
        }

        .subject-pill.active {
            background: #2D7033;
            color: white;
        }

        .btn-icon {
            transition: background 0.15s, transform 0.1s;
        }

        .btn-icon:hover {
            background: #E4E2DB;
        }

        .btn-icon:active {
            transform: scale(0.93);
        }

        .send-btn {
            transition: background 0.15s, transform 0.1s;
        }

        .send-btn:hover {
            background: #1B571F;
        }

        .send-btn:active {
            transform: scale(0.94);
        }

        .sidebar-item {
            transition: background 0.15s;
        }

        .sidebar-item:hover {
            background: #E4E2DB;
        }

        .sidebar-item.active {
            background: #C8DEC8;
            color: #0D3F11;
        }
    </style>
</head>

<body class="h-screen overflow-hidden text-ink-900">

    <!-- ════════════════════════════════════════════════
     APP SHELL
════════════════════════════════════════════════ -->
    <div class="flex h-screen">

        <!-- ── SIDEBAR ── -->
        <aside class="w-64 flex-shrink-0 bg-ink-800 text-ink-100 flex flex-col h-full">

            <!-- Logo -->
            <div class="px-5 pt-6 pb-4 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-sage-500 flex items-center justify-center flex-shrink-0">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <path d="M9 2L11.5 7H16L12.5 10.5L14 15L9 12L4 15L5.5 10.5L2 7H6.5L9 2Z" fill="white"
                            opacity="0.9" />
                    </svg>
                </div>
                <span class="font-semibold text-base tracking-tight text-white">SochAI</span>
            </div>

            <!-- New Chat -->
            <div class="px-4 mb-4">
                <button onclick="newChat()"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-lg border border-ink-600 text-sm text-ink-200 hover:bg-ink-700 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
                        <path d="M7.5 2v11M2 7.5h11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                    New conversation
                </button>
            </div>

            <!-- Chat History -->
            <div class="flex-1 overflow-y-auto sidebar-scroll px-3" id="chatHistory">
                <p class="text-xs text-ink-500 uppercase tracking-widest mb-2 px-1 font-medium mt-1">Recent</p>
                <div id="historyList">
                    <!-- loaded dynamically -->
                    <div class="flex items-center justify-center py-6">
                        <div class="w-4 h-4 rounded-full border-2 border-ink-600 border-t-transparent animate-spin">
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Profile -->
            <div class="p-4 border-t border-ink-700 flex items-center gap-3 relative" id="userProfileArea">
                <div
                    class="w-8 h-8 rounded-full bg-amber-400 flex items-center justify-center text-xs font-semibold text-amber-900 flex-shrink-0">
                    {{ session('user_name') ? strtoupper(substr(session('user_name'), 0, 2)) : 'G' }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-ink-100 truncate">
                        {{ session('user_name', 'Guest User') }}
                    </p>
                    <p class="text-xs text-ink-400 truncate">
                        {{ session('user_name') ? 'AI Assistant User' : 'Not signed in' }}
                    </p>
                </div>

                <!-- Three-dot button -->
                <button class="btn-icon w-7 h-7 rounded-md flex items-center justify-center text-ink-400"
                    onclick="toggleUserMenu()" id="userMenuBtn">
                    <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
                        <circle cx="7.5" cy="7.5" r="1.2" fill="currentColor" />
                        <circle cx="7.5" cy="3" r="1.2" fill="currentColor" />
                        <circle cx="7.5" cy="12" r="1.2" fill="currentColor" />
                    </svg>
                </button>

                <!-- Dropdown menu -->
                <div id="userMenu"
                    class="hidden absolute bottom-14 right-3 w-44 bg-white rounded-xl shadow-lg border border-ink-100 py-1.5 z-50"
                    style="animation: fadeUp 0.2s ease-out forwards;">

                    @if(session('user_name'))
                        <!-- Logged-in user options -->
                        <div class="px-3 py-2 border-b border-ink-100 mb-1">
                            <p class="text-xs font-semibold text-ink-800 truncate">{{ session('user_name') }}</p>
                            <p class="text-xs text-ink-400 truncate">{{ session('user_email', '') }}</p>
                        </div>
                        <button onclick="window.location.href='/profile'"
                            class="w-full flex items-center gap-2.5 px-3 py-2 text-sm text-ink-700 hover:bg-ink-50 transition-colors text-left">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <circle cx="7" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.3" />
                                <path d="M1.5 12.5C1.5 10.3 4 8.5 7 8.5C10 8.5 12.5 10.3 12.5 12.5" stroke="currentColor"
                                    stroke-width="1.3" stroke-linecap="round" />
                            </svg>
                            My Profile
                        </button>
                        <button onclick="handleLogout()"
                            class="w-full flex items-center gap-2.5 px-3 py-2 text-sm text-red-500 hover:bg-red-50 transition-colors text-left">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <path d="M5 2H2.5C2 2 1.5 2.5 1.5 3V11C1.5 11.5 2 12 2.5 12H5" stroke="currentColor"
                                    stroke-width="1.3" stroke-linecap="round" />
                                <path d="M9.5 9.5L12.5 7L9.5 4.5M12.5 7H5" stroke="currentColor" stroke-width="1.3"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Sign Out
                        </button>
                    @else
                        <!-- Guest options -->
                        <button onclick="window.location.href='/login'"
                            class="w-full flex items-center gap-2.5 px-3 py-2 text-sm text-ink-700 hover:bg-ink-50 transition-colors text-left">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <path d="M9 2H11.5C12 2 12.5 2.5 12.5 3V11C12.5 11.5 12 12 11.5 12H9" stroke="currentColor"
                                    stroke-width="1.3" stroke-linecap="round" />
                                <path d="M4.5 9.5L1.5 7L4.5 4.5M1.5 7H9" stroke="currentColor" stroke-width="1.3"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Sign In
                        </button>
                        <button onclick="window.location.href='/register'"
                            class="w-full flex items-center gap-2.5 px-3 py-2 text-sm text-sage-600 hover:bg-sage-50 transition-colors text-left font-medium">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <circle cx="7" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.3" />
                                <path d="M1.5 12.5C1.5 10.3 4 8.5 7 8.5C10 8.5 12.5 10.3 12.5 12.5" stroke="currentColor"
                                    stroke-width="1.3" stroke-linecap="round" />
                                <path d="M10.5 1.5v4M8.5 3.5h4" stroke="currentColor" stroke-width="1.3"
                                    stroke-linecap="round" />
                            </svg>
                            Create Account
                        </button>
                    @endif
                </div>
            </div>
        </aside>

        <!-- ── MAIN AREA ── -->
        <div class="flex-1 flex flex-col bg-ink-50 min-w-0">

            <!-- Top Bar -->
            <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-ink-100">
                <div class="flex items-center gap-3">
                    <div>
                        <h1 class="text-sm font-semibold text-ink-800" id="chatTitle">New Chat</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <!-- Quiz mode -->
                    <button
                        class="flex items-center gap-1.5 text-xs font-medium text-sage-700 bg-sage-50 hover:bg-sage-100 px-3 py-1.5 rounded-full transition-colors border border-sage-200">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                            <path d="M6.5 1a5.5 5.5 0 100 11A5.5 5.5 0 006.5 1zM6.5 9.5v-3M6.5 4.5v-.5"
                                stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                        </svg>
                        Quiz me
                    </button>
                    <!-- Summarise -->
                    <button
                        class="flex items-center gap-1.5 text-xs font-medium text-ink-600 bg-ink-50 hover:bg-ink-100 px-3 py-1.5 rounded-full transition-colors border border-ink-200">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                            <path d="M2 3h9M2 6.5h6M2 10h7.5" stroke="currentColor" stroke-width="1.3"
                                stroke-linecap="round" />
                        </svg>
                        Summarise
                    </button>
                    <!-- Share -->
                    <button
                        class="btn-icon w-8 h-8 rounded-lg flex items-center justify-center text-ink-400 border border-ink-200">
                        <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <circle cx="11.5" cy="3" r="1.5" stroke="currentColor" stroke-width="1.2" />
                            <circle cx="3.5" cy="7.5" r="1.5" stroke="currentColor" stroke-width="1.2" />
                            <circle cx="11.5" cy="12" r="1.5" stroke="currentColor" stroke-width="1.2" />
                            <path d="M5 6.5l5-3M5 8.5l5 3" stroke="currentColor" stroke-width="1.2" />
                        </svg>
                    </button>
                </div>
            </header>


            <!-- ── MESSAGES ── -->
            <div class="flex-1 overflow-y-auto chat-scroll px-6 py-6 space-y-6" id="messages">

                <!-- Greeting / empty state (shown when chat is empty) -->
                <div id="emptyState" class="hidden flex-col items-center justify-center h-full py-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-sage-500 flex items-center justify-center mb-4">
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                            <path d="M14 3L17.5 10.5H25L19 15.5L21 23L14 18.5L7 23L9 15.5L3 10.5H10.5L14 3Z"
                                fill="white" opacity="0.92" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-ink-800 mb-1">What are we studying today?</h2>
                    <p class="text-sm text-ink-400 max-w-xs">Ask me anything — concepts, problems, summaries, or
                        practice questions.</p>
                    <div class="flex flex-wrap gap-2 justify-center mt-5">
                        <button onclick="prefill('Explain the quadratic formula with examples')"
                            class="text-xs px-3 py-2 bg-white border border-ink-200 rounded-full text-ink-600 hover:bg-ink-50 transition-colors">Explain
                            the quadratic formula</button>
                        <button onclick="prefill('Give me 3 practice problems on factoring')"
                            class="text-xs px-3 py-2 bg-white border border-ink-200 rounded-full text-ink-600 hover:bg-ink-50 transition-colors">Practice
                            factoring problems</button>
                        <button onclick="prefill('When do I use the discriminant?')"
                            class="text-xs px-3 py-2 bg-white border border-ink-200 rounded-full text-ink-600 hover:bg-ink-50 transition-colors">When
                            to use the discriminant?</button>
                    </div>
                </div>

                <!-- SAMPLE: Bot intro message -->
                <div class="msg-bot flex gap-3">
                    <div class="w-8 h-8 rounded-lg bg-sage-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 1L10 5.5H15L11.5 8.5L13 13L8 10L3 13L4.5 8.5L1 5.5H6L8 1Z" fill="white" />
                        </svg>
                    </div>
                    <div class="flex-1 max-w-xl">
                        <p class="text-xs text-ink-400 mb-1.5 font-medium">SochAI</p>

                        <div class="bg-white border border-ink-100 rounded-2xl rounded-tl-sm px-4 py-3 prose-msg">
                            <p class="text-sm text-ink-800 leading-relaxed">
                                Hey {{ session('user_name', 'Guest User') }} 👋 I'm SochAI — your smart AI assistant.
                            </p>

                            <p class="text-sm text-ink-700 leading-relaxed mt-2">
                                I can help you with:
                            </p>

                            <ul class="mt-2 space-y-1 text-sm text-ink-700 list-disc list-inside">
                                <li><strong class="font-semibold text-ink-800">General questions</strong> — anything
                                    you’re curious about</li>
                                <li><strong class="font-semibold text-ink-800">Coding help</strong> — debugging,
                                    explanations & projects</li>
                                <li><strong class="font-semibold text-ink-800">Writing assistance</strong> — emails,
                                    captions, ideas & more</li>
                                <li><strong class="font-semibold text-ink-800">Creative tasks</strong> — stories, plans,
                                    content & brainstorming</li>
                                <li><strong class="font-semibold text-ink-800">Everyday help</strong> — recommendations,
                                    guidance & answers</li>
                            </ul>

                            <p class="text-sm text-ink-700 mt-3">
                                What would you like to talk about today?
                            </p>
                        </div>

                        <div class="flex gap-2 mt-2 flex-wrap">
                            <button onclick="prefill('Help me build a Laravel chatbot')"
                                class="text-xs px-2.5 py-1.5 bg-white border border-ink-200 rounded-full text-ink-500 hover:bg-ink-50 transition-colors">
                                Build a chatbot
                            </button>

                            <button onclick="prefill('Suggest some startup ideas')"
                                class="text-xs px-2.5 py-1.5 bg-white border border-ink-200 rounded-full text-ink-500 hover:bg-ink-50 transition-colors">
                                Startup ideas
                            </button>

                            <button onclick="prefill('Write a professional email')"
                                class="text-xs px-2.5 py-1.5 bg-white border border-ink-200 rounded-full text-ink-500 hover:bg-ink-50 transition-colors">
                                Write an email
                            </button>

                            <button onclick="prefill('Explain AI in simple words')"
                                class="text-xs px-2.5 py-1.5 bg-white border border-ink-200 rounded-full text-ink-500 hover:bg-ink-50 transition-colors">
                                Explain AI
                            </button>
                        </div>

                        <p class="text-xs text-ink-300 mt-1.5">2:14 PM</p>
                    </div>
                </div>

                <!-- Typing indicator (hidden by default) -->
                <div class="flex gap-3" id="typingIndicator" style="display:none!important">
                    <div class="w-8 h-8 rounded-lg bg-sage-500 flex items-center justify-center flex-shrink-0">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 1L10 5.5H15L11.5 8.5L13 13L8 10L3 13L4.5 8.5L1 5.5H6L8 1Z" fill="white" />
                        </svg>
                    </div>
                    <div
                        class="bg-white border border-ink-100 rounded-2xl rounded-tl-sm px-4 py-3 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-ink-300 dot-1 inline-block"></span>
                        <span class="w-2 h-2 rounded-full bg-ink-300 dot-2 inline-block"></span>
                        <span class="w-2 h-2 rounded-full bg-ink-300 dot-3 inline-block"></span>
                    </div>
                </div>

            </div><!-- /messages -->

            <!-- ── INPUT BAR ── -->
            <div class="bg-white border-t border-ink-100 px-4 py-3">

                <!-- Upload preview strip (hidden until file attached) -->
                <div id="attachmentPreview" class="hidden mb-2 px-1 flex gap-2 flex-wrap"></div>

                <div
                    class="flex items-end gap-2 bg-ink-50 border border-ink-200 rounded-2xl px-3 py-2 focus-within:border-sage-400 focus-within:ring-2 focus-within:ring-sage-100 transition-all">

                    <!-- Attach button -->
                    <button
                        class="btn-icon w-8 h-8 rounded-lg flex items-center justify-center text-ink-400 flex-shrink-0 mb-0.5"
                        onclick="document.getElementById('fileInput').click()" title="Attach file">
                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                            <path
                                d="M14 7.5L8 13.5C6.3 15.2 3.8 15.2 2.1 13.5C0.4 11.8 0.4 9.3 2.1 7.6L8.1 1.6C9.2 0.5 11 0.5 12.1 1.6C13.2 2.7 13.2 4.5 12.1 5.6L6.1 11.6C5.5 12.2 4.6 12.2 4 11.6C3.4 11 3.4 10.1 4 9.5L9.5 4"
                                stroke="currentColor" stroke-width="1.4" stroke-linecap="round" />
                        </svg>
                    </button>
                    <input type="file" id="fileInput" class="hidden" multiple accept=".pdf,.png,.jpg,.jpeg,.doc,.docx"
                        onchange="handleFileAttach(this)" />

                    <!-- Text area -->
                    <textarea id="messageInput" rows="1" placeholder="Ask anything"
                        class="flex-1 bg-transparent text-sm text-ink-800 placeholder-ink-300 py-1.5 max-h-32 overflow-y-auto leading-relaxed"
                        onkeydown="handleKeyDown(event)" oninput="autoResize(this)"></textarea>

                    <!-- Voice button -->
                    <button
                        class="btn-icon w-8 h-8 rounded-lg flex items-center justify-center text-ink-400 flex-shrink-0 mb-0.5"
                        title="Voice input">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <rect x="5" y="1" width="6" height="9" rx="3" stroke="currentColor" stroke-width="1.4" />
                            <path d="M2.5 8.5C2.5 11.5 5 13.5 8 13.5C11 13.5 13.5 11.5 13.5 8.5" stroke="currentColor"
                                stroke-width="1.4" stroke-linecap="round" />
                            <path d="M8 13.5V15.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" />
                        </svg>
                    </button>

                    <!-- Send button -->
                    <button id="sendBtn" onclick="sendMessage()"
                        class="send-btn w-8 h-8 rounded-xl bg-sage-600 flex items-center justify-center flex-shrink-0 mb-0.5"
                        title="Send message">
                        <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path d="M7.5 12V3M7.5 3L3 7.5M7.5 3L12 7.5" stroke="white" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                </div>

                <p class="text-center text-xs text-ink-300 mt-2">SochAI can make mistakes — always verify with your
                    textbook.</p>
            </div><!-- /input bar -->

        </div><!-- /main area -->

    </div><!-- /app shell -->


    <!-- ════════════════════════════════════════════════
     JAVASCRIPT
════════════════════════════════════════════════ -->
    <script>
        /* ─────────────────────────────
           CONFIG — update these for Laravel
        ───────────────────────────────*/
        const API_BASE = '/api';           // Laravel API base path
        const CHAT_ENDPOINT = `${API_BASE}/chat`;      // POST  /api/chat
        const HISTORY_ENDPOINT = `${API_BASE}/chats`;  // GET   /api/chats
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';

        /* ─────────────────────────────
           STATE
        ───────────────────────────────*/
        let conversationId = null;
        let isStreaming = false;
        let attachments = [];

        /* ─────────────────────────────
           AUTO-RESIZE TEXTAREA
        ───────────────────────────────*/
        function autoResize(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 128) + 'px';
        }

        /* ─────────────────────────────
           KEYBOARD SHORTCUT
        ───────────────────────────────*/
        function handleKeyDown(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        }

        /* ─────────────────────────────
           PREFILL INPUT
        ───────────────────────────────*/
        function prefill(text) {
            const inp = document.getElementById('messageInput');
            inp.value = text;
            autoResize(inp);
            inp.focus();
        }

        /* ─────────────────────────────
           FILE ATTACH
        ───────────────────────────────*/
        function handleFileAttach(input) {
            const preview = document.getElementById('attachmentPreview');
            preview.classList.remove('hidden');
            Array.from(input.files).forEach(file => {
                attachments.push(file);
                const pill = document.createElement('div');
                pill.className = 'flex items-center gap-1.5 text-xs bg-white border border-ink-200 rounded-full px-2.5 py-1 text-ink-600';
                pill.innerHTML = `
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
        <rect x="1" y="1" width="10" height="10" rx="2" stroke="currentColor" stroke-width="1.2"/>
        <path d="M4 5h4M4 7.5h2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
      </svg>
      <span class="max-w-[120px] truncate">${file.name}</span>
      <button onclick="removeAttachment(this)" class="text-ink-300 hover:text-ink-600 ml-0.5">×</button>
    `;
                preview.appendChild(pill);
            });
        }

        function removeAttachment(btn) {
            const pill = btn.closest('div');
            const name = pill.querySelector('span').textContent;
            attachments = attachments.filter(f => f.name !== name);
            pill.remove();
            if (attachments.length === 0) {
                document.getElementById('attachmentPreview').classList.add('hidden');
            }
        }

        /* ─────────────────────────────
           RENDER MESSAGE
        ───────────────────────────────*/
        function renderMessage(role, content, time) {
            const container = document.getElementById('messages');
            const indicator = document.getElementById('typingIndicator');
            const now = time || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            if (role === 'user') {
                const div = document.createElement('div');
                div.className = 'msg-user flex gap-3 justify-end';
                div.innerHTML = `
      <div class="max-w-md">
        <div class="bg-sage-600 rounded-2xl rounded-tr-sm px-4 py-3">
          <p class="text-sm text-white leading-relaxed">${escapeHtml(content)}</p>
        </div>
        <p class="text-xs text-ink-300 mt-1.5 text-right">${now}</p>
      </div>
      <div class="w-8 h-8 rounded-full bg-amber-400 flex items-center justify-center text-xs font-semibold text-amber-900 flex-shrink-0 mt-0.5">AK</div>
    `;
                container.insertBefore(div, indicator);
            } else {
                const div = document.createElement('div');
                div.className = 'msg-bot flex gap-3';
                div.innerHTML = `
      <div class="w-8 h-8 rounded-lg bg-sage-500 flex items-center justify-center flex-shrink-0 mt-0.5">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
          <path d="M8 1L10 5.5H15L11.5 8.5L13 13L8 10L3 13L4.5 8.5L1 5.5H6L8 1Z" fill="white"/>
        </svg>
      </div>
      <div class="flex-1 max-w-xl">
        <p class="text-xs text-ink-400 mb-1.5 font-medium">SochAI</p>
        <div class="bg-white border border-ink-100 rounded-2xl rounded-tl-sm px-4 py-3 prose-msg" id="bot-content-${Date.now()}">
          <p class="text-sm text-ink-800 leading-relaxed">${content}</p>
        </div>
        <p class="text-xs text-ink-300 mt-1.5">${now}</p>
      </div>
    `;
                container.insertBefore(div, indicator);
            }

            scrollToBottom();
        }

        /* ─────────────────────────────
           SEND MESSAGE → Laravel API
        ───────────────────────────────*/
        async function sendMessage() {
            if (isStreaming) return;
            const input = document.getElementById('messageInput');
            const text = input.value.trim();
            if (!text && attachments.length === 0) return;

            input.value = '';
            input.style.height = 'auto';

            renderMessage('user', text);
            showTyping(true);
            isStreaming = true;

            try {
                /*
                 * Laravel endpoint expects:
                 *   POST /api/chat
                 *   Content-Type: application/json  (or multipart/form-data if files)
                 *   X-CSRF-TOKEN: <token>
                 *   Body: { message, conversation_id? }
                 *
                 * Response: { reply, conversation_id }
                 *
                 * If you prefer streaming, set stream:true and process SSE.
                 */
                const formData = new FormData();
                formData.append('message', text);
                if (conversationId) formData.append('conversation_id', conversationId);
                attachments.forEach((f, i) => formData.append(`files[${i}]`, f));

                const res = await fetch(CHAT_ENDPOINT, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                const data = await res.json();

                conversationId = data.conversation_id || conversationId;
                showTyping(false);
                renderMessage('bot', data.reply || 'Sorry, I could not get a response.');
                loadHistory();

            } catch (err) {
                showTyping(false);
                renderMessage('bot', `<span class="text-red-500">⚠ Could not reach the server. Make sure Laragon is running.</span>`);
                console.error('Chat API error:', err);
            } finally {
                isStreaming = false;
                attachments = [];
                document.getElementById('attachmentPreview').classList.add('hidden');
                document.getElementById('attachmentPreview').innerHTML = '';
            }
        }

        /* ─────────────────────────────
           TYPING INDICATOR
        ───────────────────────────────*/
        function showTyping(show) {
            const el = document.getElementById('typingIndicator');
            el.style.display = show ? 'flex' : 'none';
            if (show) scrollToBottom();
        }

        /* ─────────────────────────────
           SCROLL TO BOTTOM
        ───────────────────────────────*/
        function scrollToBottom() {
            const c = document.getElementById('messages');
            requestAnimationFrame(() => { c.scrollTop = c.scrollHeight; });
        }

        /* ─────────────────────────────
           NEW CHAT
        ───────────────────────────────*/
        function newChat() {
            conversationId = null;
            const msgs = document.getElementById('messages');
            // Remove all except typing indicator and empty state
            Array.from(msgs.children).forEach(el => {
                if (el.id !== 'typingIndicator' && el.id !== 'emptyState') el.remove();
            });
            document.getElementById('emptyState').classList.remove('hidden');
            document.getElementById('emptyState').style.display = 'flex';
            document.getElementById('chatTitle').textContent = 'New Conversation';
        }

        /* ─────────────────────────────
           LOAD EXISTING CHAT (stub)
        ───────────────────────────────*/
        async function loadChat(id) {
            // Highlight active in sidebar
            document.querySelectorAll('.sidebar-item').forEach(el => el.classList.remove('active'));
            event.currentTarget.classList.add('active');
            // TODO: fetch /api/chats/{id} and render messages
        }

        /* ─────────────────────────────
           ESCAPE HTML
        ───────────────────────────────*/
        function escapeHtml(str) {
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        /* ─────────────────────────────
           INIT
        ───────────────────────────────*/
        scrollToBottom();

        /* ── User menu toggle ── */
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        }

        // Close menu when clicking outside
        document.addEventListener('click', function (e) {
            const menu = document.getElementById('userMenu');
            const btn = document.getElementById('userMenuBtn');
            if (!menu.classList.contains('hidden') && !menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        /* ── Logout ── */
        async function handleLogout() {
            try {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                });
            } catch (e) { }
            window.location.href = '/login';
        }

        /* ─────────────────────────────
   LOAD SIDEBAR HISTORY
───────────────────────────────*/
        async function loadHistory() {
            try {
                const res = await fetch('/api/chats', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                const list = await res.json();
                const el = document.getElementById('historyList');

                if (!list.length) {
                    el.innerHTML = `<p class="text-xs text-ink-500 px-1 py-3 text-center">No conversations yet.</p>`;
                    return;
                }

                el.innerHTML = list.map(chat => `
            <div class="sidebar-item rounded-lg px-3 py-2.5 mb-1 cursor-pointer text-ink-300 group relative"
                 id="chat-item-${chat.id}" onclick="loadChat(${chat.id})">
                <p class="text-sm font-medium truncate text-ink-100 pr-5">${escapeHtml(chat.title)}</p>
                <p class="text-xs text-ink-500 mt-0.5">${chat.relative_time}</p>
                <button onclick="deleteChat(event, ${chat.id})"
                    class="absolute right-2 top-2.5 opacity-0 group-hover:opacity-100 transition-opacity
                           w-5 h-5 rounded flex items-center justify-center text-ink-500 hover:text-red-400 hover:bg-ink-700">
                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none">
                        <path d="M1.5 1.5l7 7M8.5 1.5l-7 7" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        `).join('');

            } catch (e) {
                console.error('Failed to load history', e);
            }
        }

        /* ─────────────────────────────
           LOAD EXISTING CHAT
        ───────────────────────────────*/
        async function loadChat(id) {
            // Highlight active
            document.querySelectorAll('.sidebar-item').forEach(el => el.classList.remove('active'));
            document.getElementById(`chat-item-${id}`)?.classList.add('active');

            try {
                const res = await fetch(`/api/chats/${id}`, {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                const chat = await res.json();

                conversationId = chat.id;
                document.getElementById('chatTitle').textContent = chat.title;

                // Clear messages
                const msgs = document.getElementById('messages');
                Array.from(msgs.children).forEach(el => {
                    if (el.id !== 'typingIndicator' && el.id !== 'emptyState') el.remove();
                });
                document.getElementById('emptyState').style.display = 'none';

                // Re-render all messages
                (chat.messages || []).forEach(m => renderMessage(m.role, m.content, m.time));

            } catch (e) {
                console.error('Failed to load chat', e);
            }
        }

        /* ─────────────────────────────
           DELETE CHAT
        ───────────────────────────────*/
        async function deleteChat(event, id) {
            event.stopPropagation();
            if (!confirm('Delete this conversation?')) return;

            await fetch(`/api/chats/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
            });

            document.getElementById(`chat-item-${id}`)?.remove();

            // If deleted chat was open, start fresh
            if (conversationId == id) newChat();
        }

        /* ─────────────────────────────
           REFRESH SIDEBAR AFTER SEND
        ───────────────────────────────*/
        // Add this inside sendMessage() after conversationId is set:
        // loadHistory();

        /* ─────────────────────────────
           INIT
        ───────────────────────────────*/
        loadHistory();   // ← add this alongside the existing scrollToBottom()
        scrollToBottom();
    </script>

</body>

</html>