-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu 25 oct 2024 à 10:00
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

-- NOTE : Ce script est adapté pour PostgreSQL.
-- PAS DE `SET SQL_MODE`, `START TRANSACTION`, `COMMIT`, `SET time_zone` pour PostgreSQL ici.

-- --------------------------------------------------------

--
-- Données de la table `categories`
--

INSERT INTO categories (id, nom, description, created_at, updated_at) VALUES
(1, 'Plats', 'Plats principaux du restaurant', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(2, 'Boissons', 'Boissons fraîches et chaudes', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(3, 'Desserts', 'Desserts maison', '2024-10-24 10:00:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `produits`
--

INSERT INTO produits (id, categorie_id, nom, description, prix, disponible, image_url, created_at, updated_at) VALUES
(1, 1, 'Riz au Gras', 'Riz au gras avec viande et légumes', 2500.00, true, 'riz_gras.jpg', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(2, 1, 'Poulet DG', 'Poulet grillé DG avec frites', 3000.00, true, 'poulet_dg.jpg', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(3, 1, 'Pâtes Bolognaise', 'Pâtes avec sauce bolognaise', 2000.00, true, 'pates_bolo.jpg', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(4, 2, 'Coca-Cola', 'Coca-Cola 33cl', 600.00, true, 'coca.jpg', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(5, 2, 'Jus d''Orange', 'Jus d''orange frais 50cl', 1000.00, true, 'jus_orange.jpg', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(6, 3, 'Glace Vanille', 'Glace à la vanille', 750.00, true, 'glace_vanille.jpg', '2024-10-24 10:00:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `utilisateurs`
-- Remarque : Les mots de passe sont des hachages fictifs (ex: bcrypt('password123')). Vous devrez les hacher réellement dans votre application.
-- Les emails sont uniques comme requis.
-- Les IDs sont spécifiés pour faciliter les relations dans les données suivantes.

INSERT INTO utilisateurs (id, nom, email, password, telephone, localisation, type_utilisateur, statut_compte, date_inscription, remember_token, email_verified_at, created_at, updated_at) VALUES
(1, 'Admin Principal', 'admin@monmiam.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0000000001', 'Bureau Admin', 'admin', 'actif', '2024-10-24 10:00:00', NULL, '2024-10-24 10:00:00', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(2, 'Gerant Gestionnaire', 'gerant@monmiam.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0000000002', 'Bureau Gérant', 'gerant', 'actif', '2024-10-24 10:00:00', NULL, '2024-10-24 10:00:00', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(3, 'Employe Serveur', 'employe1@monmiam.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0000000003', 'Restaurant', 'employe', 'actif', '2024-10-24 10:00:00', NULL, '2024-10-24 10:00:00', '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(4, 'Etudiant Fidele', 'etudiant1@ucac.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0000000004', 'Chambre 101', 'etudiant', 'actif', '2024-10-20 10:00:00', NULL, '2024-10-20 10:00:00', '2024-10-20 10:00:00', '2024-10-24 10:00:00'),
(5, 'Nouvel Etudiant', 'etudiant2@ucac.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0000000005', 'Chambre 102', 'etudiant', 'actif', '2024-10-22 10:00:00', NULL, '2024-10-22 10:00:00', '2024-10-22 10:00:00', '2024-10-22 10:00:00'),
(6, 'Etudiant Parrain', 'etudiant3@ucac.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0000000006', 'Chambre 103', 'etudiant', 'actif', '2024-10-18 10:00:00', NULL, '2024-10-18 10:00:00', '2024-10-18 10:00:00', '2024-10-24 10:00:00'),
(7, 'Etudiant Filleul', 'etudiant4@ucac.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0000000007', 'Chambre 104', 'etudiant', 'actif', '2024-10-23 10:00:00', NULL, '2024-10-23 10:00:00', '2024-10-23 10:00:00', '2024-10-23 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `etudiants`
-- Les points_fid sont initialisés à partir de l'utilisateur ou spécifiés.
-- Les codes_parrain sont uniques.

INSERT INTO etudiants (id, utilisateur_id, points_fid, code_parrain, parrain_id, created_at, updated_at) VALUES
(1, 4, 50, 'F1D3L3', NULL, '2024-10-20 10:00:00', '2024-10-24 10:00:00'), -- Etudiant Fidele
(2, 5, 0, 'N0U73L', NULL, '2024-10-22 10:00:00', '2024-10-22 10:00:00'), -- Nouvel Etudiant
(3, 6, 10, 'P4RR41N', NULL, '2024-10-18 10:00:00', '2024-10-24 10:00:00'), -- Etudiant Parrain
(4, 7, 0, 'F1LL34L', 3, '2024-10-23 10:00:00', '2024-10-23 10:00:00'); -- Etudiant Filleul

-- --------------------------------------------------------

--
-- Données de la table `gerants`
-- Niveau d'accès spécifié.

INSERT INTO gerants (id, utilisateur_id, niveau_acces, created_at, updated_at) VALUES
(1, 2, 'gestionnaire', '2024-10-24 10:00:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `employes`
-- Poste et date d'embauche spécifiés.

INSERT INTO employes (id, utilisateur_id, poste, date_embauche, created_at, updated_at) VALUES
(1, 3, 'serveur', '2024-09-01', '2024-10-24 10:00:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `administrateurs`
-- Droits complets par défaut.

INSERT INTO administrateurs (id, utilisateur_id, droits_complets, created_at, updated_at) VALUES
(1, 1, true, '2024-10-24 10:00:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `evenements`
--

INSERT INTO evenements (id, titre, description, type, image_url, date_debut, date_fin, actif, donnees_specifiques, created_at, updated_at) VALUES
(1, 'Happy Hour', '10% de réduction sur toutes les boissons de 16h à 18h', 'promotion', 'happy_hour.jpg', '2024-10-24', '2024-10-31', true, NULL, '2024-10-24 10:00:00', '2024-10-24 10:00:00'),
(2, 'Mini-Jeu Concours', 'Jouez et gagnez des points de fidélité', 'mini_jeu', 'mini_jeu.jpg', '2024-10-25', '2024-11-05', true, '{"jeu": "devinez_le_plat", "points_gagnes": 20}'::json, '2024-10-24 10:00:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `promotions`
--

INSERT INTO promotions (id, titre, description, image_url, date_debut, date_fin, reduction, actif, created_at, updated_at) VALUES
(1, 'Réduction Boissons Happy Hour', '10% de réduction sur toutes les boissons', 'promo_boissons.jpg', '2024-10-24', '2024-10-31', 10.00, true, '2024-10-24 10:00:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `commandes`
-- Remarque : Les dates sont fixées pour illustrer différentes périodes.
-- Les points_utilises et montant_apres_reduction sont des exemples.
-- Les commandes sont liées à des utilisateurs (étudiants ici).

INSERT INTO commandes (id, utilisateur_id, statut, type_service, heure_arrivee_prevue, adresse_livraison, montant_total, points_utilises, montant_apres_reduction, date_commande, commentaire_client, created_at, updated_at) VALUES
(1, 4, 'livree', 'sur_place', '12:30:00', NULL, 3100.00, 0, 3100.00, '2024-10-20 11:00:00', 'Bonne commande !', '2024-10-20 11:00:00', '2024-10-20 12:45:00'),
(2, 5, 'annulee', 'livraison', NULL, 'Chambre 102, Résidence UCAC', 2600.00, 0, 2600.00, '2024-10-21 13:15:00', NULL, '2024-10-21 13:15:00', '2024-10-21 13:30:00'),
(3, 4, 'validee', 'sur_place', '13:00:00', NULL, 3750.00, 50, 3500.00, '2024-10-22 12:00:00', 'Merci pour la réduction !', '2024-10-22 12:00:00', '2024-10-22 12:15:00'),
(4, 7, 'en_preparation', 'livraison', NULL, 'Chambre 104, Résidence UCAC', 5500.00, 0, 5500.00, '2024-10-23 18:00:00', 'Livrer vite svp !', '2024-10-23 18:00:00', '2024-10-24 10:00:00'),
(5, 6, 'livree', 'sur_place', '14:00:00', NULL, 2000.00, 0, 2000.00, '2024-10-24 13:30:00', NULL, '2024-10-24 13:30:00', '2024-10-24 14:15:00');

-- --------------------------------------------------------

--
-- Données de la table `commande_items`
-- Chaque commande a des items liés à des produits.

INSERT INTO commande_items (id, commande_id, produit_id, quantite, prix_unitaire, created_at, updated_at) VALUES
(1, 1, 1, 1, 2500.00, '2024-10-20 11:00:00', '2024-10-20 11:00:00'),
(2, 1, 4, 1, 600.00, '2024-10-20 11:00:00', '2024-10-20 11:00:00'),
(3, 2, 2, 1, 3000.00, '2024-10-21 13:15:00', '2024-10-21 13:15:00'),
(4, 2, 5, 1, 1000.00, '2024-10-21 13:15:00', '2024-10-21 13:15:00'),
(5, 3, 2, 1, 3000.00, '2024-10-22 12:00:00', '2024-10-22 12:00:00'),
(6, 3, 6, 1, 750.00, '2024-10-22 12:00:00', '2024-10-22 12:00:00'),
(7, 4, 1, 1, 2500.00, '2024-10-23 18:00:00', '2024-10-23 18:00:00'),
(8, 4, 2, 1, 3000.00, '2024-10-23 18:00:00', '2024-10-23 18:00:00'),
(9, 5, 3, 1, 2000.00, '2024-10-24 13:30:00', '2024-10-24 13:30:00');

-- --------------------------------------------------------

--
-- Données de la table `paiements`
-- Chaque commande a un paiement associé.

INSERT INTO paiements (id, commande_id, montant, methode_paiement, reference_transaction, statut_paiement, date_paiement, donnees_agregateur, created_at, updated_at) VALUES
(1, 1, 3100.00, 'mobile_money', 'TXN00001', 'reussi', '2024-10-20 11:05:00', '{"agregateur": "CinetPay", "statut": "success"}'::json, '2024-10-20 11:05:00', '2024-10-20 11:05:00'),
(2, 2, 2600.00, 'carte', 'TXN00002', 'echoue', '2024-10-21 13:20:00', '{"agregateur": "Stripe", "erreur": "fonds_insuffisants"}'::json, '2024-10-21 13:20:00', '2024-10-21 13:20:00'),
(3, 3, 3500.00, 'mobile_money', 'TXN00003', 'reussi', '2024-10-22 12:05:00', '{"agregateur": "CinetPay", "statut": "success"}'::json, '2024-10-22 12:05:00', '2024-10-22 12:05:00'),
(4, 4, 5500.00, 'autre_agregateur', 'TXN00004', 'en_attente', '2024-10-23 18:05:00', '{"agregateur": "Autre", "etat": "pending"}'::json, '2024-10-23 18:05:00', '2024-10-23 18:05:00'),
(5, 5, 2000.00, 'mobile_money', 'TXN00005', 'reussi', '2024-10-24 13:35:00', '{"agregateur": "CinetPay", "statut": "success"}'::json, '2024-10-24 13:35:00', '2024-10-24 13:35:00');

-- --------------------------------------------------------

--
-- Données de la table `parrainages`
-- Lien entre le parrain (étudiant 3) et le filleul (étudiant 4).
-- La récompense n'a pas encore été attribuée (faux exemple, car le filleul a commandé - voir commentaire dans cahier des charges).
-- Supposons que la récompense n'est attribuée qu'après la *première* commande *réussie* du filleul.
-- Commande 4 (filleul) est en préparation, commande 5 (parrain) est livrée, mais n'est pas la première du filleul.
-- Donc, recompense_attribuee reste à 0 pour l'instant. Si la commande 4 du filleul (utilisateur 7) est livrée, la récompense devrait être attribuée.

INSERT INTO parrainages (id, parrain_id, filleul_id, date_parrainage, recompense_attribuee, points_gagnes, created_at, updated_at) VALUES
(1, 3, 4, '2024-10-23 10:00:00', false, 20, '2024-10-23 10:00:00', '2024-10-23 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `reclamations`
-- Une réclamation pour la commande 4 (filleul).

INSERT INTO reclamations (id, commande_id, utilisateur_id, description, statut, date_reclamation, date_resolution, reponse, created_at, updated_at) VALUES
(1, 4, 7, 'Le plat est arrivé froid et mal emballé.', 'en_cours', '2024-10-24 09:30:00', NULL, 'Nous vérifions la commande.', '2024-10-24 09:30:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `historique_points`
-- Historique des gains et utilisations de points pour les étudiants.
-- Supposons un gain de 1 point pour 1000F dépensés.

INSERT INTO historique_points (id, etudiant_id, points_gagnes, points_utilises, description, date_operation, created_at, updated_at) VALUES
(1, 1, 3, 0, 'Gain sur commande #1 (3100F)', '2024-10-20 11:05:00', '2024-10-20 11:05:00', '2024-10-20 11:05:00'),
(2, 1, 3, 0, 'Gain sur commande #3 (3500F, après réduction)', '2024-10-22 12:05:00', '2024-10-22 12:05:00', '2024-10-22 12:05:00'),
(3, 1, 0, 50, 'Utilisation de 50 points pour réduction sur commande #3', '2024-10-22 12:05:00', '2024-10-22 12:05:00', '2024-10-22 12:05:00'),
(4, 3, 2, 0, 'Gain sur commande #5 (2000F)', '2024-10-24 13:35:00', '2024-10-24 13:35:00', '2024-10-24 13:35:00'),
(5, 3, 20, 0, 'Récompense de parrainage pour l''inscription de etudiant4@ucac.com (filleul)', '2024-10-24 10:00:00', '2024-10-24 10:00:00', '2024-10-24 10:00:00');

-- --------------------------------------------------------

--
-- Données de la table `paniers`
-- Paniers pour des utilisateurs, certains liés à une commande.

INSERT INTO paniers (id, utilisateur_id, commande_id, created_at, updated_at) VALUES
(1, 4, 1, '2024-10-20 10:45:00', '2024-10-20 11:00:00'), -- Panier lié à commande 1
(2, 5, 2, '2024-10-21 13:00:00', '2024-10-21 13:15:00'), -- Panier lié à commande 2
(3, 4, 3, '2024-10-22 11:45:00', '2024-10-22 12:00:00'), -- Panier lié à commande 3
(4, 7, 4, '2024-10-23 17:45:00', '2024-10-23 18:00:00'), -- Panier lié à commande 4
(5, 6, 5, '2024-10-24 13:15:00', '2024-10-24 13:30:00'), -- Panier lié à commande 5
(6, 5, NULL, '2024-10-24 15:00:00', '2024-10-24 15:00:00'); -- Panier non lié à une commande (panier actif)

-- --------------------------------------------------------

--
-- Données de la table `platpaniers`
-- Articles dans les paniers (avant validation de la commande).

INSERT INTO platpaniers (id, panier_id, produit_id, quantite, prix_unitaire, created_at, updated_at) VALUES
(1, 1, 1, 1, 2500.00, '2024-10-20 10:45:00', '2024-10-20 10:45:00'),
(2, 1, 4, 1, 600.00, '2024-10-20 10:46:00', '2024-10-20 10:46:00'),
(3, 2, 2, 1, 3000.00, '2024-10-21 13:00:00', '2024-10-21 13:00:00'),
(4, 2, 5, 1, 1000.00, '2024-10-21 13:01:00', '2024-10-21 13:01:00'),
(5, 3, 2, 1, 3000.00, '2024-10-22 11:45:00', '2024-10-22 11:45:00'),
(6, 3, 6, 1, 750.00, '2024-10-22 11:46:00', '2024-10-22 11:46:00'),
(7, 4, 1, 1, 2500.00, '2024-10-23 17:45:00', '2024-10-23 17:45:00'),
(8, 4, 2, 1, 3000.00, '2024-10-23 17:46:00', '2024-10-23 17:46:00'),
(9, 5, 3, 1, 2000.00, '2024-10-24 13:15:00', '2024-10-24 13:15:00'),
(10, 6, 4, 2, 600.00, '2024-10-24 15:00:00', '2024-10-24 15:00:00'); -- Exemple de panier actif
