#!/bin/bash

# Script d'initialisation pour le serveur de test HTTP/HTTPS
# BTS SIO - Travaux Pratiques

echo "🚀 Initialisation du serveur de test..."
echo ""

# 1. Récupérer le hostname de la machine hôte
echo "📋 Récupération du hostname de la machine hôte..."
HOST_FQDN=$(hostname --fqdn 2>/dev/null || hostname)
echo "   Hostname détecté : $HOST_FQDN"

# Créer le fichier .env
cat > .env << EOF
# Hostname de la machine hôte
HOST_HOSTNAME=$HOST_FQDN
EOF

echo "   ✅ Fichier .env créé"
echo ""

# 2. Générer les certificats SSL
echo "🔐 Génération des certificats SSL auto-signés..."

# Créer le dossier ssl s'il n'existe pas
mkdir -p ssl

# Générer la clé privée et le certificat
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout ssl/server.key \
    -out ssl/server.crt \
    -subj "/C=FR/ST=France/L=Paris/O=BTS SIO/OU=Travaux Pratiques/CN=localhost" \
    -addext "subjectAltName=DNS:localhost,DNS:*.localhost,IP:127.0.0.1" \
    2>/dev/null

# Vérifier la création
if [ -f ssl/server.key ] && [ -f ssl/server.crt ]; then
    echo "   ✅ Certificats générés avec succès !"
else
    echo ""
    echo "❌ Erreur lors de la génération des certificats"
    exit 1
fi

echo ""
echo "✅ Initialisation terminée !"
echo ""
echo "📝 Résumé :"
echo "   - Hostname de l'hôte : $HOST_FQDN"
echo "   - Certificats SSL créés dans ssl/"
echo ""
echo "🚀 Vous pouvez maintenant lancer le serveur avec :"
echo "   docker-compose up -d"
echo ""

