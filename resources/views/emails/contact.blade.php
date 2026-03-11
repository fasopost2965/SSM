<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nouvelle demande — SSM</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { background: #0D1B2E; font-family: 'Arial', sans-serif; padding: 20px; }
    .wrapper { max-width: 620px; margin: 0 auto; }
    
    /* Header */
    .header {
      background: linear-gradient(135deg, #0D1B2E 0%, #162942 100%);
      border-top: 4px solid #F58220;
      border-radius: 12px 12px 0 0;
      padding: 35px 40px;
      text-align: center;
    }
    .logo { max-width: 150px; height: auto; }
    .header-subtitle {
      color: #F58220;
      font-size: 11px;
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-top: 12px;
    }

    /* Body */
    .body {
      background: #ffffff;
      padding: 40px;
    }

    .greeting {
      color: #0D1B2E;
      font-size: 22px;
      font-weight: 700;
      margin-bottom: 10px;
    }
    .intro {
      color: #555;
      font-size: 14px;
      line-height: 1.7;
      margin-bottom: 30px;
      border-left: 3px solid #F58220;
      padding-left: 15px;
    }

    /* Info Grid */
    .section-title {
      font-size: 11px;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: #F58220;
      margin-bottom: 15px;
      padding-bottom: 8px;
      border-bottom: 1px solid #eee;
    }

    .info-row {
      display: flex;
      margin-bottom: 12px;
      font-size: 14px;
    }
    .info-label {
      width: 140px;
      flex-shrink: 0;
      color: #888;
      font-weight: 600;
    }
    .info-value {
      color: #0D1B2E;
      font-weight: 500;
    }

    /* Message Box */
    .message-box {
      background: #f8f9fa;
      border-left: 4px solid #F58220;
      border-radius: 0 8px 8px 0;
      padding: 20px;
      margin-top: 20px;
    }
    .message-text {
      color: #333;
      font-size: 14px;
      line-height: 1.8;
      white-space: pre-wrap;
    }

    /* CTA */
    .cta-section {
      text-align: center;
      margin-top: 35px;
    }
    .btn-reply {
      display: inline-block;
      background: #F58220;
      color: white;
      padding: 14px 35px;
      border-radius: 4px;
      text-decoration: none;
      font-weight: 700;
      font-size: 13px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
    }

    /* Footer */
    .footer {
      background: #0D1B2E;
      border-radius: 0 0 12px 12px;
      padding: 25px 40px;
      text-align: center;
    }
    .footer-text {
      color: #556;
      font-size: 11px;
      line-height: 1.8;
    }
    .footer-text a { color: #F58220; text-decoration: none; }
    .footer-divider {
      border: none;
      border-top: 1px solid #1e2d45;
      margin: 15px 0;
    }
    .footer-brand {
      color: #F58220;
      font-weight: 700;
      font-size: 13px;
      letter-spacing: 1px;
    }
  </style>
</head>
<body>
  <div class="wrapper">

    <!-- HEADER -->
    <div class="header">
      <img src="{{ asset('images/logo-new-SSM.png') }}" alt="SSM Logo" class="logo">
      <div class="header-subtitle">Nouvelle Demande de Contact</div>
    </div>

    <!-- BODY -->
    <div class="body">
      <div class="greeting">📬 Nouvelle demande reçue</div>
      <p class="intro">
        Une nouvelle demande de contact a été soumise via le site web de Sore Sports Management.
        Voici les informations transmises par le visiteur.
      </p>

      <!-- CONTACT INFO -->
      <div class="section-title">Informations du contact</div>

      <div class="info-row">
        <span class="info-label">Nom complet</span>
        <span class="info-value">{{ $formData['first_name'] }} {{ $formData['last_name'] }}</span>
      </div>
      <div class="info-row">
        <span class="info-label">Email</span>
        <span class="info-value"><a href="mailto:{{ $formData['email'] }}" style="color:#F58220;">{{ $formData['email'] }}</a></span>
      </div>
      @if(!empty($formData['phone']))
      <div class="info-row">
        <span class="info-label">Téléphone</span>
        <span class="info-value">{{ $formData['phone'] }}</span>
      </div>
      @endif
      <div class="info-row">
        <span class="info-label">Service demandé</span>
        <span class="info-value" style="color:#F58220; font-weight:700;">{{ $formData['subject_label'] }}</span>
      </div>

      <!-- MESSAGE -->
      <div style="margin-top: 25px;">
        <div class="section-title">Message</div>
        <div class="message-box">
          <div class="message-text">{{ $formData['message'] }}</div>
        </div>
      </div>

      <!-- CTA -->
      <div class="cta-section">
        <a href="mailto:{{ $formData['email'] }}" class="btn-reply">
          ↩ Répondre à {{ $formData['first_name'] }}
        </a>
      </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
      <div class="footer-brand">SORE SPORTS MANAGEMENT</div>
      <hr class="footer-divider">
      <div class="footer-text">
        Demande soumise le {{ $formData['submitted_at'] }}<br>
        Rue Laval, Chicoutimi, Québec G7J 1Y2, Canada<br>
        <a href="tel:+14383996772">+1 (438) 399-6772</a> · 
        <a href="mailto:contact@sore-sports.com">contact@sore-sports.com</a>
      </div>
      <hr class="footer-divider">
      <div class="footer-text" style="color:#334;">
        Cet email a été envoyé automatiquement. Ne pas répondre directement à cet email.<br>
        © 2025 Sore Sports Management — NEQ 2278700119
      </div>
    </div>

  </div>
</body>
</html>
