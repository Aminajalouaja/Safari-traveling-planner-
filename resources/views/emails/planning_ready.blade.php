<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre programme est prêt !</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .wrapper {
            width: 100%;
            background-color: #f8fafc;
            padding: 40px 20px;
            box-sizing: border-box;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 40px 32px;
            text-align: center;
            border-bottom: 4px solid #8dfb3b;
        }
        .brand-name {
            color: #ffffff;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-top: 12px;
        }
        .content {
            padding: 40px 32px;
            line-height: 1.6;
        }
        h1 {
            font-size: 24px;
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 16px;
            font-weight: 700;
        }
        p {
            font-size: 16px;
            color: #475569;
            margin-bottom: 24px;
        }
        .btn-container {
            text-align: center;
            margin: 32px 0;
        }
        .btn {
            background-color: #8dfb3b;
            color: #0f172a !important;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(141, 251, 59, 0.25);
            transition: all 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(141, 251, 59, 0.4);
        }
        .details-card {
            background-color: #f8fafc;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 32px;
            border: 1px solid #f1f5f9;
        }
        .details-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
        }
        .details-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .details-row:last-child {
            margin-bottom: 0;
        }
        .details-label {
            color: #64748b;
            font-weight: 500;
        }
        .details-value {
            color: #0f172a;
            font-weight: 600;
        }
        .footer {
            background-color: #0f172a;
            color: #94a3b8;
            padding: 32px;
            text-align: center;
            font-size: 13px;
            border-top: 1px solid #1e293b;
        }
        .footer p {
            color: #94a3b8;
            margin: 4px 0;
            font-size: 13px;
        }
        .footer a {
            color: #8dfb3b;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <svg viewBox="0 0 200 200" width="60" height="60" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="100,10 128,75 198,75 142,120 163,188 100,147 37,188 58,120 2,75 72,75" fill="#8dfb3b" />
                    <path d="M 65,115 L 100,70 L 135,115" stroke="#1f2937" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                </svg>
                <div class="brand-name">Safari</div>
            </div>
            <div class="content">
                <h1>Bonjour {{ $user->name }},</h1>
                <p>Bonne nouvelle ! Notre planificateur intelligent a terminé la conception de votre itinéraire personnalisé pour votre voyage à <strong>{{ $voyage->destination }}</strong>.</p>
                
                <div class="details-card">
                    <div class="details-title">Récapitulatif du Voyage</div>
                    <div class="details-row">
                        <span class="details-label">Destination :</span>
                        <span class="details-value">{{ $voyage->destination }}</span>
                    </div>
                    <div class="details-row">
                        <span class="details-label">Durée :</span>
                        <span class="details-value">{{ $voyage->nombre_jours }} jours</span>
                    </div>
                    <div class="details-row">
                        <span class="details-label">Budget alloué :</span>
                        <span class="details-value">{{ number_format($voyage->budget, 0, ',', ' ') }} €</span>
                    </div>
                    <div class="details-row">
                        <span class="details-label">Type de voyage :</span>
                        <span class="details-value" style="text-transform: capitalize;">{{ $voyage->type_voyage }}</span>
                    </div>
                    @if($voyage->date_debut)
                    <div class="details-row">
                        <span class="details-label">Dates du séjour :</span>
                        <span class="details-value">Du {{ $voyage->date_debut->format('d/m/Y') }} au {{ $voyage->date_fin->format('d/m/Y') }}</span>
                    </div>
                    @endif
                </div>

                <p>Nous avons réparti au mieux les lieux d'intérêt et les activités sélectionnés pour rendre chaque journée inoubliable et fluide.</p>

                <div class="btn-container">
                    <a href="{{ route('voyage.show', $voyage->id) }}" class="btn">Découvrir mon programme</a>
                </div>
                
                <p style="margin-bottom: 0;">Vous pouvez modifier cet itinéraire à tout moment (ajouter des lieux, réorganiser les journées, changer les créneaux) directement depuis votre tableau de bord.</p>
            </div>
            <div class="footer">
                <p>© {{ date('Y') }} Safari — Smart Travel Planner. Tous droits réservés.</p>
                <p>Besoin d'aide ? <a href="{{ route('contact') }}">Contactez notre support</a></p>
            </div>
        </div>
    </div>
</body>
</html>
