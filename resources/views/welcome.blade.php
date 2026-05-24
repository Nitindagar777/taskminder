<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TaskMinder — Playful, Intelligent Task & Reminder Workspace</title>

    <!-- PWA Settings -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#000000">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <!-- Playful Google Font Import (Fredoka) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom Premium Pure Black & Playful Font Style System -->
    <style>
        :root {
            --bg-dark: #000000;
            --bg-card: #09090b;
            --bg-card-hover: #121217;
            --border-color: rgba(255, 255, 255, 0.08);
            --border-hover: rgba(59, 130, 246, 0.35);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --color-blue: #3b82f6;
            --color-blue-glow: rgba(59, 130, 246, 0.3);
            --color-indigo: #6366f1;
            --color-indigo-glow: rgba(99, 102, 241, 0.25);
            --color-purple: #a855f7;
            --color-emerald: #10b981;
            --color-amber: #f59e0b;
            --color-rose: #ef4444;
            --font-playful: 'Fredoka', sans-serif;
        }

        /* Base Reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            width: 100%;
            min-height: 100vh;
            background-color: var(--bg-dark) !important; /* Pure Black Background */
            color: var(--text-primary);
            font-family: var(--font-playful);
            overflow-x: hidden;
            scroll-behavior: smooth;
            line-height: 1.6;
        }

        /* Global Typography Assignment */
        h1, h2, h3, h4, h5, h6, input, button, select, textarea, .btn, .logo {
            font-family: var(--font-playful);
        }

        ::selection {
            background-color: var(--color-blue);
            color: #ffffff;
        }

        .wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Premium Navigation Header */
        header {
            width: 100%;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
            background: rgba(0, 0, 0, 0.85); /* Solid transparent black */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .logo i {
            color: var(--color-blue);
            filter: drop-shadow(0 0 8px var(--color-blue-glow));
            animation: gentle-ring 4s infinite ease-in-out;
        }

        @keyframes gentle-ring {
            0%, 100% { transform: rotate(0); }
            45% { transform: rotate(0); }
            50% { transform: rotate(10deg); }
            55% { transform: rotate(-8deg); }
            60% { transform: rotate(6deg); }
            65% { transform: rotate(-4deg); }
            70% { transform: rotate(0); }
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 22px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            gap: 8px;
        }

        .btn-text {
            color: var(--text-secondary);
            border: 1px solid transparent;
        }

        .btn-text:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.04);
        }

        .btn-outline {
            color: #ffffff;
            border: 1px solid var(--border-color);
            background: rgba(255, 255, 255, 0.01);
        }

        .btn-outline:hover {
            border-color: var(--border-hover);
            background: rgba(59, 130, 246, 0.04);
            transform: translateY(-1px);
        }

        .btn-primary {
            color: #ffffff;
            background: var(--color-blue);
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px var(--color-blue-glow);
        }

        .profile-icon-nav {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            overflow: hidden;
            border: 2.5px solid var(--color-blue);
            box-shadow: 0 0 12px var(--color-blue-glow);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .profile-icon-nav:hover {
            transform: scale(1.1) rotate(5deg);
            border-color: var(--color-indigo);
            box-shadow: 0 0 16px var(--color-indigo-glow);
        }

        /* Hero Section Grid */
        .hero {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 56px;
            align-items: center;
            padding: 80px 0 120px 0;
            min-height: calc(100vh - 80px);
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        .badge-premium {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 99px;
            background: rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.18);
            color: #93c5fd;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .hero-title {
            font-size: 56px;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -1px;
            color: #ffffff;
        }

        .gradient-text {
            color: var(--color-blue);
            display: inline-block;
        }

        .hero-desc {
            font-size: 18px;
            color: var(--text-secondary);
            max-width: 560px;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 8px;
        }

        /* Glassmorphic Mockup Dashboard Teaser */
        .mockup-container {
            position: relative;
            width: 100%;
            height: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .glass-mockup {
            width: 100%;
            height: 100%;
            border-radius: 28px;
            background: #09090b;
            border: 1px solid var(--border-color);
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.95);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .mockup-header {
            height: 48px;
            background: #111115;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }

        .mockup-dots {
            display: flex;
            gap: 6px;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .dot-red { background-color: var(--color-rose); }
        .dot-yellow { background-color: var(--color-amber); }
        .dot-green { background-color: var(--color-emerald); }

        .mockup-tab {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
            background: rgba(255, 255, 255, 0.03);
            padding: 5px 14px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.03);
        }

        /* Mockup Application Content Layout */
        .mockup-body {
            flex: 1;
            display: grid;
            grid-template-columns: 0.65fr 0.35fr;
            padding: 24px;
            gap: 20px;
            overflow: hidden;
        }

        .mockup-main {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .mockup-section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .mock-task-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .mock-task-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mock-checkbox {
            width: 20px;
            height: 20px;
            border-radius: 7px;
            border: 2px solid var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            color: transparent;
            font-size: 10px;
            flex-shrink: 0;
        }

        .mock-task-card.completed .mock-checkbox {
            border-color: var(--color-emerald);
            background-color: var(--color-emerald);
            color: #ffffff;
        }

        .mock-task-card.completed .mock-title {
            text-decoration: line-through;
            color: var(--text-muted);
        }

        .mock-title {
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
        }

        .mock-desc {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .mock-badge {
            font-size: 9px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 8px;
            text-transform: uppercase;
        }

        .badge-blue { background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1.5px solid rgba(59, 130, 246, 0.15); }
        .badge-green { background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1.5px solid rgba(16, 185, 129, 0.15); }
        .badge-rose { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1.5px solid rgba(239, 68, 68, 0.15); }

        /* Mockup Side Widget */
        .mockup-side {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .mock-pomodoro {
            background: rgba(99, 102, 241, 0.03);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: 20px;
            padding: 20px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        .mock-timer-ring {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 4px solid rgba(99, 102, 241, 0.1);
            border-top: 4px solid var(--color-indigo);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .mock-pomodoro-label {
            font-size: 11px;
            font-weight: 600;
            color: #a5b4fc;
        }

        /* Floating Alert Overlay mock card */
        .mock-alert {
            position: absolute;
            bottom: 24px;
            right: 24px;
            left: 24px;
            background: rgba(9, 9, 11, 0.95);
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.8), 0 0 15px var(--color-blue-glow);
            border-radius: 18px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            backdrop-filter: blur(12px);
            z-index: 20;
            animation: float-alert 6s infinite ease-in-out;
        }

        @keyframes float-alert {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .mock-alert-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mock-alert-icon {
            width: 34px;
            height: 34px;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-blue);
        }

        .mock-alert-title {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
        }

        .mock-alert-time {
            font-size: 11px;
            color: var(--text-muted);
        }

        .mock-alert-actions {
            display: flex;
            gap: 8px;
        }

        .mock-btn-snooze {
            font-size: 10px;
            font-weight: 700;
            padding: 6px 12px;
            background: var(--color-blue);
            color: #ffffff;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .mock-btn-dismiss {
            font-size: 10px;
            font-weight: 600;
            padding: 6px 12px;
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            cursor: pointer;
        }

        /* Features Section */
        .features-section {
            padding: 100px 0;
            border-top: 1px solid var(--border-color);
            position: relative;
        }

        .section-header {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 64px auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .section-title {
            font-size: 38px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .section-subtitle {
            font-size: 16px;
            color: var(--text-secondary);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: var(--border-hover);
            background: var(--bg-card-hover);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .icon-blue { background: rgba(59, 130, 246, 0.08); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.15); }
        .icon-indigo { background: rgba(99, 102, 241, 0.08); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.15); }
        .icon-purple { background: rgba(168, 85, 247, 0.08); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.15); }
        .icon-emerald { background: rgba(16, 185, 129, 0.08); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.15); }
        .icon-amber { background: rgba(245, 158, 11, 0.08); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.15); }
        .icon-rose { background: rgba(239, 68, 68, 0.08); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.15); }

        .feature-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.2px;
        }

        .feature-desc {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        /* PWA Installation Showcase */
        .pwa-section {
            padding: 100px 0;
            border-top: 1px solid var(--border-color);
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 56px;
            align-items: center;
        }

        .pwa-mockup {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .pwa-glow-ring {
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.05);
            z-index: 1;
        }

        .pwa-app-icon {
            width: 170px;
            height: 170px;
            border-radius: 38px;
            z-index: 2;
            border: 2px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.8), 0 0 20px var(--color-blue-glow);
            transition: transform 0.5s;
        }

        .pwa-app-icon:hover {
            transform: scale(1.05) rotate(4deg);
        }

        .pwa-bullets {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 12px;
        }

        .pwa-bullet-item {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .pwa-bullet-checkbox {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.08);
            color: var(--color-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            margin-top: 2px;
            flex-shrink: 0;
            border: 1px solid rgba(59, 130, 246, 0.15);
        }

        .pwa-bullet-title {
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 2px;
        }

        .pwa-bullet-desc {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Bottom Action Panel Callout */
        .bottom-cta {
            margin: 60px 0 120px 0;
            padding: 60px;
            border-radius: 32px;
            background: #08080a;
            border: 1px solid var(--border-color);
            position: relative;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.95);
        }

        .bottom-cta-title {
            font-size: 36px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .bottom-cta-desc {
            font-size: 16px;
            color: var(--text-secondary);
            max-width: 600px;
            margin-bottom: 8px;
        }

        /* Footer */
        footer {
            border-top: 1px solid var(--border-color);
            padding: 40px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--text-muted);
            font-size: 13px;
            background: #000000;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
        }

        .footer-logo i {
            color: var(--color-blue);
        }

        .laravel-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: rgba(239, 68, 68, 0.05);
            border: 1px solid rgba(239, 68, 68, 0.1);
            border-radius: 6px;
            color: #fca5a5;
            font-size: 11px;
            font-weight: 600;
        }

        .laravel-badge i {
            color: #ef4444;
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 56px;
                padding: 60px 0 80px 0;
                text-align: center;
            }

            .badge-premium {
                align-self: center;
            }

            .hero-desc {
                margin: 0 auto;
            }

            .hero-actions {
                justify-content: center;
            }

            .mockup-container {
                height: 400px;
                max-width: 580px;
                margin: 0 auto;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .pwa-section {
                grid-template-columns: 1fr;
                gap: 48px;
                text-align: center;
            }

            .pwa-bullets {
                align-items: center;
            }

            .pwa-bullet-item {
                max-width: 500px;
                text-align: left;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 42px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .bottom-cta {
                padding: 40px 24px;
            }

            footer {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Header -->
    <header>
        <div class="wrapper" style="display: flex; justify-content: space-between; align-items: center;">
            <a href="/" class="logo">
                <i class="fa-solid fa-bell-concierge"></i>
                <span>TaskMinder</span>
            </a>

            @if (Route::has('login'))
                <nav class="nav-links">
                    @auth
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                <span>Go to Dashboard</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="{{ url('/dashboard') }}" class="profile-icon-nav" title="Go to Dashboard">
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </a>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-text">Log In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline">Create Account</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <main class="wrapper">
        
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <div class="badge-premium">
                    <i class="fa-solid fa-bolt text-indigo-400"></i>
                    <span>Production-Ready System</span>
                </div>
                <h1 class="hero-title">
                    Keep track of your tasks.<br>
                    <span class="gradient-text">Get reminded when they are due.</span>
                </h1>
                <p class="hero-desc">
                    A clean, highly effective task planner. Organize your work with Kanban boards, set focus timers, and receive reliable alerts when details need your attention.
                </p>
                <div class="hero-actions">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary" style="padding: 12px 28px; font-size: 15px;">
                            <span>Enter Workspace</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 12px 28px; font-size: 15px;">
                            <span>Start Free Today</span>
                            <i class="fa-solid fa-rocket"></i>
                        </a>
                        <a href="#features" class="btn btn-outline" style="padding: 12px 24px; font-size: 15px;">
                            <span>Explore Features</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Dynamic Glassmorphic Mockup Dashboard Teaser -->
            <div class="mockup-container">
                <div class="glass-mockup">
                    <div class="mockup-header">
                        <div class="mockup-dots">
                            <span class="dot dot-red"></span>
                            <span class="dot dot-yellow"></span>
                            <span class="dot dot-green"></span>
                        </div>
                        <span class="mockup-tab"><i class="fa-solid fa-chart-line text-blue-400 mr-1"></i> Dashboard View</span>
                        <div style="width: 36px;"></div>
                    </div>
                    
                    <div class="mockup-body">
                        <div class="mockup-main">
                            <div class="mockup-section-title">Today's Focus</div>
                            
                            <div class="mock-task-card completed">
                                <div class="mock-task-left">
                                    <div class="mock-checkbox"><i class="fa-solid fa-check"></i></div>
                                    <div>
                                        <div class="mock-title">Deploy Laravel 12 core engines</div>
                                        <div class="mock-desc">Verified via 36 feature tests</div>
                                    </div>
                                </div>
                                <span class="mock-badge badge-green">Done</span>
                            </div>

                            <div class="mock-task-card">
                                <div class="mock-task-left">
                                    <div class="mock-checkbox" style="border-color: var(--color-indigo);"><i class="fa-solid fa-circle" style="color: var(--color-indigo); font-size: 5px;"></i></div>
                                    <div>
                                        <div class="mock-title">Active Pomodoro Focus Session</div>
                                        <div class="mock-desc">Drafting landing page visuals</div>
                                    </div>
                                </div>
                                <span class="mock-badge badge-blue">Active</span>
                            </div>

                            <div class="mock-task-card">
                                <div class="mock-task-left">
                                    <div class="mock-checkbox"></div>
                                    <div>
                                        <div class="mock-title">Enable PWA service worker offline</div>
                                        <div class="mock-desc">Verify local resource cache</div>
                                    </div>
                                </div>
                                <span class="mock-badge badge-rose">Critical</span>
                            </div>
                        </div>

                        <div class="mockup-side">
                            <div class="mockup-section-title" style="text-align: center;">Focus Timer</div>
                            <div class="mock-pomodoro">
                                <div class="mock-timer-ring">
                                    <span>25:00</span>
                                </div>
                                <span class="mock-pomodoro-label">Session active</span>
                            </div>
                        </div>
                    </div>

                    <!-- Glowing Floating Reminder Card -->
                    <div class="mock-alert">
                        <div class="mock-alert-left">
                            <div class="mock-alert-icon">
                                <i class="fa-solid fa-bell animate-bounce"></i>
                            </div>
                            <div>
                                <div class="mock-alert-title">⏰ DB Migrations Review</div>
                                <div class="mock-alert-time">Reminder scheduled for now</div>
                            </div>
                        </div>
                        <div class="mock-alert-actions">
                            <button class="mock-btn-snooze">Snooze</button>
                            <button class="mock-btn-dismiss">Dismiss</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Grid Section -->
        <section id="features" class="features-section">
            <div class="section-header">
                <h2 class="section-title">Features designed to help you focus</h2>
                <p class="section-subtitle">
                    A comprehensive set of tools crafted to help you organize your schedule, eliminate noise, and automate recurring operations.
                </p>
            </div>

            <div class="features-grid">
                <!-- Feature 1 -->
                <div class="feature-card">
                    <div class="feature-icon icon-blue">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <h3 class="feature-title">Smart Due Alarms</h3>
                    <p class="feature-desc">
                        Get native desktop browser alerts and integrated background emails. Snooze due notifications instantly in the timeline or dashboard overlays.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card">
                    <div class="feature-icon icon-indigo">
                        <i class="fa-solid fa-border-all"></i>
                    </div>
                    <h3 class="feature-title">Kanban & Calendar</h3>
                    <p class="feature-desc">
                        Switch seamlessly between List tables, interactive Drag-and-Drop Kanban columns (SortableJS), and standard monthly calendar grid views.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card">
                    <div class="feature-icon icon-purple">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h3 class="feature-title">Focus Timer</h3>
                    <p class="feature-desc">
                        Boost focus by launching a custom focus session timer linked to any task. Adjust intervals and break limits to suit your work flow.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card">
                    <div class="feature-icon icon-emerald">
                        <i class="fa-solid fa-arrows-spin"></i>
                    </div>
                    <h3 class="feature-title">Auto Recurrence</h3>
                    <p class="feature-desc">
                        Mark a recurring task complete, and our custom backend service instantly offsets schedules to auto-generate the next pending task.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card">
                    <div class="feature-icon icon-amber">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3 class="feature-title">Productivity Heatmap</h3>
                    <p class="feature-desc">
                        Track every completed item with structured productivity logs, status charts, and GitHub-style contribution heatmaps that represent your daily achievements.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card">
                    <div class="feature-icon icon-rose">
                        <i class="fa-solid fa-share-nodes"></i>
                    </div>
                    <h3 class="feature-title">Secure Sharing</h3>
                    <p class="feature-desc">
                        Generate public token-secured task sharing links with custom expiry times, letting client viewers check on progress without needing accounts.
                    </p>
                </div>
            </div>
        </section>

        <!-- PWA Installations Showcase -->
        <section class="pwa-section">
            <div class="pwa-mockup">
                <div class="pwa-glow-ring"></div>
                <img src="/icons/icon-512x512.png" alt="TaskMinder PWA Icon" class="pwa-app-icon" onerror="this.src='https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=512&auto=format&fit=crop&q=80'">
            </div>
            
            <div class="pwa-details" style="display: flex; flex-direction: column; gap: 24px;">
                <div class="badge-premium" style="background: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.15); color: #34d399;">
                    <i class="fa-solid fa-cloud-bolt"></i>
                    <span>Offline Capabilities</span>
                </div>
                <h2 class="section-title" style="text-align: left;">Installable Standalone PWA</h2>
                <p class="section-subtitle" style="text-align: left; max-width: none;">
                    Take your dashboard with you. Install TaskMinder as a lightweight Progressive Web App on mobile, tablet, or desktop.
                </p>

                <div class="pwa-bullets">
                    <div class="pwa-bullet-item">
                        <div class="pwa-bullet-checkbox"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <h4 class="pwa-bullet-title">Fast Local Cache Caching</h4>
                            <p class="pwa-bullet-desc">Caching service worker registers essential landing view layers and assets for rapid loading speeds.</p>
                        </div>
                    </div>

                    <div class="pwa-bullet-item">
                        <div class="pwa-bullet-checkbox"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <h4 class="pwa-bullet-title">Offline Native Failbacks</h4>
                            <p class="pwa-bullet-desc">Provides offline placeholder cards and structures, making sure connection dropouts never lock you out.</p>
                        </div>
                    </div>

                    <div class="pwa-bullet-item">
                        <div class="pwa-bullet-checkbox"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <h4 class="pwa-bullet-title">Fully Integrated Device Native Icons</h4>
                            <p class="pwa-bullet-desc">Beautiful custom-generated glowing bell icons fit perfectly on mobile screens and desktop docks.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA Callout -->
        <section class="bottom-cta">
            <h2 class="bottom-cta-title">Ready to Optimize Your Flow?</h2>
            <p class="bottom-cta-desc">
                Organize categories, set priority filters, complete checklists, and track metrics. Create your account and enter your task workspace in under 30 seconds.
            </p>
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary" style="padding: 14px 32px; font-size: 16px;">
                        <span>Go to Dashboard</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 14px 32px; font-size: 16px;">
                        <span>Get Started Now</span>
                        <i class="fa-solid fa-rocket"></i>
                    </a>
                @endauth
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="wrapper" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <a href="/" class="footer-logo">
                <i class="fa-solid fa-bell-concierge"></i>
                <span>TaskMinder</span>
            </a>

            <div>
                &copy; {{ date('Y') }} TaskMinder. All rights reserved.
            </div>

            <div class="laravel-badge">
                <i class="fa-brands fa-laravel"></i>
                <span>Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</span>
            </div>
        </div>
    </footer>

</body>
</html>
