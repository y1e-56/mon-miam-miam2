-- Désactiver temporairement les contraintes de clé étrangère pour faciliter la suppression
-- (Optionnel, mais peut aider si des dépendances compliquées existent)
-- SET session_replication_role = replica;

-- Supprimer les triggers
DROP TRIGGER IF EXISTS update_utilisateurs_updated_at ON utilisateurs;
DROP TRIGGER IF EXISTS update_etudiants_updated_at ON etudiants;
DROP TRIGGER IF EXISTS update_gerants_updated_at ON gerants;
DROP TRIGGER IF EXISTS update_employes_updated_at ON employes;
DROP TRIGGER IF EXISTS update_administrateurs_updated_at ON administrateurs;
DROP TRIGGER IF EXISTS update_categories_updated_at ON categories;
DROP TRIGGER IF EXISTS update_produits_updated_at ON produits;
DROP TRIGGER IF EXISTS update_paniers_updated_at ON paniers;
DROP TRIGGER IF EXISTS update_platpaniers_updated_at ON platpaniers;
DROP TRIGGER IF EXISTS update_commande_items_updated_at ON commande_items;
DROP TRIGGER IF EXISTS update_commandes_updated_at ON commandes;
DROP TRIGGER IF EXISTS update_paiements_updated_at ON paiements;
DROP TRIGGER IF EXISTS update_parrainages_updated_at ON parrainages;
DROP TRIGGER IF EXISTS update_reclamations_updated_at ON reclamations;
DROP TRIGGER IF EXISTS update_evenements_updated_at ON evenements;
DROP TRIGGER IF EXISTS update_promotions_updated_at ON promotions;
DROP TRIGGER IF EXISTS update_historique_points_updated_at ON historique_points;

-- Supprimer la fonction utilisée par les triggers
DROP FUNCTION IF EXISTS update_updated_at_column();

-- Supprimer les tables (l'ordre est important en raison des clés étrangères)
-- Supprimer d'abord les tables qui référencent d'autres tables
DROP TABLE IF EXISTS platpaniers CASCADE; -- CASCADE supprime les dépendances
DROP TABLE IF EXISTS commande_items CASCADE;
DROP TABLE IF EXISTS paiements CASCADE;
DROP TABLE IF EXISTS reclamations CASCADE;
DROP TABLE IF EXISTS parrainages CASCADE;
-- Supprimer les tables intermédiaires
DROP TABLE IF EXISTS paniers CASCADE;
DROP TABLE IF EXISTS commandes CASCADE;
-- Supprimer les tables de base
DROP TABLE IF EXISTS historique_points CASCADE;
DROP TABLE IF EXISTS produits CASCADE;
DROP TABLE IF EXISTS evenements CASCADE;
DROP TABLE IF EXISTS promotions CASCADE;
DROP TABLE IF EXISTS categories CASCADE;
-- Supprimer les tables d'utilisateur (l'ordre est important à cause de l'auto-référence dans etudiants)
DROP TABLE IF EXISTS etudiants CASCADE; -- Supprimer d'abord etudiants (car parrain_id référence etudiants)
DROP TABLE IF EXISTS gerants CASCADE;
DROP TABLE IF EXISTS employes CASCADE;
DROP TABLE IF EXISTS administrateurs CASCADE;
-- Supprimer la table racine
DROP TABLE IF EXISTS utilisateurs CASCADE;

-- Supprimer les index (Ils sont souvent supprimés avec la table, mais bon de le faire explicitement si créés séparément)
-- (Les index sont généralement supprimés automatiquement avec DROP TABLE CASCADE)
-- DROP INDEX IF EXISTS idx_etudiants_utilisateur_id; -- etc. pour tous les index si nécessaire

-- Supprimer les séquences
DROP SEQUENCE IF EXISTS utilisateurs_id_seq;
DROP SEQUENCE IF EXISTS etudiants_id_seq;
DROP SEQUENCE IF EXISTS gerants_id_seq;
DROP SEQUENCE IF EXISTS employes_id_seq;
DROP SEQUENCE IF EXISTS administrateurs_id_seq;
DROP SEQUENCE IF EXISTS categories_id_seq;
DROP SEQUENCE IF EXISTS produits_id_seq;
DROP SEQUENCE IF EXISTS paniers_id_seq;
DROP SEQUENCE IF EXISTS platpaniers_id_seq;
DROP SEQUENCE IF EXISTS commande_items_id_seq;
DROP SEQUENCE IF EXISTS commandes_id_seq;
DROP SEQUENCE IF EXISTS paiements_id_seq;
DROP SEQUENCE IF EXISTS parrainages_id_seq;
DROP SEQUENCE IF EXISTS reclamations_id_seq;
DROP SEQUENCE IF EXISTS evenements_id_seq;
DROP SEQUENCE IF EXISTS promotions_id_seq;
DROP SEQUENCE IF EXISTS historique_points_id_seq;

-- Supprimer les types ENUM
DROP TYPE IF EXISTS utilisateur_type_enum;
DROP TYPE IF EXISTS utilisateur_statut_enum;
DROP TYPE IF EXISTS commande_statut_enum; -- Celui-ci causait l'erreur
DROP TYPE IF EXISTS commande_type_service_enum;
DROP TYPE IF EXISTS evenement_type_enum;
DROP TYPE IF EXISTS paiement_methode_enum;
DROP TYPE IF EXISTS paiement_statut_enum;
DROP TYPE IF EXISTS reclamation_statut_enum;

-- Réactiver les contraintes (facultatif, normalement implicite après la transaction)
-- SET session_replication_role = DEFAULT;