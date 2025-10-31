# 🐳 Guide Docker pour Mon Miam Miam

Ce guide explique comment utiliser Docker pour partager le projet avec vos collaborateurs sans qu'ils aient besoin d'installer manuellement PHP, Node.js, PostgreSQL, etc.

## 📋 Prérequis

- **Docker Desktop** installé sur votre machine (et celle de vos collaborateurs)
  - Windows/Mac : [Docker Desktop](https://www.docker.com/products/docker-desktop)
  - Linux : [Docker Engine](https://docs.docker.com/engine/install/)

## 🚀 Démarrage rapide

### 1. Pour vous (première fois)

```bash
# Cloner ou copier le projet (s'il n'est pas déjà local)
# Assurez-vous d'être dans le répertoire racine du projet

# Copier le fichier .env.example vers .env (si nécessaire)
cp .env.example .env

# Construire et démarrer tous les conteneurs
docker-compose up -d --build

# Exécuter les migrations de la base de données
docker-compose exec backend php artisan migrate

# (Optionnel) Exécuter les seeders pour avoir des données de test
docker-compose exec backend php artisan db:seed
```

### 2. Pour vos collaborateurs

```bash
# Cloner ou copier le projet depuis votre dépôt
git clone <votre-repo>
cd mon-miam-miam-api

# Copier le fichier .env.example vers .env
cp .env.example .env

# Construire et démarrer tous les conteneurs
docker-compose up -d --build

# Exécuter les migrations
docker-compose exec backend php artisan migrate

# C'est tout ! 🎉
```

## 🌐 Accéder à l'application

Une fois les conteneurs démarrés :

- **Frontend React** : http://localhost:5173
- **Backend API Laravel** : http://localhost:8000/api
- **Base de données PostgreSQL** : `localhost:5432`

## 📝 Commandes utiles

### Gestion des conteneurs

```bash
# Démarrer tous les conteneurs
docker-compose up -d

# Arrêter tous les conteneurs
docker-compose down

# Voir les logs
docker-compose logs -f

# Voir les logs d'un service spécifique
docker-compose logs -f backend
docker-compose logs -f frontend
```

### Commandes Laravel (dans le conteneur backend)

```bash
# Exécuter une commande artisan
docker-compose exec backend php artisan <commande>

# Exemples :
docker-compose exec backend php artisan migrate
docker-compose exec backend php artisan db:seed
docker-compose exec backend php artisan cache:clear
docker-compose exec backend php artisan config:cache
docker-compose exec backend php artisan key:generate
```

### Commandes Composer

```bash
# Installer une nouvelle dépendance PHP
docker-compose exec backend composer require <package>

# Mettre à jour les dépendances
docker-compose exec backend composer update
```

### Commandes NPM (dans le conteneur frontend)

```bash
# Installer une nouvelle dépendance
docker-compose exec frontend npm install <package>

# Mettre à jour les dépendances
docker-compose exec frontend npm update
```

### Accéder aux shells des conteneurs

```bash
# Accéder au shell du backend (PHP)
docker-compose exec backend bash

# Accéder au shell du frontend (Node)
docker-compose exec frontend sh
```

### Base de données

```bash
# Accéder à PostgreSQL
docker-compose exec postgres psql -U postgres -d mon_miam_miam

# Créer un dump de la base de données
docker-compose exec postgres pg_dump -U postgres mon_miam_miam > backup.sql

# Restaurer un dump
docker-compose exec -T postgres psql -U postgres -d mon_miam_miam < backup.sql
```

## 🔧 Configuration

### Variables d'environnement

Le fichier `.env` est utilisé pour configurer l'application. Les variables importantes pour Docker :

```env
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=mon_miam_miam
DB_USERNAME=postgres
DB_PASSWORD=postgres

APP_URL=http://localhost:8000
```

**Note** : `DB_HOST=postgres` car dans Docker Compose, les services sont accessibles par leur nom de service.

### Modifier les ports

Si vous souhaitez utiliser d'autres ports (par exemple, si 8000 ou 5173 sont déjà utilisés), modifiez `docker-compose.yml` :

```yaml
nginx:
  ports:
    - "8080:80"  # Changez 8080 selon vos besoins

frontend:
  ports:
    - "3000:5173"  # Changez 3000 selon vos besoins
```

## 🗂️ Structure des volumes

Les fichiers de votre projet sont montés comme volumes, donc :
- ✅ Les modifications de code sont immédiatement visibles
- ✅ Les fichiers sont persistants (même si vous arrêtez les conteneurs)
- ✅ Vous pouvez éditer le code depuis votre IDE habituel

## 🐛 Dépannage

### Les conteneurs ne démarrent pas

```bash
# Voir les logs détaillés
docker-compose logs

# Reconstruire les images
docker-compose build --no-cache

# Redémarrer proprement
docker-compose down
docker-compose up -d --build
```

### Erreur de connexion à la base de données

```bash
# Vérifier que PostgreSQL est démarré
docker-compose ps

# Redémarrer PostgreSQL
docker-compose restart postgres

# Vérifier les logs PostgreSQL
docker-compose logs postgres
```

### Les migrations ne fonctionnent pas

```bash
# Recréer la base de données
docker-compose exec postgres psql -U postgres -c "DROP DATABASE IF EXISTS mon_miam_miam;"
docker-compose exec postgres psql -U postgres -c "CREATE DATABASE mon_miam_miam;"

# Relancer les migrations
docker-compose exec backend php artisan migrate
```

### Problème de permissions (Linux/Mac)

```bash
# Fixer les permissions pour Laravel
docker-compose exec backend chown -R www-data:www-data /var/www/html/storage
docker-compose exec backend chown -R www-data:www-data /var/www/html/bootstrap/cache
docker-compose exec backend chmod -R 775 /var/www/html/storage
docker-compose exec backend chmod -R 775 /var/www/html/bootstrap/cache
```

### Le frontend ne se connecte pas au backend

Vérifiez que dans `projet2/projet2/.env` ou dans les variables d'environnement du conteneur frontend :

```env
VITE_API_URL=http://localhost:8000/api
```

## 📦 Partager le projet

Pour partager le projet avec vos collaborateurs :

1. **Via Git** (recommandé) :
   ```bash
   git add docker-compose.yml Dockerfile projet2/projet2/Dockerfile .dockerignore
   git commit -m "Add Docker configuration"
   git push
   ```

2. **Via Archive** :
   - Créez une archive du projet (sans `node_modules`, `vendor`, `.env`)
   - Partagez l'archive
   - Vos collaborateurs décompresse et exécute `docker-compose up -d --build`

## 🎯 Avantages de Docker

✅ **Pas besoin d'installer** PHP, Node.js, PostgreSQL, Composer, NPM sur la machine locale  
✅ **Environnement identique** pour tous les développeurs  
✅ **Configuration isolée** : n'affecte pas les autres projets  
✅ **Démarrage rapide** : `docker-compose up` et c'est prêt !  
✅ **Facile à nettoyer** : `docker-compose down -v` supprime tout  

## 📚 Ressources supplémentaires

- [Documentation Docker](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [Laravel Docker Guide](https://laravel.com/docs/sail)

---

**Bon développement ! 🚀**

