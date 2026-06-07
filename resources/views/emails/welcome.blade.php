<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur Safari !</title>
    <style>
        /* ── Reset ─────────────────────────────────────────── */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto,
                         Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Outer wrapper ──────────────────────────────────── */
        .wrapper {
            width: 100%;
            background-color: #f8fafc;
            padding: 40px 20px;
            box-sizing: border-box;
        }

        /* ── Email card ─────────────────────────────────────── */
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }

        /* ── Header: dark navy with green accent bar ────────── */
        .header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 44px 32px 36px;
            text-align: center;
            border-bottom: 4px solid #8dfb3b;
        }
        .brand-name {
            color: #ffffff;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-top: 14px;
            margin-bottom: 0;
        }
        .brand-tagline {
            color: #94a3b8;
            font-size: 13px;
            letter-spacing: 0.05em;
            margin-top: 4px;
        }

        /* ── Body content ───────────────────────────────────── */
        .content {
            padding: 44px 36px 36px;
            line-height: 1.7;
        }
        h1 {
            font-size: 26px;
            color: #0f172a;
            margin: 0 0 12px 0;
            font-weight: 700;
        }
        .subtitle {
            font-size: 16px;
            color: #475569;
            margin: 0 0 28px 0;
        }
        p {
            font-size: 15px;
            color: #475569;
            margin: 0 0 20px 0;
        }
        .highlight {
            color: #0f172a;
            font-weight: 700;
        }

        /* ── Divider ────────────────────────────────────────── */
        .divider {
            border: none;
            border-top: 1px solid #f1f5f9;
            margin: 28px 0;
        }

        /* ── Feature cards ──────────────────────────────────── */
        .features-grid {
            background-color: #f8fafc;
            border-radius: 16px;
            padding: 24px 28px;
            margin: 0 0 32px 0;
            border: 1px solid #e2e8f0;
        }
        .features-title {
            font-size: 13px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin: 0 0 16px 0;
        }
        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 16px;
        }
        .feature-item:last-child {
            margin-bottom: 0;
        }
        .feature-icon {
            font-size: 20px;
            margin-right: 14px;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .feature-text {
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
        }
        .feature-text strong {
            color: #0f172a;
            display: block;
            margin-bottom: 2px;
        }

        /* ── CTA Button ─────────────────────────────────────── */
        .btn-container {
            text-align: center;
            margin: 32px 0;
        }
        .btn {
            background-color: #0f172a;
            color: #ffffff !important;
            padding: 15px 36px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            font-size: 15px;
            letter-spacing: 0.02em;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2);
        }

        /* ── Account info box ───────────────────────────────── */
        .info-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
        }
        .info-box p {
            margin: 0;
            font-size: 14px;
            color: #166534;
        }
        .info-box strong {
            color: #14532d;
        }

        /* ── Footer ─────────────────────────────────────────── */
        .footer {
            background-color: #0f172a;
            padding: 28px 32px;
            text-align: center;
            border-top: 1px solid #1e293b;
        }
        .footer p {
            color: #64748b;
            margin: 4px 0;
            font-size: 12px;
        }
        .footer a {
            color: #8dfb3b;
            text-decoration: none;
            font-weight: 600;
        }
        .footer .social-row {
            margin-top: 14px;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container">

        {{-- ── HEADER ─────────────────────────────────────────── --}}
        <div class="header">
            {{-- Safari star logo (SVG inline for email compatibility) --}}
            <svg viewBox="0 0 200 200" width="64" height="64"
                 style="filter: drop-shadow(0 2px 8px rgba(0,0,0,0.2));"
                 xmlns="http://www.w3.org/2000/svg">
                <polygon
                    points="100,10 128,75 198,75 142,120 163,188 100,147 37,188 58,120 2,75 72,75"
                    fill="#8dfb3b" />
                <path d="M 65,115 L 100,70 L 135,115"
                      stroke="#1f2937" stroke-width="16"
                      stroke-linecap="round" stroke-linejoin="round" fill="none" />
            </svg>
            <div class="brand-name">Safari</div>
            <div class="brand-tagline">Smart Travel Planner</div>
        </div>

        {{-- ── BODY CONTENT ───────────────────────────────────── --}}
        <div class="content">

            {{-- Greeting --}}
            <h1>Bonjour {{ $user->name }} 👋</h1>
            <p class="subtitle">
                Votre compte <span class="highlight">Safari</span> est officiellement créé —
                bienvenue dans la communauté des voyageurs malins !
            </p>

            {{-- Account confirmation box --}}
            <div class="info-box">
                <p>✅ <strong>Compte activé :</strong> {{ $user->email }}</p>
            </div>

            <p>
                Safari est votre planificateur de voyage intelligent. Que vous rêviez d'une
                aventure sauvage, de découvertes culturelles ou d'instants de détente absolue,
                nous concevons l'itinéraire sur mesure parfait pour vous.
            </p>

            <hr class="divider">

            {{-- Feature highlights --}}
            <div class="features-grid">
                <p class="features-title">Ce que vous pouvez faire dès maintenant</p>

                <div class="feature-item">
                    <span class="feature-icon">🗺️</span>
                    <span class="feature-text">
                        <strong>Créer un voyage</strong>
                        Choisissez votre destination, vos dates et votre budget — générez
                        un programme complet jour par jour en un clic.
                    </span>
                </div>

                <div class="feature-item">
                    <span class="feature-icon">📍</span>
                    <span class="feature-text">
                        <strong>Explorer des lieux et activités</strong>
                        Parcourez des centaines de sites touristiques, musées, restaurants
                        et expériences filtrés par ville et par budget.
                    </span>
                </div>

                <div class="feature-item">
                    <span class="feature-icon">☀️</span>
                    <span class="feature-text">
                        <strong>Consulter la météo simulée</strong>
                        Visualisez les prévisions météo jour par jour pour mieux
                        organiser vos visites.
                    </span>
                </div>

                <div class="feature-item">
                    <span class="feature-icon">👥</span>
                    <span class="feature-text">
                        <strong>Partager et s'inspirer</strong>
                        Publiez vos itinéraires dans le feed communautaire et
                        découvrez les voyages des autres membres.
                    </span>
                </div>
            </div>

            {{-- CTA button --}}
            <div class="btn-container">
                <a href="{{ route('voyage.create') }}" class="btn">
                    ✈️ &nbsp; Créer mon premier voyage
                </a>
            </div>

            <p style="margin-bottom: 0; font-size: 14px; color: #94a3b8; text-align: center;">
                Prêt à explorer le monde ? On vous attend. 🌍
            </p>

        </div>

        {{-- ── FOOTER ─────────────────────────────────────────── --}}
        <div class="footer">
            <p>© {{ date('Y') }} <strong style="color:#cbd5e1;">Safari</strong> — Smart Travel Planner. Tous droits réservés.</p>
            <p style="margin-top: 8px;">
                Besoin d'aide ?
                <a href="{{ route('contact') }}">Contactez notre support</a>
                &nbsp;·&nbsp;
                <a href="{{ route('home') }}">Visiter le site</a>
            </p>
            <p style="margin-top: 12px; font-size: 11px; color: #334155;">
                Vous recevez cet email car vous venez de créer un compte sur Safari.<br>
                Si ce n'est pas vous, ignorez simplement ce message.
            </p>
        </div>

    </div>
</div>
</body>
</html>