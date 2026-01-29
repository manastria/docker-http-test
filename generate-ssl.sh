#!/bin/bash

# Script de génération de certificats SSL auto-signés pour le serveur de test
# BTS SIO - Travaux Pratiques

echo "🔐 Génération des certificats SSL auto-signés..."
echo ""

# Créer le dossier ssl s'il n'existe pas
mkdir -p ssl

# Générer la clé privée et le certificat
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout ssl/server.key \
    -out ssl/server.crt \
    -subj "/C=FR/ST=France/L=Paris/O=BTS SIO/OU=Travaux Pratiques/CN=localhost" \
    -addext "subjectAltName=DNS:localhost,DNS:*.localhost,IP:127.0.0.1"

# Vérifier la création
if [ -f ssl/server.key ] && [ -f ssl/server.crt ]; then
    echo ""
    echo "✅ Certificats générés avec succès !"
    echo ""
    echo "📁 Fichiers créés :"
    echo "   - ssl/server.key (clé privée)"
    echo "   - ssl/server.crt (certificat)"
    echo ""
    echo "⚠️  Note : Ces certificats sont auto-signés."
    echo "   Les navigateurs afficheront un avertissement de sécurité."
    echo "   C'est normal pour un environnement de test !"
    echo ""
else
    echo ""
    echo "❌ Erreur lors de la génération des certificats"
    exit 1
fi
