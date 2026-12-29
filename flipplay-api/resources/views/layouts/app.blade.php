<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FlipPlay — Media & Collection Studio')</title>

    <!-- Fonts FlipPlay -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'fp-bg': '#0C0C0C',
                        'fp-surface': '#141414',
                        'fp-surface2': '#1C1C1E',
                        'fp-border': '#2A2A2A',
                        'fp-text': '#F5F0E8',
                        'fp-muted': '#8A8A8A',
                        'fp-subtle': '#555555',
                        'fp-gold': '#D4AF37',
                        'fp-red': '#C0392B',
                    },
                    fontFamily: {
                        sans: ['"DM Sans"', 'system-ui', 'sans-serif'],
                        display: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    <!-- Konfigurasi Base URL API Terpusat -->
    <script>
        window.FLIPPLAY_CONFIG = {
            apiBaseUrl: "{{ env('API_BASE_URL', '/api') }}"
        };
    </script>

    <style>
        body {
            background-color: #0C0C0C;
            color: #F5F0E8;
            font-family: 'DM Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .font-display { font-family: 'Cormorant Garamond', Georgia, serif; }
        .btn-gold {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(212, 175, 55, 0.5);
            color: #D4AF37;
            background: transparent;
            transition: color 0.35s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-gold::before {
            content: '';
            position: absolute;
            inset: 0;
            background: #D4AF37;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: 0;
        }
        .btn-gold:hover:not(:disabled) { color: #0C0C0C; }
        .btn-gold:hover:not(:disabled)::before { transform: scaleX(1); }
        .btn-gold span { position: relative; z-index: 1; }
        .btn-gold:disabled { opacity: 0.5; cursor: not-allowed; }
        .btn-ghost {
            border: 1px solid #2A2A2A;
            color: #8A8A8A;
            transition: all 0.25s ease;
        }
        .btn-ghost:hover:not(:disabled) {
            border-color: #D4AF37;
            color: #F5F0E8;
        }
        .btn-ghost:disabled { opacity: 0.5; cursor: not-allowed; }
        .fp-input {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1px solid #2A2A2A;
            padding: 8px 0;
            color: #F5F0E8;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.3s ease;
        }
        .fp-input:focus { border-bottom-color: #D4AF37; }
        .fp-input::placeholder { color: #555555; }
    </style>
    @stack('head')
</head>
<body class="bg-fp-bg text-fp-text min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-[#0C0C0C]/90 backdrop-blur-md border-b border-fp-border">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="/" class="font-display text-3xl italic text-fp-text tracking-tight hover:text-fp-gold transition-colors">
                    FlipPlay
                </a>
            </div>

            <nav id="nav-actions" class="flex items-center gap-4">
                <!-- Diisi oleh api.js -->
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed bottom-6 right-6 z-50"></div>

    <script src="{{ asset('js/api.js') }}"></script>
    @stack('scripts')
</body>
</html>
