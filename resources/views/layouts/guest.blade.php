<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>TaskMinder — Workspace Auth</title>

        <!-- Google Font Import (Fredoka Playful Font) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
                --font-playful: 'Fredoka', sans-serif;
            }

            body {
                background-color: var(--bg-dark) !important;
                color: var(--text-primary) !important;
                font-family: var(--font-playful) !important;
            }

            /* Custom inputs style */
            input[type="text"],
            input[type="email"],
            input[type="password"],
            textarea,
            select {
                background-color: rgba(15, 23, 42, 0.6) !important;
                border: 1px solid var(--border-color) !important;
                color: var(--text-primary) !important;
                border-radius: 14px !important;
                padding: 11px 16px !important;
                font-family: var(--font-playful) !important;
                transition: all 0.2s ease-in-out !important;
                outline: none !important;
                box-shadow: none !important;
            }

            input[type="text"]:focus,
            input[type="email"]:focus,
            input[type="password"]:focus,
            textarea:focus,
            select:focus {
                border-color: var(--color-blue) !important;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
            }

            /* Labels style */
            label, .text-gray-700, .text-gray-600 {
                color: var(--text-secondary) !important;
                font-family: var(--font-playful) !important;
                font-size: 13px !important;
                font-weight: 500 !important;
            }

            /* Checkbox style */
            input[type="checkbox"] {
                background-color: rgba(15, 23, 42, 0.6) !important;
                border: 1px solid var(--border-color) !important;
                border-radius: 6px !important;
                color: var(--color-blue) !important;
                width: 18px !important;
                height: 18px !important;
                outline: none !important;
                cursor: pointer;
            }

            input[type="checkbox"]:focus {
                box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
            }

            /* Links style */
            a.underline, a.text-gray-600 {
                color: var(--color-blue) !important;
                text-decoration: none !important;
                font-size: 13px !important;
                font-weight: 500 !important;
                transition: color 0.15s ease !important;
            }

            a.underline:hover, a.text-gray-600:hover {
                color: #60a5fa !important;
                text-decoration: underline !important;
            }

            /* Buttons style */
            button, .inline-flex.items-center {
                font-family: var(--font-playful) !important;
            }

            button[type="submit"], .btn-primary {
                background-color: var(--color-blue) !important;
                color: #ffffff !important;
                font-weight: 600 !important;
                border-radius: 14px !important;
                padding: 10px 22px !important;
                text-transform: none !important;
                letter-spacing: normal !important;
                transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
                border: 1px solid rgba(59, 130, 246, 0.3) !important;
                cursor: pointer;
                box-shadow: none !important;
            }

            button[type="submit"]:hover, .btn-primary:hover {
                background-color: #2563eb !important;
                transform: translateY(-1px) !important;
            }

            button[type="submit"]:active, .btn-primary:active {
                transform: translateY(0) !important;
            }

            /* Session Status Alert block */
            .text-green-600 {
                color: #10b981 !important;
                font-size: 13px !important;
                font-weight: 600 !important;
                background-color: rgba(16, 185, 129, 0.08) !important;
                border: 1px solid rgba(16, 185, 129, 0.15) !important;
                padding: 10px 14px !important;
                border-radius: 12px !important;
            }

            /* Errors list */
            .text-red-600, ul.text-red-600 {
                color: #ef4444 !important;
                font-size: 12px !important;
                font-weight: 500 !important;
                list-style-type: none !important;
            }
        </style>
    </head>
    <body class="h-full bg-black text-slate-100 font-sans selection:bg-blue-600 selection:text-white antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-8 sm:pt-0 bg-black">
            <!-- Customized Beautiful Logo Branding -->
            <div class="mb-8 animate-bounce-short">
                <a href="/" class="flex items-center gap-3 text-white text-3xl font-extrabold tracking-tight select-none">
                    <i class="fa-solid fa-bell-concierge text-blue-500 text-3xl"></i>
                    <span>TaskMinder</span>
                </a>
            </div>

            <!-- Elevated Premium Card Wrapper -->
            <div class="w-full sm:max-w-md px-8 py-8 bg-[#09090b] border border-slate-800/80 rounded-3xl shadow-2xl relative">
                <!-- Sleek Back Button to Go to Previous Page / Home -->
                <div class="mb-6 flex items-center justify-between border-b border-slate-800/50 pb-4">
                    <a href="javascript:void(0);" onclick="window.history.length > 1 ? window.history.back() : window.location.href='/';" class="group flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white transition-colors duration-200">
                        <i class="fa-solid fa-arrow-left text-slate-500 group-hover:text-blue-400 group-hover:-translate-x-0.5 transition-all duration-200"></i>
                        <span>Go Back</span>
                    </a>
                    <span class="text-[10px] uppercase tracking-wider text-slate-600 font-bold select-none">Secure Portal</span>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
