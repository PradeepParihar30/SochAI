<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SochAI — Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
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
            min-height: 100vh;
        }

        /* ── Subtle dot-grid background ── */
        .dot-grid {
            background-image: radial-gradient(circle, #C9C6BC 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* ── Panel animations ── */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .panel {
            animation: fadeUp 0.45s ease-out forwards;
        }

        /* ── Tab underline ── */
        .tab-btn {
            position: relative;
            transition: color 0.2s;
        }

        .tab-btn::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: #2D7033;
            border-radius: 99px;
            transform: scaleX(0);
            transition: transform 0.25s ease;
        }

        .tab-btn.active {
            color: #2D7033;
            font-weight: 600;
        }

        .tab-btn.active::after {
            transform: scaleX(1);
        }

        /* ── Inputs ── */
        .field {
            width: 100%;
            padding: 10px 14px;
            background: #F4F3F0;
            border: 1.5px solid #E4E2DB;
            border-radius: 10px;
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            color: #201F1A;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .field::placeholder {
            color: #AAA79B;
        }

        .field:focus {
            border-color: #4A8C4E;
            box-shadow: 0 0 0 3px rgba(45, 112, 51, 0.1);
            background: #fff;
        }

        /* ── Primary button ── */
        .btn-primary {
            width: 100%;
            padding: 11px;
            background: #2D7033;
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.18s, transform 0.1s, box-shadow 0.18s;
            box-shadow: 0 2px 8px rgba(45, 112, 51, 0.25);
        }

        .btn-primary:hover {
            background: #1B571F;
            box-shadow: 0 4px 14px rgba(45, 112, 51, 0.3);
        }

        .btn-primary:active {
            transform: scale(0.97);
        }

        .btn-primary:disabled {
            background: #9EC4A0;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* ── Divider ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #AAA79B;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #E4E2DB;
        }

        /* ── Google / social button ── */
        .btn-social {
            width: 100%;
            padding: 10px;
            background: white;
            border: 1.5px solid #E4E2DB;
            border-radius: 12px;
            font-family: 'Sora', sans-serif;
            font-size: 13px;
            font-weight: 500;
            color: #4A4840;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background 0.15s, border-color 0.15s, box-shadow 0.15s;
        }

        .btn-social:hover {
            background: #F4F3F0;
            border-color: #C9C6BC;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        /* ── Password toggle ── */
        .input-wrap {
            position: relative;
        }

        .input-wrap .eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #AAA79B;
            padding: 2px;
            transition: color 0.15s;
        }

        .input-wrap .eye-btn:hover {
            color: #66635A;
        }

        /* ── Strength bar ── */
        .strength-bar {
            display: flex;
            gap: 4px;
            margin-top: 6px;
        }

        .strength-seg {
            flex: 1;
            height: 3px;
            border-radius: 99px;
            background: #E4E2DB;
            transition: background 0.3s;
        }

        .strength-seg.weak {
            background: #EF4444;
        }

        .strength-seg.fair {
            background: #F59E0B;
        }

        .strength-seg.good {
            background: #10B981;
        }

        .strength-seg.strong {
            background: #2D7033;
        }

        /* ── Left panel decorative ── */
        .deco-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.18;
        }

        /* Error shake */
        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            20%,
            60% {
                transform: translateX(-6px);
            }

            40%,
            80% {
                transform: translateX(6px);
            }
        }

        .shake {
            animation: shake 0.4s ease;
        }

        /* Success checkmark */
        @keyframes popIn {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }

            70% {
                transform: scale(1.15);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .pop-in {
            animation: popIn 0.4s ease forwards;
        }

        /* ── Pill label ── */
        .pill-label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #EEF5EE;
            color: #2D7033;
            border: 1px solid #C8DEC8;
            border-radius: 99px;
            padding: 3px 10px;
            font-size: 11px;
            font-weight: 500;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="min-h-screen dot-grid flex items-center justify-center p-4">

    <div class="w-full max-w-4xl flex rounded-3xl overflow-hidden shadow-2xl shadow-ink-900/10"
        style="min-height:560px;">

        <!-- ══════════════════════════════
             LEFT — Brand panel
        ══════════════════════════════ -->
        <div class="hidden md:flex w-5/12 bg-ink-800 flex-col justify-between p-10 relative overflow-hidden">

            <!-- blobs -->
            <div class="deco-blob w-64 h-64 bg-sage-400 -top-12 -left-12"></div>
            <div class="deco-blob w-48 h-48 bg-amber-400 bottom-16 -right-10"></div>

            <!-- Logo -->
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-9 h-9 rounded-xl bg-sage-500 flex items-center justify-center flex-shrink-0">
                        <svg width="20" height="20" viewBox="0 0 18 18" fill="none">
                            <path d="M9 2L11.5 7H16L12.5 10.5L14 15L9 12L4 15L5.5 10.5L2 7H6.5L9 2Z" fill="white"
                                opacity="0.92" />
                        </svg>
                    </div>
                    <span class="font-semibold text-xl tracking-tight text-white">SochAI</span>
                </div>

                <h2 class="text-white text-2xl font-semibold leading-snug mb-3">
                    Your smart<br>AI assistant
                </h2>
                <p class="text-ink-300 text-sm leading-relaxed max-w-xs">
                    Ask anything — concepts, code, writing, and more. Learn faster, think deeper, do more.
                </p>
            </div>

            <!-- Features list -->
            <div class="relative z-10 space-y-3">
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-sage-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                            <path d="M2 7l3.5 3.5L11 3" stroke="#9EC4A0" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-ink-100">General questions</p>
                        <p class="text-xs text-ink-400">Anything you're curious about</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-sage-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                            <path d="M2 7l3.5 3.5L11 3" stroke="#9EC4A0" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-ink-100">Coding help</p>
                        <p class="text-xs text-ink-400">Debug, explain & build projects</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-sage-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                            <path d="M2 7l3.5 3.5L11 3" stroke="#9EC4A0" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-ink-100">Writing & creative tasks</p>
                        <p class="text-xs text-ink-400">Emails, stories, ideas & more</p>
                    </div>
                </div>
            </div>

            <!-- Bottom note -->
            <div class="relative z-10">
                <span class="pill-label">
                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none">
                        <circle cx="5" cy="5" r="3.5" fill="#2D7033" />
                    </svg>
                    Free to get started
                </span>
            </div>
        </div>

        <!-- ══════════════════════════════
             RIGHT — Auth panel
        ══════════════════════════════ -->
        <div class="flex-1 bg-white flex flex-col justify-center px-8 py-10 panel">

            <!-- Mobile logo -->
            <div class="flex md:hidden items-center gap-2 mb-6">
                <div class="w-8 h-8 rounded-lg bg-sage-500 flex items-center justify-center">
                    <svg width="16" height="16" viewBox="0 0 18 18" fill="none">
                        <path d="M9 2L11.5 7H16L12.5 10.5L14 15L9 12L4 15L5.5 10.5L2 7H6.5L9 2Z" fill="white" />
                    </svg>
                </div>
                <span class="font-semibold text-base text-ink-800">SochAI</span>
            </div>

            <!-- Tab switcher -->
            <div class="flex gap-6 border-b border-ink-100 mb-7">
                <button class="tab-btn active pb-3 text-sm text-ink-500" id="tab-login"
                    onclick="switchTab('login')">Sign In</button>
                <button class="tab-btn pb-3 text-sm text-ink-400" id="tab-signup" onclick="switchTab('signup')">Create
                    Account</button>
            </div>

            <!-- ── LOGIN FORM ── -->
            <div id="form-login">
                <p class="text-xs text-ink-400 mb-5">Welcome back! Sign in to continue.</p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-ink-600 mb-1.5">Email address</label>
                        <input type="email" id="login-email" class="field" placeholder="you@example.com" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-ink-600 mb-1.5">Password</label>
                        <div class="input-wrap">
                            <input type="password" id="login-password" class="field" placeholder="Enter your password"
                                style="padding-right:40px" />
                            <button class="eye-btn" onclick="togglePwd('login-password', this)" type="button">
                                <svg id="eye-login" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M1 8C1 8 3.5 3 8 3C12.5 3 15 8 15 8C15 8 12.5 13 8 13C3.5 13 1 8 1 8Z"
                                        stroke="currentColor" stroke-width="1.3" />
                                    <circle cx="8" cy="8" r="2.2" stroke="currentColor" stroke-width="1.3" />
                                </svg>
                            </button>
                        </div>
                        <div class="flex justify-end mt-1.5">
                            <a href="#" class="text-xs text-sage-600 hover:text-sage-700 font-medium">Forgot
                                password?</a>
                        </div>
                    </div>
                </div>

                <div id="login-error"
                    class="hidden mt-3 text-xs text-red-500 bg-red-50 border border-red-100 rounded-lg px-3 py-2"></div>

                <button class="btn-primary mt-5" onclick="handleLogin()">Sign In</button>

                <div class="divider my-4">or</div>

                <button class="btn-social" onclick="handleGoogle()">
                    <svg width="17" height="17" viewBox="0 0 24 24">
                        <path fill="#4285F4"
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                        <path fill="#34A853"
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                        <path fill="#FBBC05"
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" />
                        <path fill="#EA4335"
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                    </svg>
                    Continue with Google
                </button>

                <!-- Guest login -->
                <button onclick="handleGuest(this)"
                    class="w-full mt-2.5 flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-dashed border-ink-200 text-xs font-medium text-ink-400 hover:border-ink-300 hover:text-ink-600 hover:bg-ink-50 transition-all">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <circle cx="7" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.3" />
                        <path d="M1.5 12.5C1.5 10.3 4 8.5 7 8.5C10 8.5 12.5 10.3 12.5 12.5" stroke="currentColor"
                            stroke-width="1.3" stroke-linecap="round" />
                    </svg>
                    Continue as Guest
                </button>

                <p class="text-center text-xs text-ink-400 mt-4">
                    Don't have an account?
                    <button onclick="switchTab('signup')"
                        class="text-sage-600 font-medium hover:text-sage-700 ml-1">Create one</button>
                </p>
            </div>

            <!-- ── SIGNUP FORM ── -->
            <div id="form-signup" class="hidden">
                <p class="text-xs text-ink-400 mb-5">Create your free account and start exploring.</p>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-ink-600 mb-1.5">First name</label>
                            <input type="text" id="signup-fname" class="field" placeholder="Aryan" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-600 mb-1.5">Last name</label>
                            <input type="text" id="signup-lname" class="field" placeholder="Kumar" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-ink-600 mb-1.5">Email address</label>
                        <input type="email" id="signup-email" class="field" placeholder="you@example.com" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-ink-600 mb-1.5">Password</label>
                        <div class="input-wrap">
                            <input type="password" id="signup-password" class="field"
                                placeholder="Create a strong password" style="padding-right:40px"
                                oninput="checkStrength(this.value)" />
                            <button class="eye-btn" onclick="togglePwd('signup-password', this)" type="button">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M1 8C1 8 3.5 3 8 3C12.5 3 15 8 15 8C15 8 12.5 13 8 13C3.5 13 1 8 1 8Z"
                                        stroke="currentColor" stroke-width="1.3" />
                                    <circle cx="8" cy="8" r="2.2" stroke="currentColor" stroke-width="1.3" />
                                </svg>
                            </button>
                        </div>
                        <div class="strength-bar" id="strengthBar">
                            <div class="strength-seg" id="seg1"></div>
                            <div class="strength-seg" id="seg2"></div>
                            <div class="strength-seg" id="seg3"></div>
                            <div class="strength-seg" id="seg4"></div>
                        </div>
                        <p class="text-xs text-ink-300 mt-1" id="strengthLabel"></p>
                    </div>
                </div>

                <div id="signup-error"
                    class="hidden mt-3 text-xs text-red-500 bg-red-50 border border-red-100 rounded-lg px-3 py-2"></div>

                <label class="flex items-start gap-2.5 mt-4 cursor-pointer group">
                    <input type="checkbox" id="signup-terms" class="mt-0.5 accent-sage-600 w-3.5 h-3.5 flex-shrink-0" />
                    <span class="text-xs text-ink-400 leading-relaxed">
                        I agree to the <a href="#" class="text-sage-600 hover:underline font-medium">Terms of
                            Service</a> and <a href="#" class="text-sage-600 hover:underline font-medium">Privacy
                            Policy</a>
                    </span>
                </label>

                <button class="btn-primary mt-5" onclick="handleSignup()">Create Account</button>

                <div class="divider my-4">or</div>

                <button class="btn-social" onclick="handleGoogle()">
                    <svg width="17" height="17" viewBox="0 0 24 24">
                        <path fill="#4285F4"
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                        <path fill="#34A853"
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                        <path fill="#FBBC05"
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" />
                        <path fill="#EA4335"
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                    </svg>
                    Sign up with Google
                </button>

                <!-- Guest login -->
                <button onclick="handleGuest(this)"
                    class="w-full mt-2.5 flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-dashed border-ink-200 text-xs font-medium text-ink-400 hover:border-ink-300 hover:text-ink-600 hover:bg-ink-50 transition-all">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <circle cx="7" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.3" />
                        <path d="M1.5 12.5C1.5 10.3 4 8.5 7 8.5C10 8.5 12.5 10.3 12.5 12.5" stroke="currentColor"
                            stroke-width="1.3" stroke-linecap="round" />
                    </svg>
                    Continue as Guest
                </button>

                <p class="text-center text-xs text-ink-400 mt-4">
                    Already have an account?
                    <button onclick="switchTab('login')" class="text-sage-600 font-medium hover:text-sage-700 ml-1">Sign
                        in</button>
                </p>
            </div>

        </div>
    </div>

    <!-- ════════════════════════════════
         JAVASCRIPT
    ════════════════════════════════ -->
    <script>
        const API_BASE = '/api';
        const LOGIN_URL = `${API_BASE}/login`;
        const SIGNUP_URL = `${API_BASE}/register`;
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';

        /* ── Tab switching ── */
        function switchTab(tab) {
            const isLogin = tab === 'login';
            document.getElementById('form-login').classList.toggle('hidden', !isLogin);
            document.getElementById('form-signup').classList.toggle('hidden', isLogin);
            document.getElementById('tab-login').classList.toggle('active', isLogin);
            document.getElementById('tab-signup').classList.toggle('active', !isLogin);
            clearErrors();
        }

        /* ── Password visibility ── */
        function togglePwd(id, btn) {
            const inp = document.getElementById(id);
            const show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            btn.innerHTML = show
                ? `<svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M2 2L14 14M6.5 6.6A2.2 2.2 0 0110.4 9.5M1 8S3.5 3 8 3c1 0 1.9.2 2.8.6M15 8C15 8 13.3 12 9 13" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                   </svg>`
                : `<svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M1 8C1 8 3.5 3 8 3C12.5 3 15 8 15 8C15 8 12.5 13 8 13C3.5 13 1 8 1 8Z" stroke="currentColor" stroke-width="1.3"/>
                    <circle cx="8" cy="8" r="2.2" stroke="currentColor" stroke-width="1.3"/>
                   </svg>`;
        }

        /* ── Password strength ── */
        function checkStrength(val) {
            const segs = [document.getElementById('seg1'), document.getElementById('seg2'), document.getElementById('seg3'), document.getElementById('seg4')];
            const label = document.getElementById('strengthLabel');
            segs.forEach(s => { s.className = 'strength-seg'; });

            if (!val) { label.textContent = ''; return; }

            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const levels = [
                { cls: 'weak', text: 'Weak', color: '#EF4444' },
                { cls: 'fair', text: 'Fair', color: '#F59E0B' },
                { cls: 'good', text: 'Good', color: '#10B981' },
                { cls: 'strong', text: 'Strong', color: '#2D7033' },
            ];
            const lvl = levels[score - 1] || levels[0];
            for (let i = 0; i < score; i++) segs[i].classList.add(lvl.cls);
            label.textContent = lvl.text;
            label.style.color = lvl.color;
        }

        /* ── Show error ── */
        function showError(id, msg) {
            const el = document.getElementById(id);
            el.textContent = msg;
            el.classList.remove('hidden');
            el.classList.add('shake');
            setTimeout(() => el.classList.remove('shake'), 500);
        }

        function clearErrors() {
            ['login-error', 'signup-error'].forEach(id => {
                document.getElementById(id).classList.add('hidden');
            });
        }

        /* ── Validate email ── */
        function validEmail(e) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e); }

        /* ── LOGIN ── */
        async function handleLogin() {
            clearErrors();
            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;

            if (!email || !validEmail(email)) return showError('login-error', 'Please enter a valid email address.');
            if (!password) return showError('login-error', 'Password is required.');

            const btn = event.currentTarget || document.querySelector('#form-login .btn-primary');
            btn.disabled = true;
            btn.textContent = 'Signing in…';

            try {
                const res = await fetch(LOGIN_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ email, password }),
                });

                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Invalid credentials.');
                // Success → redirect to chat
                window.location.href = data.redirect || '/chat';
            } catch (err) {
                showError('login-error', err.message);
                btn.disabled = false;
                btn.textContent = 'Sign In';
            }
        }

        /* ── SIGNUP ── */
        async function handleSignup() {
            clearErrors();
            const fname = document.getElementById('signup-fname').value.trim();
            const lname = document.getElementById('signup-lname').value.trim();
            const email = document.getElementById('signup-email').value.trim();
            const password = document.getElementById('signup-password').value;
            const terms = document.getElementById('signup-terms').checked;

            if (!fname) return showError('signup-error', 'Please enter your first name.');
            if (!email || !validEmail(email)) return showError('signup-error', 'Please enter a valid email address.');
            if (password.length < 8) return showError('signup-error', 'Password must be at least 8 characters.');
            if (!terms) return showError('signup-error', 'Please accept the Terms of Service to continue.');

            const btn = event.currentTarget || document.querySelector('#form-signup .btn-primary');
            btn.disabled = true;
            btn.textContent = 'Creating account…';

            try {
                const res = await fetch(SIGNUP_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ name: `${fname} ${lname}`.trim(), email, password, password_confirmation: password }),
                });

                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Registration failed.');
                window.location.href = data.redirect || '/chat';
            } catch (err) {
                showError('signup-error', err.message);
                btn.disabled = false;
                btn.textContent = 'Create Account';
            }
        }

        /* ── Google OAuth (stub) ── */
        function handleGoogle() {
            window.location.href = '/auth/google/redirect';
        }

        /* ── Guest login ── */
        async function handleGuest(btn) {   // ← pass the button element directly
            btn.disabled = true;
            const originalHTML = btn.innerHTML;
            btn.innerHTML = `
        <svg style="animation:spin 1s linear infinite" width="14" height="14" viewBox="0 0 14 14" fill="none">
            <circle cx="7" cy="7" r="5.5" stroke="currentColor" stroke-width="1.5" 
                    stroke-dasharray="28" stroke-dashoffset="10" stroke-linecap="round"/>
        </svg>
        Setting up guest session…
    `;

            try {
                const res = await fetch('/api/guest', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                });

                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Could not start guest session.');
                window.location.href = data.redirect || '/chat';

            } catch (err) {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
                // Show error in the nearest error div
                const errorId = document.getElementById('form-login').classList.contains('hidden')
                    ? 'signup-error' : 'login-error';
                showError(errorId, err.message);
            }
        }
    </script>

</body>

</html>