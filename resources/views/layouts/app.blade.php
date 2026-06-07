<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Smart Travel Planner — Planifiez vos voyages intelligemment. Itinéraires jour par jour, recommandations et réservations.">
    <title>Safari — @yield('title', 'Smart Travel Planner')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #0f172a;
            --primary-light: #1e293b;
            --accent: #8dfb3b;
            --accent-hover: #7ae32c;
            --accent-glow: rgba(141,251,59,0.25);
            --success: #10b981;
            --success-hover: #059669;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --warning: #f59e0b;
            --warning-hover: #d97706;
            --surface: #ffffff;
            --surface-dim: #f8fafc;
            --surface-glass: rgba(255,255,255,0.85);
            --text: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --radius: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow: 0 4px 6px -1px rgba(0,0,0,0.07), 0 2px 4px -2px rgba(0,0,0,0.05);
            --shadow-lg: 0 10px 25px -3px rgba(0,0,0,0.08), 0 4px 6px -4px rgba(0,0,0,0.05);
            --shadow-xl: 0 20px 50px -12px rgba(0,0,0,0.12);
            --transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--surface-dim);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            background: var(--surface-glass);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }
        .navbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 68px;
        }
        .brand {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
        }
        .brand:hover { color: var(--accent); }
        .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent), #a78bfa);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 12px var(--accent-glow);
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 8px;
            transition: var(--transition);
            position: relative;
        }
        .nav-link:hover { color: var(--text); background: var(--border-light); }
        .nav-link.active { color: var(--accent); background: rgba(99,102,241,0.08); }
        
        /* Notification Dropdown */
        .notif-dropdown {
            position: relative;
            display: inline-block;
        }
        .notif-menu {
            position: absolute;
            top: 100%;
            right: 0;
            width: 320px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            display: none;
            z-index: 1001;
            padding: 16px 0;
            margin-top: 10px;
        }
        .notif-menu.open { display: block; }
        .notif-header {
            padding: 0 16px 12px;
            border-bottom: 1px solid var(--border-light);
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .notif-item {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            gap: 12px;
            text-decoration: none;
            color: var(--text);
            transition: var(--transition);
        }
        .notif-item:hover { background: var(--surface-dim); }
        .notif-item:last-child { border-bottom: none; }
        .notif-title { font-size: 0.85rem; font-weight: 600; margin-bottom: 2px; }
        .notif-msg { font-size: 0.78rem; color: var(--text-secondary); line-height: 1.4; }
        .notif-footer {
            padding: 12px 16px 0;
            text-align: center;
            border-top: 1px solid var(--border-light);
        }
        .notif-footer a {
            font-size: 0.85rem;
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }
        
        .nav-divider { width: 1px; height: 24px; background: var(--border); margin: 0 8px; }
        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }
        .btn-nav-primary {
            background: var(--accent);
            color: white;
        }
        .btn-nav-primary:hover {
            background: var(--accent-hover);
            box-shadow: 0 4px 12px var(--accent-glow);
        }
        .btn-nav-outline {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border);
        }
        .btn-nav-outline:hover { background: var(--surface-dim); color: var(--text); }
        .btn-nav-ghost {
            background: none;
            color: var(--text-secondary);
        }
        .btn-nav-ghost:hover { color: var(--danger); }

        /* Mobile hamburger */
        .nav-hamburger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            color: var(--text);
        }
        .nav-mobile {
            display: none;
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 16px;
        }
        .nav-mobile.open { display: block; }
        .nav-mobile a {
            display: block;
            padding: 10px 14px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
        }
        .nav-mobile a:hover { background: var(--border-light); color: var(--text); }
        @media(max-width: 768px) {
            .nav-links { display: none; }
            .nav-hamburger { display: block; }
        }

        /* ========== MAIN CONTAINER ========== */
        .container { max-width: 1200px; margin: 0 auto; padding: 32px 24px; }
        .container-wide { max-width: 1400px; margin: 0 auto; padding: 32px 24px; }

        /* ========== ALERTS ========== */
        .alert {
            padding: 14px 20px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* ========== BUTTONS ========== */
        .btn {
            padding: 10px 22px;
            border-radius: var(--radius);
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            font-family: inherit;
        }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: var(--accent-hover); box-shadow: 0 4px 12px var(--accent-glow); transform: translateY(-1px); }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: var(--success-hover); transform: translateY(-1px); }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: var(--danger-hover); }
        .btn-warning { background: var(--warning); color: white; }
        .btn-warning:hover { background: var(--warning-hover); }
        .btn-outline { background: transparent; color: var(--text); border: 1.5px solid var(--border); }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
        .btn-ghost { background: transparent; color: var(--text-secondary); }
        .btn-ghost:hover { background: var(--border-light); color: var(--text); }
        .btn-sm { padding: 6px 14px; font-size: 0.8rem; border-radius: 8px; }
        .btn-lg { padding: 14px 32px; font-size: 1rem; border-radius: var(--radius); }
        .btn-xl { padding: 16px 40px; font-size: 1.05rem; border-radius: var(--radius-lg); }
        .btn-icon { width: 36px; height: 36px; padding: 0; justify-content: center; border-radius: 8px; }

        /* ========== CARDS ========== */
        .card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            padding: 24px;
            margin-bottom: 20px;
            transition: var(--transition);
        }
        .card:hover { box-shadow: var(--shadow); }
        .card-elevated { box-shadow: var(--shadow-lg); border: none; }
        .card-glass {
            background: var(--surface-glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.5);
        }

        /* ========== FORMS ========== */
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
            font-size: 0.875rem;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            font-size: 0.95rem;
            outline: none;
            transition: var(--transition);
            background: var(--surface);
            font-family: inherit;
            color: var(--text);
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-glow);
        }
        .form-group input::placeholder, .form-group textarea::placeholder { color: var(--text-muted); }
        .error-msg { color: var(--danger); font-size: 0.82rem; margin-top: 6px; font-weight: 500; }

        /* ========== BADGES ========== */
        .badge-cat { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.02em; }
        .cat-touristique { background: #ede9fe; color: #6d28d9; }
        .cat-restaurant { background: #fff7ed; color: #c2410c; }
        .cat-hotel { background: #fdf4ff; color: #a21caf; }
        .cat-musee { background: #f5f3ff; color: #7c3aed; }
        .cat-loisir { background: #ecfdf5; color: #059669; }
        .cat-culturel { background: #ede9fe; color: #6d28d9; }
        .cat-sport { background: #ecfdf5; color: #059669; }
        .cat-detente { background: #fff7ed; color: #c2410c; }

        /* ========== FOOTER ========== */
        footer {
            background: var(--primary);
            color: rgba(255,255,255,0.7);
            padding: 48px 24px 32px;
            margin-top: 80px;
        }
        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
        }
        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.3rem;
            color: white;
            margin-bottom: 12px;
        }
        .footer-desc { font-size: 0.88rem; line-height: 1.6; max-width: 300px; }
        .footer-title { color: white; font-weight: 700; font-size: 0.9rem; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.05em; }
        .footer-links a { display: block; color: rgba(255,255,255,0.6); text-decoration: none; padding: 4px 0; font-size: 0.88rem; transition: var(--transition); }
        .footer-links a:hover { color: white; }
        .footer-bottom {
            max-width: 1200px;
            margin: 32px auto 0;
            padding-top: 24px;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            font-size: 0.82rem;
        }
        @media(max-width: 768px) { .footer-inner { grid-template-columns: 1fr; } }

        /* ========== UTILS ========== */
        .text-center { text-align: center; }
        .text-muted { color: var(--text-secondary); }
        .mt-2 { margin-top: 8px; }
        .mt-4 { margin-top: 16px; }
        .mt-6 { margin-top: 24px; }
        .mt-8 { margin-top: 32px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .mb-8 { margin-bottom: 32px; }
        .gap-4 { gap: 16px; }
        .flex { display: flex; }
        .flex-wrap { flex-wrap: wrap; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        @media(max-width:768px) { .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; } }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeInUp 0.5s ease forwards; }
        .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-3 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-4 { animation-delay: 0.4s; opacity: 0; }
    </style>
    @stack('styles')
</head>
<body>

<header class="navbar" id="navbar">
    <div class="navbar-inner">
        <a href="{{ route('home') }}" class="brand" style="display: flex; align-items: center; gap: 8px;">
            <svg viewBox="0 0 200 200" width="36" height="36" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));" xmlns="http://www.w3.org/2000/svg">
                <polygon points="100,10 128,75 198,75 142,120 163,188 100,147 37,188 58,120 2,75 72,75" fill="#8dfb3b" />
                <path d="M 65,115 L 100,70 L 135,115" stroke="#1f2937" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" fill="none" />
            </svg>
            <span style="font-family: 'Inter', sans-serif; font-weight: 900; letter-spacing: 0.05em; font-size: 1.45rem; color: #0f172a; text-transform: uppercase;">Safari</span>
        </a>

        <div class="nav-links">
            <!-- Language Switcher -->
            <div style="display: flex; gap: 8px; margin-right: 12px;">
                <a href="{{ route('lang.switch', 'fr') }}" class="nav-link {{ app()->getLocale() == 'fr' ? 'active' : '' }}" title="Français">FR</a>
                <a href="{{ route('lang.switch', 'ar') }}" class="nav-link {{ app()->getLocale() == 'ar' ? 'active' : '' }}" title="العربية">AR</a>
            </div>

            <!-- Public links -->
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('Home') }}</a>
            <a href="{{ route('community.index') }}" class="nav-link {{ request()->routeIs('community.*') ? 'active' : '' }}">{{ __('Inspirations') }}</a>
            <a href="{{ route('blog') }}" class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}">{{ __('Blog') }}</a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('Contact') }}</a>

            @auth
                <div class="nav-divider"></div>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                        <i data-lucide="settings" style="width:18px;height:18px;"></i>
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">{{ __('Dashboard') }}</a>
                    
                    <!-- Notification Dropdown -->
                    <div class="notif-dropdown">
                        @php $unreadCount = auth()->user()->notifications_custom()->nonLue()->count(); @endphp
                        <button class="nav-link" id="notif-toggle" style="background:none;border:none;cursor:pointer;">
                            <i data-lucide="bell" style="width:18px;height:18px;"></i>
                            @if($unreadCount > 0)
                                <span style="position:absolute;top:2px;right:4px;background:var(--danger);color:white;border-radius:50%;width:16px;height:16px;font-size:0.65rem;display:flex;align-items:center;justify-content:center;">{{ $unreadCount }}</span>
                            @endif
                        </button>
                        <div class="notif-menu" id="notif-menu">
                            <div class="notif-header">
                                <span>Notifications</span>
                                @if($unreadCount > 0)
                                    <span style="color:var(--text-muted);font-weight:400;font-size:0.75rem;">{{ $unreadCount }} nouvelles</span>
                                @endif
                            </div>
                            <div class="notif-list">
                                @php $latestNotifs = auth()->user()->notifications_custom()->latest()->limit(5)->get(); @endphp
                                @forelse($latestNotifs as $n)
                                    <a href="{{ route('notifications.index') }}" class="notif-item">
                                        <div style="background:var(--surface-dim);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i data-lucide="info" style="width:14px;height:14px;color:var(--accent);"></i>
                                        </div>
                                        <div>
                                            <div class="notif-title">{{ $n->titre }}</div>
                                            <div class="notif-msg">{{ Str::limit($n->message, 50) }}</div>
                                            <div style="font-size:0.7rem;color:var(--text-muted);margin-top:4px;">{{ $n->created_at->diffForHumans() }}</div>
                                        </div>
                                    </a>
                                @empty
                                    <div style="padding:24px;text-align:center;color:var(--text-muted);font-size:0.85rem;">Aucune notification</div>
                                @endforelse
                            </div>
                            <div class="notif-footer">
                                <a href="{{ route('notifications.index') }}">Voir tout</a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="nav-divider"></div>

                <a href="{{ route('voyage.create') }}" class="btn-nav btn-nav-primary">
                    <i data-lucide="plane" style="width:16px;height:16px;"></i> {{ __('Create a trip') }}
                </a>

                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-nav btn-nav-ghost" title="{{ __('Logout') }}">
                        deconnexion
                    </button>
                </form>
            @else
                <div class="nav-divider"></div>
                <a href="{{ route('login') }}" class="btn-nav btn-nav-outline">{{ __('Login') }}</a>
                <a href="{{ route('register') }}" class="btn-nav btn-nav-primary">{{ __('Register') }}</a>
            @endauth
        </div>

        <button class="nav-hamburger" onclick="document.getElementById('mobile-nav').classList.toggle('open')" aria-label="Menu">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
        </button>
    </div>

    <div class="nav-mobile" id="mobile-nav">
        <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="home" style="width:16px;height:16px;"></i> Accueil</a>
        <a href="{{ route('community.index') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="globe" style="width:16px;height:16px;"></i> Inspirations</a>
        <a href="{{ route('blog') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="edit-3" style="width:16px;height:16px;"></i> Blog</a>
        <a href="{{ route('contact') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="mail" style="width:16px;height:16px;"></i> Contact</a>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="settings" style="width:16px;height:16px;"></i> Admin Panel</a>
            @else
                <a href="{{ route('user.dashboard') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i> Dashboard</a>
                <a href="{{ route('voyage.index') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="briefcase" style="width:16px;height:16px;"></i> Mes voyages</a>
            @endif
            <a href="{{ route('voyage.create') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="plane" style="width:16px;height:16px;"></i> Nouveau voyage</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:none;border:none;cursor:pointer;padding:10px 14px;color:var(--text-secondary);font-size:0.9rem;font-family:inherit;width:100%;text-align:left;display:flex;align-items:center;gap:8px;"><i data-lucide="log-out" style="width:16px;height:16px;"></i> Déconnexion</button>
            </form>
        @else
            <a href="{{ route('login') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="log-in" style="width:16px;height:16px;"></i> Connexion</a>
            <a href="{{ route('register') }}" style="display:flex;align-items:center;gap:8px;"><i data-lucide="user-plus" style="width:16px;height:16px;"></i> S'inscrire</a>
        @endauth
    </div>
</header>

<main>
    <div class="{{ request()->is('/') || request()->routeIs('home') ? '' : 'container' }}">
        @if(session('success') && !request()->is('/'))
            <div class="alert alert-success" style="max-width:1200px; margin:20px auto;"><i data-lucide="check-circle" style="width:18px;height:18px;"></i> {{ session('success') }}</div>
        @endif
        @if(session('error') && !request()->is('/'))
            <div class="alert alert-error" style="max-width:1200px; margin:20px auto;"><i data-lucide="x-circle" style="width:18px;height:18px;"></i> {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</main>

<footer>
    <div class="footer-inner">
        <div>
            <div class="footer-brand" style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                <svg viewBox="0 0 200 200" width="30" height="30" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="100,10 128,75 198,75 142,120 163,188 100,147 37,188 58,120 2,75 72,75" fill="#8dfb3b" />
                    <path d="M 65,115 L 100,70 L 135,115" stroke="#1f2937" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                </svg>
                <span style="font-family: 'Inter', sans-serif; font-weight: 900; letter-spacing: 0.05em; font-size: 1.25rem; color: white; text-transform: uppercase;">Safari</span>
            </div>
            <p class="footer-desc">Planifiez vos aventures inoubliables. Des itinéraires sur mesure, des expériences uniques et une assistance complète pour explorer le monde.</p>
        </div>
        <div>
            <div class="footer-title">Explorer</div>
            <div class="footer-links">
                <a href="{{ route('home') }}">Accueil</a>
                <a href="{{ route('community.index') }}">Inspirations</a>
                <a href="{{ route('blog') }}">Blog</a>
            </div>
        </div>
        <div>
            <div class="footer-title">Liens utiles</div>
            <div class="footer-links">
                <a href="{{ route('contact') }}">Contact</a>
                @auth
                    <a href="{{ route('voyage.create') }}">Planifier un voyage</a>
                @endauth
            </div>
        </div>
        <div>
            <div class="footer-title">Suivez-nous</div>
            <div class="footer-links">
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
                <a href="#">Facebook</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        © {{ date('Y') }} Safari — Smart Travel Planner. Tous droits réservés.
    </div>
</footer>

@stack('scripts')
<script>
    lucide.createIcons();
    
    // Notification Dropdown Toggle
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('notif-toggle');
        const menu = document.getElementById('notif-menu');
        
        if (toggle && menu) {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                menu.classList.toggle('open');
            });
            
            document.addEventListener('click', function() {
                menu.classList.remove('open');
            });
            
            menu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    });
</script>
</body>
</html>