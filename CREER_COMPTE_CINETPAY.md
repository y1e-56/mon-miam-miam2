# Comment créer un compte CinetPay - Guide complet

## 📋 Si vous n'avez pas encore de compte CinetPay

Pas de problème ! Voici comment créer votre compte et obtenir vos identifiants.

## 🚀 Étape 1 : Contacter un commercial CinetPay

CinetPay nécessite de **contacter un commercial** pour ouvrir votre compte. Voici comment procéder :

### 1.1 Aller sur le site CinetPay
1. Ouvrez votre navigateur
2. Allez sur **https://cinetpay.com/**
3. Cliquez sur **"Commencer maintenant"** ou **"Contacter un commercial"**

### 1.2 Remplir le formulaire de contact commercial

Vous verrez un formulaire intitulé **"Contactez un commercial pour l'ouverture de votre compte"**. Vous devez remplir ces champs obligatoires (marqués avec *) :

#### Informations de l'entreprise :
- **Nom de l'entreprise*** : Le nom de votre restaurant/service (ex: "Mon Miam Miam")
- **Email*** : Votre adresse email professionnelle
- **Site Internet** : L'URL de votre site web (optionnel, mais recommandé)
- **Secteur d'activité*** : Sélectionnez "Restauration" ou "Food & Beverage"
- **Chiffre d'affaire*** : Sélectionnez une tranche (ex: "0 - 100 000 XAF", "100 000 - 500 000 XAF", etc.)
- **Numéro du registre de commerce*** : Votre numéro d'enregistrement d'entreprise (ex: CI-XXXXXXXX)
  - ⚠️ Si vous n'avez pas encore de numéro de registre de commerce, vous pouvez indiquer "En cours d'obtention" ou contacter CinetPay pour plus d'informations
- **Pays de l'entreprise*** : Votre pays (Cameroun, Côte d'Ivoire, etc.)

#### Informations de contact :
- **Nom et Prénoms*** : Votre nom complet
- **Numéro de téléphone*** : Votre numéro de téléphone avec indicatif pays (ex: +237 6XX XXX XXX)
- **Fonction*** : Votre fonction dans l'entreprise (ex: "Gérant", "Directeur", "Propriétaire")

#### Informations sur CinetPay :
- **Comment avez-vous connu CinetPay ?*** : Sélectionnez la source (ex: "Moteur de recherche", "Recommandation", "Réseaux sociaux")
- **Quel est le service CinetPay dont vous avez besoin ?*** : Sélectionnez les services qui vous intéressent (ex: "Paiement Mobile Money", "Paiement par Carte Bancaire", "Tous les services")

### 1.3 Envoyer le formulaire
1. Vérifiez que tous les champs obligatoires sont remplis
2. Cliquez sur le bouton **"Envoyer"** (rouge)
3. Un commercial CinetPay vous contactera dans les **24-48 heures** pour finaliser l'ouverture de votre compte

### 1.4 Suivi de votre demande
- Vous recevrez un email de confirmation
- Un commercial CinetPay vous contactera par email ou téléphone
- Il vous guidera pour compléter l'ouverture de votre compte

## 🏪 Étape 2 : Finaliser l'ouverture du compte avec le commercial

Après avoir rempli le formulaire de contact :

### 2.1 Attendre l'appel/email du commercial
- Un commercial CinetPay vous contactera dans **24-48 heures**
- Il vous demandera peut-être des documents supplémentaires :
  - Pièce d'identité
  - Document d'enregistrement de l'entreprise
  - Justificatifs de domicile

### 2.2 Compléter le processus avec le commercial
- Le commercial vous guidera pour :
  - Finaliser l'ouverture de votre compte
  - Créer votre service marchand
  - Activer les moyens de paiement que vous souhaitez

### 2.3 Recevoir vos identifiants
Une fois votre compte et service créés, vous recevrez vos identifiants par email ou directement dans votre interface CinetPay

## 🔑 Étape 3 : Obtenir vos identifiants API

Une fois votre service créé :

### 3.1 Accéder aux paramètres API
1. Dans votre tableau de bord CinetPay
2. Cliquez sur votre **nom d'utilisateur** (en haut à droite)
3. Allez dans **"Paramètres"** → **"API"** ou **"Intégration"**
4. Ou directement dans **"Mes Services"** → Sélectionnez votre service → **"API"** ou **"Intégration"**

### 3.2 Récupérer vos identifiants
Vous trouverez 3 identifiants importants :

#### ✅ **SITE_ID** (Site ID / Identifiant du site)
- Format : Un nombre (ex: `123456`)
- Exemple : `123456`

#### ✅ **API_KEY** (Clé API)
- Format : Une chaîne longue (ex: `sk_live_abcdef1234567890` ou `api_xxxxxxxxxxxxx`)
- Exemple : `sk_live_abcdef1234567890xyz`

#### ✅ **SECRET_KEY** (Clé Secrète)
- Format : Une chaîne longue (ex: `secret_abcdef1234567890`)
- Exemple : `secret_abcdef1234567890xyz`

## 📝 Étape 4 : Ajouter les identifiants dans votre `.env`

1. Ouvrez le fichier `.env` à la racine de votre projet
2. Ajoutez ces 3 lignes (remplacez par vos vrais identifiants) :

```env
CINETPAY_SITE_ID=123456
CINETPAY_API_KEY=sk_live_abcdef1234567890xyz
CINETPAY_SECRET_KEY=secret_abcdef1234567890xyz
```

3. Sauvegardez le fichier

## ⚠️ Important : Mode Test vs Production

### Mode Test (Sandbox)
- CinetPay propose souvent un mode test pour tester les paiements
- Les identifiants de test commencent souvent par `test_` ou sont différents
- Les paiements en mode test ne sont pas réels (pas d'argent réel)

### Mode Production (Live)
- Une fois que vous êtes prêt, vous pouvez demander l'activation du mode production
- Vous recevrez de nouveaux identifiants pour la production
- Les paiements seront réels (vrai argent)

## 🎯 Après avoir ajouté les identifiants

1. **Vider le cache** Laravel :
   ```bash
   php artisan config:clear
   ```

2. **Tester une transaction** pour vérifier que tout fonctionne

## 🆘 Besoin d'aide ?

### Support CinetPay
- **Email** : support@cinetpay.com
- **Site web** : https://cinetpay.com/
- **Documentation** : https://docs.cinetpay.com/

### Vérification de votre compte
- Assurez-vous que votre email est vérifié
- Vérifiez que votre service marchand est approuvé
- Contactez le support si vous avez des problèmes pour obtenir vos identifiants

## ⏱️ Temps d'activation

- **Contact commercial** : Formulaire à remplir en ligne
- **Réponse du commercial** : 24-48 heures après envoi du formulaire
- **Ouverture du compte** : Quelques jours après validation par le commercial
- **Création de service** : Avec l'aide du commercial CinetPay
- **Obtenir les identifiants** : Immédiatement après création du service

⚠️ **Note importante** : Le processus peut prendre **1 à 2 semaines** au total selon la vitesse de traitement de votre dossier.

## 💡 Conseil

Pendant que vous attendez l'approbation de votre compte CinetPay, vous pouvez :
1. Tester votre application en local
2. Utiliser les identifiants de test si disponibles
3. Continuer à développer les autres fonctionnalités

Bon courage ! 🚀

