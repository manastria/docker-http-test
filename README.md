# Serveur de Test HTTP/HTTPS - BTS SIO

Serveur web simple pour les travaux pratiques réseau, affichant une page de test avec hostname et heure en temps réel.

## 🎯 Objectif pédagogique

Permet aux étudiants de :
- Tester les connexions HTTP et HTTPS
- Observer la différence entre protocoles sécurisés et non sécurisés
- Vérifier la résolution de noms d'hôtes
- Comprendre les certificats SSL auto-signés
- Manipuler des conteneurs Docker

## 📋 Prérequis

- Docker installé
- Docker Compose installé
- Ports 8080 (HTTP) et 8443 (HTTPS) disponibles

## 🚀 Installation et démarrage

### 1. Initialisation (génération SSL + hostname)

```bash
./init.sh
```

Cette commande :
- Récupère le hostname de la machine hôte (avec `hostname --fqdn`)
- Crée le fichier `.env` avec le hostname
- Génère des certificats SSL auto-signés valides 365 jours dans le dossier `ssl/`

### 2. Démarrer le serveur

```bash
docker-compose up -d
```

**Note** : Au premier lancement, Docker va construire l'image (nginx + PHP), cela peut prendre quelques minutes.

### 3. Vérifier que le serveur fonctionne

```bash
docker-compose ps
```

Vous devriez voir le conteneur `test-web-server` en status "Up".

## 🌐 Accès au serveur

### HTTP (non sécurisé)
- URL : http://localhost:8080
- Commande de test : `curl http://localhost:8080`

### HTTPS (sécurisé)
- URL : https://localhost:8443
- Commande de test : `curl -k https://localhost:8443`

**Note** : Le flag `-k` avec curl permet d'ignorer l'avertissement sur le certificat auto-signé.

## 📊 Informations affichées

La page web affiche :
- ✅ Un indicateur de connexion réussie
- 🔒 Le protocole utilisé (HTTP ou HTTPS)
- 🖥️ Le hostname de la machine hôte (passé via variable d'environnement)
- 🕐 L'heure de chargement de la page (statique, se met à jour au F5)

## 🧪 Exercices pratiques pour les étudiants

### Exercice 1 : Test avec curl
```bash
# Test HTTP
curl -i http://localhost:8080

# Test HTTPS (accepter certificat auto-signé)
curl -ik https://localhost:8443

# Voir uniquement les headers
curl -I http://localhost:8080
```

### Exercice 2 : Test avec navigateur
1. Ouvrir http://localhost:8080 → Connexion directe
2. Ouvrir https://localhost:8443 → Avertissement de sécurité
3. Observer les différences dans la barre d'adresse

### Exercice 3 : Analyse réseau
```bash
# Voir les logs du serveur
docker-compose logs -f

# Inspecter le conteneur
docker inspect test-web-server

# Voir les processus
docker-compose exec webserver ps aux
```

### Exercice 4 : Test depuis une autre machine
Si Docker est sur une VM ou un serveur :
```bash
# Remplacer <IP_SERVEUR> par l'IP de la machine Docker
curl http://<IP_SERVEUR>:8080
curl -k https://<IP_SERVEUR>:8443
```

## 🛠️ Commandes utiles

### Arrêter le serveur
```bash
docker-compose down
```

### Redémarrer le serveur
```bash
docker-compose restart
```

### Voir les logs en temps réel
```bash
docker-compose logs -f webserver
```

### Reconstruire après modification
```bash
docker-compose down
docker-compose up -d
```

### Accéder au shell du conteneur
```bash
docker-compose exec webserver sh
```

## 📁 Structure des fichiers

```
.
├── docker-compose.yml      # Configuration Docker Compose
├── Dockerfile             # Image personnalisée nginx + PHP
├── nginx.conf             # Configuration Nginx
├── index.php              # Page web affichée
├── init.sh                # Script d'initialisation (SSL + hostname)
├── .env                   # Variables d'environnement (généré par init.sh)
├── ssl/                   # Certificats (générés par init.sh)
│   ├── server.crt        # Certificat SSL
│   └── server.key        # Clé privée
└── README.md             # Ce fichier
```

## 🔒 À propos des certificats auto-signés

Les certificats générés sont **auto-signés**, ce qui signifie :
- ✅ Ils chiffrent la connexion (HTTPS fonctionne)
- ⚠️ Ils ne sont pas validés par une autorité de certification
- 🔔 Les navigateurs afficheront un avertissement

**C'est normal et attendu pour un environnement de test !**

Les étudiants doivent comprendre que :
- En production, on utilise des certificats signés (Let's Encrypt, etc.)
- L'avertissement protège contre les attaques MITM
- Il faut ignorer l'avertissement uniquement en test

## 🎓 Points pédagogiques à aborder

1. **Différence HTTP vs HTTPS** : Chiffrement, confidentialité, authentification
2. **Certificats SSL/TLS** : Rôle, chaîne de confiance, autorités de certification
3. **Ports réseau** : Convention (80 pour HTTP, 443 pour HTTPS)
4. **DNS et hostname** : Résolution de noms, FQDN
5. **Headers HTTP** : Observer avec curl -i
6. **Conteneurisation** : Isolation, reproductibilité
7. **Variables d'environnement** : Passage d'informations du host au conteneur

### 💡 Point technique : Hostname hôte vs conteneur

Le script `init.sh` récupère le hostname de la machine hôte et le passe au conteneur Docker via une variable d'environnement. C'est un bon exemple pour montrer aux étudiants :
- La différence entre l'isolation du conteneur et l'accès aux infos de l'hôte
- Comment transmettre des données de configuration
- L'utilisation de fichiers `.env` pour la configuration

Sans cette astuce, `gethostname()` dans le conteneur renverrait l'ID du conteneur Docker (ex: `a1b2c3d4e5f6`), pas le hostname de la machine physique ou virtuelle.

## 🐛 Dépannage

### Fichier .env manquant
```bash
# Si vous avez oublié de lancer init.sh
./init.sh
```

### Le port est déjà utilisé
```bash
# Vérifier quel processus utilise le port
sudo lsof -i :8080
sudo lsof -i :8443

# Modifier les ports dans docker-compose.yml
# Exemple : "8081:80" au lieu de "8080:80"
```

### Certificats non générés
```bash
# S'assurer qu'OpenSSL est installé
openssl version

# Régénérer les certificats
rm -rf ssl/
./generate-ssl.sh
```

### Le conteneur ne démarre pas
```bash
# Voir les logs d'erreur
docker-compose logs webserver

# Vérifier la syntaxe nginx
docker-compose exec webserver nginx -t
```

## 📝 Licence

Ce projet est destiné à un usage pédagogique dans le cadre du BTS SIO.

## 👨‍🏫 Auteur

Support pédagogique pour les travaux pratiques de BTS SIO.
