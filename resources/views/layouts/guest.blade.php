<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>TaskMinder — Workspace Auth</title>

        <!-- Google Font Import (Fredoka Playful Font + Inter) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- FontAwesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts & CSS -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --bg-dark: #000000;
                --bg-card: #09090b;
                --border-color: rgba(255, 255, 255, 0.08);
                --text-primary: #f8fafc;
                --text-secondary: #94a3b8;
                --color-blue: #3b82f6;
                --color-blue-glow: rgba(59, 130, 246, 0.3);
                --color-indigo: #6366f1;
                --color-purple: #a855f7;
                --font-playful: 'Fredoka', sans-serif;
                --font-body: 'Inter', sans-serif;
            }

            *, *::before, *::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                background-color: var(--bg-dark) !important;
                color: var(--text-primary) !important;
                font-family: var(--font-body) !important;
                min-height: 100vh;
                overflow-x: hidden;
            }

            /* ============== SPLIT SCREEN LAYOUT ============== */
            .auth-container {
                display: flex;
                min-height: 100vh;
                width: 100%;
            }

            /* Left Panel — Branding & Visual */
            .auth-left {
                flex: 1;
                display: none;
                position: relative;
                overflow: hidden;
                background: #030305;
            }

            @media (min-width: 1024px) {
                .auth-left {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                }
            }

            /* Animated gradient mesh background */
            .auth-left::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(ellipse 600px 500px at 20% 30%, rgba(59, 130, 246, 0.12), transparent),
                    radial-gradient(ellipse 500px 400px at 80% 70%, rgba(99, 102, 241, 0.10), transparent),
                    radial-gradient(ellipse 400px 350px at 50% 90%, rgba(168, 85, 247, 0.06), transparent);
                animation: meshShift 12s ease-in-out infinite alternate;
            }

            @keyframes meshShift {
                0% { opacity: 0.8; transform: scale(1); }
                100% { opacity: 1; transform: scale(1.08); }
            }

            /* Grid pattern overlay */
            .auth-left::after {
                content: '';
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
                background-size: 60px 60px;
                mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
                -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
            }

            /* Floating orbs */
            .orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(60px);
                opacity: 0.4;
                animation: orbFloat 8s ease-in-out infinite;
            }

            .orb-1 {
                width: 300px;
                height: 300px;
                background: rgba(59, 130, 246, 0.25);
                top: 10%;
                left: 15%;
                animation-delay: 0s;
                animation-duration: 10s;
            }

            .orb-2 {
                width: 250px;
                height: 250px;
                background: rgba(99, 102, 241, 0.2);
                bottom: 15%;
                right: 10%;
                animation-delay: -3s;
                animation-duration: 12s;
            }

            .orb-3 {
                width: 180px;
                height: 180px;
                background: rgba(168, 85, 247, 0.15);
                top: 55%;
                left: 55%;
                animation-delay: -5s;
                animation-duration: 9s;
            }

            @keyframes orbFloat {
                0%, 100% { transform: translate(0, 0) scale(1); }
                33% { transform: translate(30px, -20px) scale(1.05); }
                66% { transform: translate(-20px, 15px) scale(0.95); }
            }

            /* Left panel content */
            .auth-left-content {
                position: relative;
                z-index: 10;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 40px;
                padding: 40px;
                max-width: 480px;
            }

            .auth-brand-logo {
                display: flex;
                align-items: center;
                gap: 14px;
                text-decoration: none;
            }

            .auth-brand-logo .logo-icon {
                width: 56px;
                height: 56px;
                border-radius: 18px;
                background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(99, 102, 241, 0.15));
                border: 1px solid rgba(59, 130, 246, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                color: var(--color-blue);
                filter: drop-shadow(0 0 12px var(--color-blue-glow));
                animation: iconGlow 4s ease-in-out infinite;
            }

            @keyframes iconGlow {
                0%, 100% { filter: drop-shadow(0 0 12px var(--color-blue-glow)); }
                50% { filter: drop-shadow(0 0 24px rgba(59, 130, 246, 0.5)); }
            }

            .auth-brand-logo .logo-text {
                font-family: var(--font-playful);
                font-size: 32px;
                font-weight: 700;
                color: #ffffff;
                letter-spacing: -0.5px;
            }

            .auth-tagline {
                font-size: 22px;
                font-weight: 600;
                color: #ffffff;
                line-height: 1.4;
                font-family: var(--font-playful);
            }

            .auth-tagline .highlight {
                background: linear-gradient(135deg, #3b82f6, #818cf8, #a855f7);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .auth-desc {
                font-size: 14px;
                color: var(--text-secondary);
                line-height: 1.7;
                max-width: 380px;
            }

            /* Floating feature pills */
            .feature-pills {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
                max-width: 400px;
            }

            .feature-pill {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 16px;
                border-radius: 100px;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.06);
                color: var(--text-secondary);
                font-size: 12px;
                font-weight: 500;
                transition: all 0.3s ease;
                animation: pillFadeIn 0.5s ease-out both;
            }

            .feature-pill:nth-child(1) { animation-delay: 0.2s; }
            .feature-pill:nth-child(2) { animation-delay: 0.35s; }
            .feature-pill:nth-child(3) { animation-delay: 0.5s; }
            .feature-pill:nth-child(4) { animation-delay: 0.65s; }
            .feature-pill:nth-child(5) { animation-delay: 0.8s; }

            @keyframes pillFadeIn {
                from { opacity: 0; transform: translateY(8px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .feature-pill i {
                font-size: 11px;
            }

            .pill-blue i { color: #60a5fa; }
            .pill-indigo i { color: #818cf8; }
            .pill-purple i { color: #c084fc; }
            .pill-emerald i { color: #34d399; }
            .pill-amber i { color: #fbbf24; }

            /* Testimonial / trust signal */
            .auth-trust {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 12px;
                margin-top: 8px;
            }

            .trust-avatars {
                display: flex;
                align-items: center;
            }

            .trust-avatar {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                border: 2px solid #09090b;
                margin-left: -8px;
                background: linear-gradient(135deg, #1e293b, #334155);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 11px;
                color: var(--text-secondary);
                font-weight: 600;
            }

            .trust-avatar:first-child { margin-left: 0; }
            .trust-avatar.av-blue { background: linear-gradient(135deg, rgba(59,130,246,0.3), rgba(59,130,246,0.1)); color: #60a5fa; }
            .trust-avatar.av-indigo { background: linear-gradient(135deg, rgba(99,102,241,0.3), rgba(99,102,241,0.1)); color: #818cf8; }
            .trust-avatar.av-purple { background: linear-gradient(135deg, rgba(168,85,247,0.3), rgba(168,85,247,0.1)); color: #c084fc; }
            .trust-avatar.av-emerald { background: linear-gradient(135deg, rgba(16,185,129,0.3), rgba(16,185,129,0.1)); color: #34d399; }

            .trust-text {
                font-size: 12px;
                color: var(--text-secondary);
            }

            .trust-text strong {
                color: #e2e8f0;
            }

            /* ============== RIGHT PANEL — FORM AREA ============== */
            .auth-right {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 32px 24px;
                position: relative;
                background: #000;
            }

            /* Subtle radial glow behind form */
            .auth-right::before {
                content: '';
                position: absolute;
                width: 500px;
                height: 500px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(59, 130, 246, 0.04) 0%, transparent 70%);
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                pointer-events: none;
            }

            /* Mobile branding (visible on small screens) */
            .auth-mobile-brand {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
                margin-bottom: 32px;
            }

            @media (min-width: 1024px) {
                .auth-mobile-brand {
                    display: none;
                }
            }

            .auth-mobile-brand a {
                display: flex;
                align-items: center;
                gap: 10px;
                text-decoration: none;
                color: #fff;
                font-family: var(--font-playful);
                font-size: 26px;
                font-weight: 700;
            }

            .auth-mobile-brand a i {
                color: var(--color-blue);
                filter: drop-shadow(0 0 8px var(--color-blue-glow));
            }

            .auth-mobile-brand p {
                font-size: 13px;
                color: var(--text-secondary);
            }

            /* Auth Card */
            .auth-card {
                width: 100%;
                max-width: 440px;
                position: relative;
                z-index: 10;
            }

            .auth-card-inner {
                background: rgba(9, 9, 11, 0.8);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.06);
                border-radius: 28px;
                padding: 40px 36px;
                box-shadow:
                    0 0 0 1px rgba(255, 255, 255, 0.03) inset,
                    0 20px 50px rgba(0, 0, 0, 0.6),
                    0 0 80px rgba(59, 130, 246, 0.03);
                transition: box-shadow 0.4s ease;
            }

            .auth-card-inner:hover {
                box-shadow:
                    0 0 0 1px rgba(255, 255, 255, 0.05) inset,
                    0 25px 60px rgba(0, 0, 0, 0.7),
                    0 0 100px rgba(59, 130, 246, 0.05);
            }

            /* Card Header */
            .auth-card-header {
                text-align: center;
                margin-bottom: 32px;
            }

            .auth-card-header .header-icon {
                width: 52px;
                height: 52px;
                margin: 0 auto 16px;
                border-radius: 16px;
                background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(99, 102, 241, 0.12));
                border: 1px solid rgba(59, 130, 246, 0.15);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                color: var(--color-blue);
            }

            .auth-card-header h2 {
                font-family: var(--font-playful);
                font-size: 24px;
                font-weight: 700;
                color: #ffffff;
                margin-bottom: 6px;
            }

            .auth-card-header p {
                font-size: 13px;
                color: var(--text-secondary);
                line-height: 1.5;
            }

            /* Divider */
            .auth-divider {
                height: 1px;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.06), transparent);
                margin: 24px 0;
            }

            /* Form Inputs */
            input[type="text"],
            input[type="email"],
            input[type="password"],
            textarea,
            select {
                width: 100%;
                background: rgba(15, 23, 42, 0.5) !important;
                border: 1px solid rgba(255, 255, 255, 0.07) !important;
                color: var(--text-primary) !important;
                border-radius: 14px !important;
                padding: 13px 16px !important;
                font-family: var(--font-body) !important;
                font-size: 14px !important;
                transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
                outline: none !important;
                box-shadow: none !important;
            }

            input[type="text"]::placeholder,
            input[type="email"]::placeholder,
            input[type="password"]::placeholder {
                color: #475569 !important;
            }

            input[type="text"]:focus,
            input[type="email"]:focus,
            input[type="password"]:focus,
            textarea:focus,
            select:focus {
                border-color: var(--color-blue) !important;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12), 0 0 20px rgba(59, 130, 246, 0.06) !important;
                background: rgba(15, 23, 42, 0.7) !important;
            }

            /* Labels */
            label, .text-gray-700, .text-gray-600 {
                color: var(--text-secondary) !important;
                font-family: var(--font-body) !important;
                font-size: 13px !important;
                font-weight: 500 !important;
                letter-spacing: 0.01em !important;
            }

            /* Checkbox */
            input[type="checkbox"] {
                background-color: rgba(15, 23, 42, 0.6) !important;
                border: 1px solid rgba(255, 255, 255, 0.1) !important;
                border-radius: 6px !important;
                color: var(--color-blue) !important;
                width: 18px !important;
                height: 18px !important;
                outline: none !important;
                cursor: pointer;
                transition: all 0.2s ease !important;
            }

            input[type="checkbox"]:checked {
                background-color: var(--color-blue) !important;
                border-color: var(--color-blue) !important;
            }

            input[type="checkbox"]:focus {
                box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
            }

            /* Links */
            a.underline, a.text-gray-600 {
                color: var(--color-blue) !important;
                text-decoration: none !important;
                font-size: 13px !important;
                font-weight: 500 !important;
                transition: all 0.2s ease !important;
            }

            a.underline:hover, a.text-gray-600:hover {
                color: #60a5fa !important;
                text-decoration: none !important;
            }

            /* Buttons */
            button, .inline-flex.items-center {
                font-family: var(--font-body) !important;
            }

            button[type="submit"], .btn-primary {
                background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
                color: #ffffff !important;
                font-weight: 600 !important;
                font-size: 14px !important;
                border-radius: 14px !important;
                padding: 12px 28px !important;
                text-transform: none !important;
                letter-spacing: 0.01em !important;
                transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
                border: none !important;
                cursor: pointer;
                box-shadow: 0 4px 14px rgba(59, 130, 246, 0.25) !important;
                position: relative;
                overflow: hidden;
            }

            button[type="submit"]::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            button[type="submit"]:hover, .btn-primary:hover {
                background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
                transform: translateY(-2px) !important;
                box-shadow: 0 8px 25px rgba(59, 130, 246, 0.35) !important;
            }

            button[type="submit"]:hover::before {
                opacity: 1;
            }

            button[type="submit"]:active, .btn-primary:active {
                transform: translateY(0) !important;
                box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2) !important;
            }

            /* Session Status */
            .text-green-600 {
                color: #10b981 !important;
                font-size: 13px !important;
                font-weight: 500 !important;
                background: rgba(16, 185, 129, 0.06) !important;
                border: 1px solid rgba(16, 185, 129, 0.12) !important;
                padding: 12px 16px !important;
                border-radius: 14px !important;
            }

            /* Errors */
            .text-red-600, ul.text-red-600 {
                color: #f87171 !important;
                font-size: 12px !important;
                font-weight: 500 !important;
                list-style-type: none !important;
            }

            /* Footer */
            .auth-footer {
                margin-top: 28px;
                text-align: center;
            }

            .auth-footer p {
                font-size: 12px;
                color: #475569;
            }

            .auth-footer a {
                color: var(--color-blue) !important;
                text-decoration: none !important;
                font-weight: 500;
            }

            .auth-footer a:hover {
                color: #60a5fa !important;
            }

            /* Back nav */
            .auth-back-nav {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 24px;
                padding-bottom: 16px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            }

            .auth-back-link {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 12px;
                font-weight: 500;
                color: #64748b !important;
                text-decoration: none !important;
                transition: all 0.2s ease;
            }

            .auth-back-link:hover {
                color: #e2e8f0 !important;
            }

            .auth-back-link:hover i {
                transform: translateX(-2px);
                color: #60a5fa;
            }

            .auth-back-link i {
                transition: all 0.2s ease;
                font-size: 11px;
            }

            .auth-secure-badge {
                font-size: 10px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #334155;
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .auth-secure-badge i {
                font-size: 9px;
                color: #10b981;
            }

            /* Entry animation */
            .auth-card {
                animation: cardSlideIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
            }

            @keyframes cardSlideIn {
                from {
                    opacity: 0;
                    transform: translateY(20px) scale(0.98);
                }
                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            .auth-left-content {
                animation: leftFadeIn 0.8s ease-out both;
                animation-delay: 0.2s;
            }

            @keyframes leftFadeIn {
                from { opacity: 0; transform: translateX(-20px); }
                to { opacity: 1; transform: translateX(0); }
            }
        </style>
    </head>
    <body class="h-full">
        <div class="auth-container">

            {{-- ===== LEFT PANEL — BRANDING SHOWCASE ===== --}}
            <div class="auth-left">
                {{-- Floating orbs --}}
                <div class="orb orb-1"></div>
                <div class="orb orb-2"></div>
                <div class="orb orb-3"></div>

                <div class="auth-left-content">
                    {{-- Logo --}}
                    <a href="/" class="auth-brand-logo">
                        <div class="logo-icon">
                            <i class="fa-solid fa-bell-concierge"></i>
                        </div>
                        <span class="logo-text">TaskMinder</span>
                    </a>

                    {{-- Tagline --}}
                    <h1 class="auth-tagline">
                        Your <span class="highlight">intelligent</span> task<br>
                        & reminder workspace
                    </h1>

                    <p class="auth-desc">
                        Organize tasks, set smart reminders, track progress with analytics — all in a beautifully crafted dark workspace designed for productivity.
                    </p>

                    {{-- Feature pills --}}
                    <div class="feature-pills">
                        <span class="feature-pill pill-blue">
                            <i class="fa-solid fa-bell"></i> Smart Reminders
                        </span>
                        <span class="feature-pill pill-indigo">
                            <i class="fa-solid fa-clock"></i> Pomodoro Timer
                        </span>
                        <span class="feature-pill pill-purple">
                            <i class="fa-solid fa-chart-pie"></i> Analytics
                        </span>
                        <span class="feature-pill pill-emerald">
                            <i class="fa-solid fa-tags"></i> Categories
                        </span>
                        <span class="feature-pill pill-amber">
                            <i class="fa-solid fa-mobile-screen"></i> PWA Ready
                        </span>
                    </div>

                    {{-- Trust signal --}}
                    <div class="auth-trust">
                        <div class="trust-avatars">
                            <div class="trust-avatar av-blue"><i class="fa-solid fa-user"></i></div>
                            <div class="trust-avatar av-indigo"><i class="fa-solid fa-user"></i></div>
                            <div class="trust-avatar av-purple"><i class="fa-solid fa-user"></i></div>
                            <div class="trust-avatar av-emerald"><i class="fa-solid fa-user"></i></div>
                            <div class="trust-avatar" style="background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(99,102,241,0.1)); color: #93c5fd; font-size: 9px;">+99</div>
                        </div>
                        <p class="trust-text">Join <strong>hundreds</strong> of productive users</p>
                    </div>
                </div>
            </div>

            {{-- ===== RIGHT PANEL — AUTH FORM ===== --}}
            <div class="auth-right">
                {{-- Mobile-only branding --}}
                <div class="auth-mobile-brand">
                    <a href="/">
                        <i class="fa-solid fa-bell-concierge"></i>
                        <span>TaskMinder</span>
                    </a>
                    <p>Your intelligent task workspace</p>
                </div>

                <div class="auth-card">
                    <div class="auth-card-inner">
                        {{-- Back nav --}}
                        <div class="auth-back-nav">
                            <a href="javascript:void(0);" onclick="window.history.length > 1 ? window.history.back() : window.location.href='/';" class="auth-back-link">
                                <i class="fa-solid fa-arrow-left"></i>
                                <span>Go Back</span>
                            </a>
                            <span class="auth-secure-badge">
                                <i class="fa-solid fa-shield-halved"></i>
                                Secure Portal
                            </span>
                        </div>

                        {{-- Form slot --}}
                        {{ $slot }}
                    </div>

                    {{-- Footer --}}
                    <div class="auth-footer">
                        <p>&copy; {{ date('Y') }} TaskMinder. Built with <i class="fa-solid fa-heart" style="color: #ef4444; font-size: 10px;"></i> using Laravel</p>
                    </div>
                </div>
            </div>

        </div>
    </body>
</html>
