# 🚀 Démarrage rapide avec Docker

## Pour vos collaborateurs (instructions minimales)

### 1. Prérequis
- Installer [Docker Desktop](https://www.docker.com/products/docker-desktop)

### 2. Commandes à exécuter

```bash
# 1. Cloner ou télécharger le projet
cd mon-miam-miam-api

# 2. Copier le fichier d'environnement
cp .env.example .env

# 3. Démarrer Docker Desktop

# 4. Lancer l'application (tout est automatisé !)
docker-compose up -d --build

# 5. Exécuter les migrations de la base de données
docker-compose exec backend php artisan migrate

# C'est tout ! 🎉
```

### 3. Accéder à l'application
- **Frontend** : http://localhost:5173
- **Backend API** : http://localhost:8000/api

### 4. Arrêter l'application
```bash
docker-compose down
```

### 5. Commandes utiles

```bash
# Voir les logs
docker-compose logs -f

# Redémarrer
docker-compose restart

# Exécuter une commande Laravel
docker-compose exec backend php artisan <commande>

# Accéder au shell du backend
docker-compose exec backend bash
```

**C'est tout ce qu'il faut savoir !** Pour plus de détails, voir `DOCKER_README.md`.

