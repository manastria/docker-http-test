<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connexion HTTP/HTTPS - BTS SIO</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2em;
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
            border-radius: 8px;
        }
        
        .info-box h2 {
            color: #667eea;
            font-size: 1.2em;
            margin-bottom: 10px;
        }
        
        .info-box p {
            color: #555;
            font-size: 1.1em;
            margin: 8px 0;
        }
        
        .protocol {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .protocol.http {
            background: #ffc107;
            color: #333;
        }
        
        .protocol.https {
            background: #28a745;
            color: white;
        }
        
        .time-display {
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #777;
            font-size: 0.9em;
        }
        
        .success {
            color: #28a745;
            font-size: 3em;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success">✓</div>
        <h1>Connexion Réussie !</h1>
        
        <div class="info-box">
            <h2>📡 Protocole</h2>
            <p>
                <span class="protocol" id="protocol">Chargement...</span>
            </p>
        </div>
        
        <div class="info-box">
            <h2>🖥️ Hostname du serveur</h2>
            <p><strong><?php echo getenv('HOST_HOSTNAME') ?: gethostname(); ?></strong></p>
        </div>
        
        <div class="info-box">
            <h2>🕐 Heure de chargement</h2>
            <div class="time-display" id="time">--:--:--</div>
            <p style="color: #777; font-size: 0.9em;">Appuyez sur F5 pour rafraîchir</p>
        </div>
        
        <div class="footer">
            <p>🎓 BTS SIO - Travaux Pratiques Réseau</p>
            <p>Serveur de test HTTP/HTTPS</p>
        </div>
    </div>
    
    <script>
        // Détecter le protocole utilisé
        function detectProtocol() {
            const protocol = window.location.protocol;
            const protocolElement = document.getElementById('protocol');
            
            if (protocol === 'https:') {
                protocolElement.textContent = 'HTTPS (Sécurisé)';
                protocolElement.className = 'protocol https';
            } else {
                protocolElement.textContent = 'HTTP (Non sécurisé)';
                protocolElement.className = 'protocol http';
            }
        }
        
        // Afficher l'heure de chargement (statique)
        function displayLoadTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('fr-FR');
            document.getElementById('time').textContent = timeString;
        }
        
        // Initialisation au chargement
        detectProtocol();
        displayLoadTime();
    </script>
</body>
</html>
