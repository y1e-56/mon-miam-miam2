# 🔧 Guide de Dépannage - Mon Miam Miam

## 🚨 Problème : "Rien ne fonctionne"

### ✅ Vérifications Préliminaires

#### 1. **Serveurs en cours d'exécution**
```bash
# Vérifier le port 8000 (Backend Laravel)
netstat -an | findstr :8000

# Vérifier le port 3000 (Frontend React)
netstat -an | findstr :3000
```

#### 2. **Démarrer les serveurs si nécessaire**
```bash
# Terminal 1 - Backend Laravel
cd C:\Users\DELL\Desktop\mon-miam-miam-api
php artisan serve --host=0.0.0.0 --port=8000

# Terminal 2 - Frontend React
cd C:\Users\DELL\Desktop\mon-miam-miam-api\projet2\projet2
npm run dev
```

### 🔍 Tests de Diagnostic

#### 1. **Test Simple**
Ouvrir `test_simple.html` dans le navigateur et cliquer sur "Lancer Tous les Tests"

#### 2. **Test Complet**
Ouvrir `diagnostic_complet.html` dans le navigateur et cliquer sur "Lancer Tous les Tests"

#### 3. **Test Frontend Debug**
Ouvrir `test_frontend_debug.html` dans le navigateur pour diagnostiquer les problèmes frontend

### 🛠️ Solutions aux Problèmes Courants

#### **Problème 1: Backend ne répond pas (Port 8000)**
```bash
# Solution 1: Redémarrer le serveur Laravel
php artisan serve --host=0.0.0.0 --port=8000

# Solution 2: Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Solution 3: Vérifier les logs
Get-Content storage/logs/laravel.log -Tail 20
```

#### **Problème 2: Frontend ne répond pas (Port 3000)**
```bash
# Solution 1: Redémarrer le serveur React
cd projet2/projet2
npm run dev

# Solution 2: Vérifier les dépendances
npm install

# Solution 3: Vérifier les erreurs dans la console du navigateur
# Ouvrir F12 > Console
```

#### **Problème 3: Erreurs CORS**
```bash
# Vérifier la configuration CORS dans config/cors.php
# S'assurer que 'allowed_origins' contient 'http://localhost:3000'
```

#### **Problème 4: Erreurs de Base de Données**
```bash
# Vérifier la connexion DB
php artisan migrate:status

# Réexécuter les migrations si nécessaire
php artisan migrate

# Vérifier les données de test
php test_enterprise_network.php
```

#### **Problème 5: Erreurs d'Authentification**
```bash
# Vérifier que les utilisateurs existent
php artisan tinker
>>> App\Models\User::all();

# Créer un utilisateur admin si nécessaire
php test_enterprise_network.php
```

### 📊 Vérification du Statut

#### **Backend Laravel (Port 8000)**
- ✅ Serveur en cours d'exécution
- ✅ API `/api/menus` répond
- ✅ API `/api/login` fonctionne
- ✅ Base de données accessible

#### **Frontend React (Port 3000)**
- ✅ Serveur de développement en cours d'exécution
- ✅ Page se charge sans erreurs
- ✅ Console JavaScript sans erreurs
- ✅ CORS configuré correctement

### 🎯 Tests de Fonctionnalités

#### **1. Test de Connexion**
```javascript
// Dans la console du navigateur
fetch('http://localhost:8000/api/menus')
  .then(response => response.json())
  .then(data => console.log('Backend OK:', data.length, 'plats'));
```

#### **2. Test d'Authentification**
```javascript
// Dans la console du navigateur
fetch('http://localhost:8000/api/login', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    email: 'admin@monmiammiam.com',
    password: 'password123'
  })
})
.then(response => response.json())
.then(data => console.log('Auth OK:', data.user.name));
```

#### **3. Test Frontend**
```javascript
// Dans la console du navigateur
fetch('http://localhost:3000')
  .then(response => response.text())
  .then(html => console.log('Frontend OK:', html.length, 'caractères'));
```

### 🚨 Actions d'Urgence

#### **Si rien ne fonctionne du tout :**

1. **Arrêter tous les processus**
   ```bash
   # Ctrl+C dans tous les terminaux
   # Ou fermer les terminaux
   ```

2. **Redémarrer complètement**
   ```bash
   # Terminal 1 - Backend
   cd C:\Users\DELL\Desktop\mon-miam-miam-api
   php artisan serve --host=0.0.0.0 --port=8000
   
   # Terminal 2 - Frontend
   cd C:\Users\DELL\Desktop\mon-miam-miam-api\projet2\projet2
   npm run dev
   ```

3. **Vérifier avec les tests**
   - Ouvrir `test_simple.html`
   - Cliquer sur "Lancer Tous les Tests"
   - Vérifier que tous les tests passent

### 📞 Support

Si les problèmes persistent :

1. **Vérifier les logs Laravel**
   ```bash
   Get-Content storage/logs/laravel.log -Tail 50
   ```

2. **Vérifier la console du navigateur**
   - F12 > Console
   - Chercher les erreurs en rouge

3. **Vérifier les ports**
   ```bash
   netstat -an | findstr ":8000\|:3000"
   ```

4. **Relancer le test complet**
   ```bash
   php test_enterprise_network.php
   ```

### ✅ Checklist de Vérification

- [ ] Backend Laravel sur port 8000
- [ ] Frontend React sur port 3000
- [ ] Base de données accessible
- [ ] Utilisateurs de test créés
- [ ] CORS configuré
- [ ] Cache vidé
- [ ] Pas d'erreurs dans les logs
- [ ] Tests de diagnostic passent

**Si tous les éléments sont cochés, le système devrait fonctionner parfaitement !** 🎉
