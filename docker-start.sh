#!/bin/bash

echo "🐳 Démarrage de Mon Miam Miam avec Docker..."
echo ""

# Vérifier si Docker est installé
if ! command -v docker &> /dev/null; then
    echo "❌ Docker n'est pas installé. Veuillez installer Docker Desktop."
    exit 1
fi

# Vérifier si Docker Compose est installé
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose n'est pas installé."
    exit 1
fi

# Créer le fichier .env s'il n'existe pas
if [ ! -f .env ]; then
    echo "📝 Création du fichier .env depuis .env.example..."
    cp .env.example .env
    echo "✅ Fichier .env créé"
else
    echo "✅ Fichier .env existe déjà"
fi

# Construire et démarrer les conteneurs
echo ""
echo "🏗️  Construction et démarrage des conteneurs Docker..."
docker-compose up -d --build

# Attendre que PostgreSQL soit prêt
echo ""
echo "⏳ Attente que PostgreSQL soit prêt..."
sleep 5

# Exécuter les migrations
echo ""
echo "📊 Exécution des migrations de la base de données..."
docker-compose exec -T backend php artisan migrate --force

# Générer la clé d'application si nécessaire
echo ""
echo "🔑 Vérification de la clé d'application..."
docker-compose exec -T backend php artisan key:generate --force

# Afficher le statut
echo ""
echo "✅ Application démarrée avec succès !"
echo ""
echo "🌐 Accédez à l'application :"
echo "   Frontend : http://localhost:5173"
echo "   Backend  : http://localhost:8000/api"
echo ""
echo "📝 Commandes utiles :"
echo "   Voir les logs    : docker-compose logs -f"
echo "   Arrêter          : docker-compose down"
echo "   Redémarrer       : docker-compose restart"
echo ""

