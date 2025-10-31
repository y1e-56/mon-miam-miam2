# 📋 Référence des Routes API - Où elles sont appelées

## ✅ Routes Étudiant (Student Dashboard)

### `/api/commandes` - GET
**Service:** Appel direct dans `StudentDashboard.jsx`  
**Fichier:** `projet2/projet2/src/pages/StudentDashboard.jsx`  
**Ligne:** 124  
**Fonction:** `loadMyOrders()`  
**Utilisation:** Chargement des commandes historiques de l'étudiant  
**Appelé:** 
- Au montage du composant (useEffect ligne 170)
- Lors du rafraîchissement manuel (`refreshStudentData()` ligne 177)

### `/api/complaints/me` - GET
**Service:** Appel direct dans `StudentDashboard.jsx`  
**Fichier:** `projet2/projet2/src/pages/StudentDashboard.jsx`  
**Ligne:** 149  
**Fonction:** `loadMyComplaints()`  
**Utilisation:** Chargement des réclamations de l'étudiant  
**Appelé:**
- Au montage du composant (useEffect ligne 171)
- Lors du rafraîchissement manuel (`refreshStudentData()` ligne 178)

### `/api/complaints` - POST
**Service:** Appel direct dans `StudentDashboard.jsx`  
**Fichier:** `projet2/projet2/src/pages/StudentDashboard.jsx`  
**Ligne:** 338  
**Fonction:** `handleSubmitComplaint()`  
**Utilisation:** Création d'une nouvelle réclamation par l'étudiant  
**Appelé:** Lors de la soumission du formulaire de réclamation

### `/api/user/personal-stats` - GET
**Service:** Appel direct dans `StudentDashboard.jsx`  
**Fichier:** `projet2/projet2/src/pages/StudentDashboard.jsx`  
**Ligne:** 61  
**Fonction:** `loadPersonalStats()`  
**Utilisation:** Chargement des statistiques personnelles  
**Appelé:**
- Au montage du composant (useEffect ligne 169)
- Lors du rafraîchissement manuel (`refreshStudentData()` ligne 176)

### `/api/user/reset-stats` - POST
**Service:** Appel direct dans `StudentDashboard.jsx`  
**Fichier:** `projet2/projet2/src/pages/StudentDashboard.jsx`  
**Ligne:** 86  
**Fonction:** `resetPersonalStats()`  
**Utilisation:** Réinitialisation des statistiques personnelles  
**Appelé:** Lors du clic sur le bouton de réinitialisation

### `/api/user` - GET
**Service:** Appel direct dans `StudentDashboard.jsx`  
**Fichier:** `projet2/projet2/src/pages/StudentDashboard.jsx`  
**Lignes:** 369, 379  
**Fonction:** `handleWinPoints()`  
**Utilisation:** Mise à jour des points de fidélité après un jeu  
**Appelé:** Après avoir gagné des points dans un mini-jeu

---

## ✅ Routes Gérant (Gerant Dashboard)

### `/api/gerant/stats` - GET
**Service:** `GerantService.getStats()`  
**Fichier:** `projet2/projet2/src/services/GerantService.js` ligne 49  
**Utilisé dans:** `GerantDashboard.jsx` ligne 112  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Statistiques générales du gérant

### `/api/gerant/orders/supervise` - GET
**Service:** `GerantService.getOrders()`  
**Fichier:** `projet2/projet2/src/services/GerantService.js` ligne 59  
**Utilisé dans:** `GerantDashboard.jsx` ligne 114  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Liste des commandes à superviser

### `/api/gerant/employees` - GET
**Service:** `GerantService.getEmployees()`  
**Fichier:** `projet2/projet2/src/services/GerantService.js` ligne 69  
**Utilisé dans:** `GerantDashboard.jsx` ligne 69  
**Fonction:** `loadEmployees()`  
**Utilisation:** Liste des employés du gérant

### `/api/gerant/employees` - POST
**Service:** `GerantService.createEmployee()`  
**Fichier:** `projet2/projet2/src/services/GerantService.js` ligne 114  
**Utilisé dans:** `GerantDashboard.jsx` ligne 91  
**Fonction:** `handleAddEmployee()`  
**Utilisation:** Création d'un nouvel employé

### `/api/gerant/complaints` - GET
**Service:** `GerantService.getComplaints()`  
**Fichier:** `projet2/projet2/src/services/GerantService.js` ligne 79  
**Utilisé dans:** `GerantDashboard.jsx` ligne 115  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Liste des réclamations

### `/api/gerant/complaints/{id}/respond` - POST
**Service:** `GerantService.respondToComplaint()`  
**Fichier:** `projet2/projet2/src/services/GerantService.js` ligne 89  
**Utilisé dans:** `GerantDashboard.jsx` ligne 208  
**Fonction:** `handleRespondToComplaint()`  
**Utilisation:** Répondre à une réclamation

### `/api/admin/menu` - GET
**Service:** `GerantService.getMenuItems()`  
**Fichier:** `projet2/projet2/src/services/GerantService.js` ligne 141  
**Utilisé dans:** `GerantDashboard.jsx` ligne 113  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Liste des plats du menu

### `/api/admin/weekly-stats` - GET
**Service:** `GerantService.getWeeklyStats()`  
**Fichier:** `projet2/projet2/src/services/GerantService.js` ligne 151  
**Utilisé dans:** `GerantDashboard.jsx` ligne 116  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Statistiques hebdomadaires

### `/api/admin/menu-items/{id}/status` - PUT
**Service:** `AdminService.updateMenuItemStatus()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `GerantDashboard.jsx` ligne 137, 183, 193  
**Fonction:** `handleToggleMenuItemStatus()`, `handleAllAvailable()`, `handleAllUnavailable()`  
**Utilisation:** Mise à jour du statut d'un plat (disponible/épuisé)

### `/api/admin/orders/{id}/status` - PUT
**Service:** `AdminService.updateOrderStatus()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `GerantDashboard.jsx` ligne 152  
**Fonction:** `handleUpdateOrderStatus()`  
**Utilisation:** Mise à jour du statut d'une commande

### `/api/admin/complaints/{id}/resolve` - PUT
**Service:** `AdminService.resolveComplaint()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `GerantDashboard.jsx` ligne 167  
**Fonction:** `handleResolveComplaint()`  
**Utilisation:** Résolution d'une réclamation

---

## ✅ Routes Employé (Employee Dashboard)

### `/api/employee/menu-items/status` - GET
**Service:** `AdminService.getEmployeeMenuItemsStatus()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `EmployeeDashboard.jsx` ligne 146  
**Fonction:** `refreshMenu()`  
**Utilisation:** Récupération du statut des plats du menu

### `/api/employee/menu-items/{id}/availability` - PUT
**Service:** `AdminService.updateEmployeeMenuItemAvailability()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `EmployeeDashboard.jsx` ligne 39, 52  
**Fonction:** `handleToggleMenuStatus()`, `handleAllMenuStatus()`  
**Utilisation:** Mise à jour de la disponibilité d'un plat

### `/api/employee/menu-items/{id}/daily-special` - PUT
**Service:** `AdminService.updateEmployeeMenuItemDailySpecial()` ou `setEmployeeDailySpecial()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `EmployeeDashboard.jsx` ligne 62  
**Fonction:** `handleSetDailySpecial()`  
**Utilisation:** Définir le plat du jour

### `/api/employee/orders` - GET
**Service:** `AdminService.getEmployeeOrders()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `EmployeeDashboard.jsx` ligne 162  
**Fonction:** `refreshOrders()`  
**Utilisation:** Liste des commandes à valider

### `/api/employee/orders/{id}/status` - PUT
**Service:** `AdminService.updateOrderStatus()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `EmployeeDashboard.jsx` ligne 82, 94  
**Fonction:** `handleCompleteOrder()`, `handleCancelOrder()`  
**Utilisation:** Mise à jour du statut d'une commande (terminée/annulée)

### `/api/employee/complaints` - GET
**Service:** `AdminService.getEmployeeComplaints()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `EmployeeDashboard.jsx` ligne 192  
**Fonction:** `refreshComplaints()`  
**Utilisation:** Liste des réclamations à traiter

### `/api/employee/complaints/{id}/respond` - POST
**Service:** `AdminService.respondEmployeeComplaint()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `EmployeeDashboard.jsx` ligne 827, 831, 836  
**Fonction:** `handleRespondToComplaint()`  
**Utilisation:** Répondre/Valider/Rejeter une réclamation

### `/api/employee/stats/weekly` - GET
**Service:** `AdminService.getEmployeeWeeklyStats()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `EmployeeDashboard.jsx` ligne 208  
**Fonction:** `refreshStats()`  
**Utilisation:** Statistiques hebdomadaires des ventes

---

## ✅ Routes Admin (Admin Dashboard)

### `/api/admin/dashboard/stats` - GET
**Service:** `AdminService.getDashboardStats()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js` ligne 10  
**Utilisé dans:** `AdminDashboard.jsx` ligne 57  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Statistiques générales du dashboard admin

### `/api/admin/menu` - GET
**Service:** `AdminService.getMenuItems()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js` ligne 56  
**Utilisé dans:** `AdminDashboard.jsx` ligne 67  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Liste des plats du menu

### `/api/admin/promotions` - GET
**Service:** `AdminService.getPromotions()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js` ligne 79  
**Utilisé dans:** `AdminDashboard.jsx` ligne 77  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Liste des promotions

### `/api/admin/complaints` - GET
**Service:** `AdminService.getComplaints()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `AdminDashboard.jsx` ligne 87  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Liste des réclamations (vue en lecture seule)

### `/api/admin/employees` - GET
**Service:** `AdminService.getEmployees()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js` ligne 33  
**Utilisé dans:** `AdminDashboard.jsx` ligne 97  
**Fonction:** `loadDashboardData()`  
**Utilisation:** Liste des employés

### `/api/admin/promotions` - POST
**Service:** `AdminService.createPromotion()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js` ligne 162  
**Utilisé dans:** `AdminDashboard.jsx` ligne 120  
**Fonction:** `handleCreatePromotion()`  
**Utilisation:** Création d'une promotion

### `/api/admin/menu` - POST
**Service:** `AdminService.createMenuItem()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js` ligne 136  
**Utilisé dans:** `AdminDashboard.jsx` ligne 146  
**Fonction:** `handleCreateMenuItem()`  
**Utilisation:** Création d'un plat

### `/api/admin/employees` - POST
**Service:** `AdminService.createEmployee()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js` ligne 102  
**Utilisé dans:** `AdminDashboard.jsx` ligne 170  
**Fonction:** `handleCreateEmployee()`  
**Utilisation:** Création d'un employé

### `/api/admin/menu-items/{id}` - DELETE
**Service:** `AdminService.deleteMenuItem()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js` ligne 188  
**Utilisé dans:** `AdminDashboard.jsx` ligne 194  
**Fonction:** `handleDeleteMenuItem()`  
**Utilisation:** Suppression d'un plat

### `/api/admin/promotions/{id}` - DELETE
**Service:** `AdminService.deletePromotion()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `AdminDashboard.jsx` ligne 210  
**Fonction:** `handleDeletePromotion()`  
**Utilisation:** Suppression d'une promotion

### `/api/admin/employees/{id}` - DELETE
**Service:** `AdminService.deleteEmployee()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `AdminDashboard.jsx` ligne 226  
**Fonction:** `handleDeleteEmployee()`  
**Utilisation:** Suppression d'un employé

### `/api/admin/complaints/{id}/resolve` - PUT
**Service:** `AdminService.resolveComplaint()`  
**Fichier:** `projet2/projet2/src/services/AdminService.js`  
**Utilisé dans:** `AdminDashboard.jsx` ligne 248  
**Fonction:** `handleResolveComplaint()`  
**Utilisation:** Résolution d'une réclamation (vue seule, normalement)

---

## ✅ Routes Authentification et Utilisateur

### `/api/login` - POST
**Service:** `ApiService.login()`  
**Fichier:** `projet2/projet2/src/services/apiService.js` ligne 92  
**Utilisé dans:** `LoginPage.jsx`  
**Utilisation:** Connexion d'un utilisateur

### `/api/register` - POST
**Service:** `ApiService.register()`  
**Fichier:** `projet2/projet2/src/services/apiService.js` ligne 96  
**Utilisé dans:** `RegisterPage.jsx`  
**Utilisation:** Inscription d'un nouvel utilisateur

### `/api/referral/use` - POST
**Service:** `ApiService.useReferralCode()`  
**Fichier:** `projet2/projet2/src/services/apiService.js`  
**Utilisé dans:** `RegisterPage.jsx` ligne 95  
**Fonction:** Après inscription réussie  
**Utilisation:** Utilisation d'un code de parrainage

### `/api/user/loyalty-points` - GET
**Service:** `ApiService.getLoyaltyPoints()`  
**Fichier:** `projet2/projet2/src/services/apiService.js`  
**Utilisé dans:** `RegisterPage.jsx` ligne 98  
**Fonction:** Après utilisation du code de parrainage  
**Utilisation:** Récupération des points de fidélité

---

## 📝 Résumé des Services

1. **GerantService** (`projet2/projet2/src/services/GerantService.js`)
   - Routes `/api/gerant/*` pour le dashboard gérant

2. **AdminService** (`projet2/projet2/src/services/AdminService.js`)
   - Routes `/api/admin/*` pour le dashboard admin
   - Routes `/api/employee/*` pour le dashboard employé

3. **ApiService** (`projet2/projet2/src/services/apiService.js`)
   - Routes génériques (auth, menu, promotions, referral)

4. **Appels directs** (dans les composants)
   - `StudentDashboard.jsx` : `/api/commandes`, `/api/complaints/me`, `/api/user/*`

---

## ✅ Conclusion

**Toutes les routes API sont correctement appelées aux bons endroits :**

- ✅ **StudentDashboard** : Routes étudiant appelées directement
- ✅ **GerantDashboard** : Routes gérant via `GerantService`
- ✅ **EmployeeDashboard** : Routes employé via `AdminService`
- ✅ **AdminDashboard** : Routes admin via `AdminService`
- ✅ **RegisterPage** : Routes auth/referral via `ApiService`
- ✅ **LoginPage** : Routes auth via `ApiService`

Tous les appels sont bien structurés et utilisent les services appropriés pour chaque rôle.

