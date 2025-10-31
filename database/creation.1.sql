--
-- Base de données : `mon_miam_miam_db`
-- ATTENTION : Exécutez ce script dans PgAdmin connecté à votre base de données PostgreSQL.
-- Script réorganisé dans le bon ordre de création
--

-- ========================================================================
-- ÉTAPE 1 : CRÉATION DES TYPES ENUM
-- ========================================================================

-- Type pour le champ 'type_utilisateur' dans la table 'utilisateurs'
CREATE TYPE utilisateur_type_enum AS ENUM ('etudiant', 'employe', 'gerant', 'admin');

-- Type pour le champ 'statut_compte' dans la table 'utilisateurs'
CREATE TYPE utilisateur_statut_enum AS ENUM ('actif', 'inactif', 'suspendu');

-- Type pour le champ 'statut' dans la table 'commandes'
CREATE TYPE commande_statut_enum AS ENUM ('en_attente', 'validee', 'en_preparation', 'livree', 'annulee', 'reclamation');

-- Type pour le champ 'type_service' dans la table 'commandes'
CREATE TYPE commande_type_service_enum AS ENUM ('sur_place', 'livraison');

-- Type pour le champ 'type' dans la table 'evenements'
CREATE TYPE evenement_type_enum AS ENUM ('promotion', 'evenement', 'mini_jeu');

-- Type pour le champ 'methode_paiement' dans la table 'paiements'
CREATE TYPE paiement_methode_enum AS ENUM ('carte', 'mobile_money', 'autre_agregateur');

-- Type pour le champ 'statut_paiement' dans la table 'paiements'
CREATE TYPE paiement_statut_enum AS ENUM ('initie', 'en_attente', 'reussi', 'echoue', 'rembourse');

-- Type pour le champ 'statut' dans la table 'reclamations'
CREATE TYPE reclamation_statut_enum AS ENUM ('nouvelle', 'en_cours', 'resolue', 'fermee');


-- ========================================================================
-- ÉTAPE 2 : CRÉATION DES SÉQUENCES
-- ========================================================================

CREATE SEQUENCE utilisateurs_id_seq;
CREATE SEQUENCE etudiants_id_seq;
CREATE SEQUENCE gerants_id_seq;
CREATE SEQUENCE employes_id_seq;
CREATE SEQUENCE administrateurs_id_seq;
CREATE SEQUENCE categories_id_seq;
CREATE SEQUENCE produits_id_seq;
CREATE SEQUENCE commandes_id_seq;
CREATE SEQUENCE paniers_id_seq;
CREATE SEQUENCE platpaniers_id_seq;
CREATE SEQUENCE commande_items_id_seq;
CREATE SEQUENCE paiements_id_seq;
CREATE SEQUENCE parrainages_id_seq;
CREATE SEQUENCE reclamations_id_seq;
CREATE SEQUENCE evenements_id_seq;
CREATE SEQUENCE promotions_id_seq;
CREATE SEQUENCE historique_points_id_seq;


-- ========================================================================
-- ÉTAPE 3 : TABLES INDÉPENDANTES (sans dépendances)
-- ========================================================================

--
-- Table `utilisateurs` - BASE DE TOUT
--
CREATE TABLE utilisateurs (
  id integer NOT NULL DEFAULT nextval('utilisateurs_id_seq'),
  nom varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  password varchar(255) NOT NULL,
  telephone varchar(20),
  localisation text,
  type_utilisateur utilisateur_type_enum NOT NULL,
  statut_compte utilisateur_statut_enum NOT NULL DEFAULT 'actif',
  date_inscription timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  remember_token varchar(100),
  email_verified_at timestamp,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_utilisateurs PRIMARY KEY (id),
  CONSTRAINT uk_users_email UNIQUE (email)
);

ALTER SEQUENCE utilisateurs_id_seq OWNED BY utilisateurs.id;

--
-- Table `categories` - INDÉPENDANTE
--
CREATE TABLE categories (
  id integer NOT NULL DEFAULT nextval('categories_id_seq'),
  nom varchar(255) NOT NULL,
  description text,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_categories PRIMARY KEY (id)
);

ALTER SEQUENCE categories_id_seq OWNED BY categories.id;


-- ========================================================================
-- ÉTAPE 4 : TABLES DÉPENDANT D'UTILISATEURS
-- ========================================================================

--
-- Table `etudiants` - Note: parrain_id sera ajouté après
--
CREATE TABLE etudiants (
  id integer NOT NULL DEFAULT nextval('etudiants_id_seq'),
  utilisateur_id integer NOT NULL,
  points_fid integer NOT NULL DEFAULT 0,
  code_parrain varchar(255),
  parrain_id integer,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_etudiants PRIMARY KEY (id),
  CONSTRAINT uk_etudiants_code_parrain UNIQUE (code_parrain),
  CONSTRAINT fk_etudiants_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

ALTER SEQUENCE etudiants_id_seq OWNED BY etudiants.id;

-- Ajouter la FK parrain_id APRÈS la création de la table
ALTER TABLE etudiants ADD CONSTRAINT fk_etudiants_parrain 
  FOREIGN KEY (parrain_id) REFERENCES etudiants(id) ON DELETE SET NULL;

--
-- Table `gerants`
--
CREATE TABLE gerants (
  id integer NOT NULL DEFAULT nextval('gerants_id_seq'),
  utilisateur_id integer NOT NULL,
  niveau_acces varchar(255) NOT NULL,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_gerants PRIMARY KEY (id),
  CONSTRAINT fk_gerants_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

ALTER SEQUENCE gerants_id_seq OWNED BY gerants.id;

--
-- Table `employes`
--
CREATE TABLE employes (
  id integer NOT NULL DEFAULT nextval('employes_id_seq'),
  utilisateur_id integer NOT NULL,
  poste varchar(255) NOT NULL,
  date_embauche date NOT NULL,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_employes PRIMARY KEY (id),
  CONSTRAINT fk_employes_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

ALTER SEQUENCE employes_id_seq OWNED BY employes.id;

--
-- Table `administrateurs`
--
CREATE TABLE administrateurs (
  id integer NOT NULL DEFAULT nextval('administrateurs_id_seq'),
  utilisateur_id integer NOT NULL,
  droits_complets boolean NOT NULL DEFAULT true,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_administrateurs PRIMARY KEY (id),
  CONSTRAINT fk_administrateurs_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

ALTER SEQUENCE administrateurs_id_seq OWNED BY administrateurs.id;


-- ========================================================================
-- ÉTAPE 5 : TABLES DÉPENDANT DE CATEGORIES
-- ========================================================================

--
-- Table `produits`
--
CREATE TABLE produits (
  id integer NOT NULL DEFAULT nextval('produits_id_seq'),
  categorie_id integer NOT NULL,
  nom varchar(255) NOT NULL,
  description text NOT NULL,
  prix numeric(10,2) NOT NULL,
  disponible boolean NOT NULL DEFAULT true,
  image_url varchar(255),
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_produits PRIMARY KEY (id),
  CONSTRAINT fk_produits_categorie FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

ALTER SEQUENCE produits_id_seq OWNED BY produits.id;


-- ========================================================================
-- ÉTAPE 6 : TABLE COMMANDES (AVANT PANIERS!)
-- ========================================================================

--
-- Table `commandes` - CRITIQUE: doit être avant paniers
--
CREATE TABLE commandes (
  id integer NOT NULL DEFAULT nextval('commandes_id_seq'),
  utilisateur_id integer NOT NULL,
  statut commande_statut_enum DEFAULT 'en_attente',
  type_service commande_type_service_enum NOT NULL,
  heure_arrivee_prevue time,
  adresse_livraison text,
  montant_total numeric(10,2) NOT NULL,
  points_utilises integer NOT NULL DEFAULT 0,
  montant_apres_reduction numeric(10,2) NOT NULL,
  date_commande timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  commentaire_client text,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_commandes PRIMARY KEY (id),
  CONSTRAINT fk_commandes_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

ALTER SEQUENCE commandes_id_seq OWNED BY commandes.id;


-- ========================================================================
-- ÉTAPE 7 : TABLES DÉPENDANT DE COMMANDES
-- ========================================================================

--
-- Table `paniers` - MAINTENANT on peut la créer
--
CREATE TABLE paniers (
  id integer NOT NULL DEFAULT nextval('paniers_id_seq'),
  utilisateur_id integer NOT NULL,
  commande_id integer,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_paniers PRIMARY KEY (id),
  CONSTRAINT fk_paniers_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
  CONSTRAINT fk_paniers_commande FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE SET NULL
);

ALTER SEQUENCE paniers_id_seq OWNED BY paniers.id;

--
-- Table `commande_items`
--
CREATE TABLE commande_items (
  id integer NOT NULL DEFAULT nextval('commande_items_id_seq'),
  commande_id integer NOT NULL,
  produit_id integer NOT NULL,
  quantite integer NOT NULL,
  prix_unitaire numeric(10,2) NOT NULL,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_commande_items PRIMARY KEY (id),
  CONSTRAINT fk_commande_items_commande FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
  CONSTRAINT fk_commande_items_produit FOREIGN KEY (produit_id) REFERENCES produits(id)
);

ALTER SEQUENCE commande_items_id_seq OWNED BY commande_items.id;

--
-- Table `paiements`
--
CREATE TABLE paiements (
  id integer NOT NULL DEFAULT nextval('paiements_id_seq'),
  commande_id integer NOT NULL,
  montant numeric(10,2) NOT NULL,
  methode_paiement paiement_methode_enum NOT NULL,
  reference_transaction varchar(255) NOT NULL,
  statut_paiement paiement_statut_enum NOT NULL DEFAULT 'initie',
  date_paiement timestamp DEFAULT CURRENT_TIMESTAMP,
  donnees_agregateur json,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_paiements PRIMARY KEY (id),
  CONSTRAINT uk_paiements_reference_transaction UNIQUE (reference_transaction),
  CONSTRAINT fk_paiements_commande FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE
);

ALTER SEQUENCE paiements_id_seq OWNED BY paiements.id;

--
-- Table `reclamations`
--
CREATE TABLE reclamations (
  id integer NOT NULL DEFAULT nextval('reclamations_id_seq'),
  commande_id integer NOT NULL,
  utilisateur_id integer NOT NULL,
  description text NOT NULL,
  statut reclamation_statut_enum NOT NULL DEFAULT 'nouvelle',
  date_reclamation timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_resolution timestamp,
  reponse text,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_reclamations PRIMARY KEY (id),
  CONSTRAINT fk_reclamations_commande FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
  CONSTRAINT fk_reclamations_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

ALTER SEQUENCE reclamations_id_seq OWNED BY reclamations.id;


-- ========================================================================
-- ÉTAPE 8 : TABLES DÉPENDANT DE PANIERS ET PRODUITS
-- ========================================================================

--
-- Table `platpaniers`
--
CREATE TABLE platpaniers (
  id integer NOT NULL DEFAULT nextval('platpaniers_id_seq'),
  panier_id integer NOT NULL,
  produit_id integer NOT NULL,
  quantite integer NOT NULL,
  prix_unitaire numeric(10,2) NOT NULL,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_platpaniers PRIMARY KEY (id),
  CONSTRAINT fk_platpaniers_panier FOREIGN KEY (panier_id) REFERENCES paniers(id) ON DELETE CASCADE,
  CONSTRAINT fk_platpaniers_produit FOREIGN KEY (produit_id) REFERENCES produits(id)
);

ALTER SEQUENCE platpaniers_id_seq OWNED BY platpaniers.id;


-- ========================================================================
-- ÉTAPE 9 : TABLES DÉPENDANT D'ETUDIANTS
-- ========================================================================

--
-- Table `parrainages`
--
CREATE TABLE parrainages (
  id integer NOT NULL DEFAULT nextval('parrainages_id_seq'),
  parrain_id integer NOT NULL,
  filleul_id integer NOT NULL,
  date_parrainage timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  recompense_attribuee boolean NOT NULL DEFAULT false,
  points_gagnes integer NOT NULL DEFAULT 0,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_parrainages PRIMARY KEY (id),
  CONSTRAINT uk_parrainages_filleul_id UNIQUE (filleul_id),
  CONSTRAINT fk_parrainages_parrain FOREIGN KEY (parrain_id) REFERENCES etudiants(id) ON DELETE CASCADE,
  CONSTRAINT fk_parrainages_filleul FOREIGN KEY (filleul_id) REFERENCES etudiants(id) ON DELETE CASCADE
);

ALTER SEQUENCE parrainages_id_seq OWNED BY parrainages.id;

--
-- Table `historique_points`
--
CREATE TABLE historique_points (
  id integer NOT NULL DEFAULT nextval('historique_points_id_seq'),
  etudiant_id integer NOT NULL,
  points_gagnes integer NOT NULL DEFAULT 0,
  points_utilises integer NOT NULL DEFAULT 0,
  description text,
  date_operation timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_historique_points PRIMARY KEY (id),
  CONSTRAINT fk_historique_points_etudiant FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE
);

ALTER SEQUENCE historique_points_id_seq OWNED BY historique_points.id;


-- ========================================================================
-- ÉTAPE 10 : TABLES INDÉPENDANTES (événements et promotions)
-- ========================================================================

--
-- Table `evenements`
--
CREATE TABLE evenements (
  id integer NOT NULL DEFAULT nextval('evenements_id_seq'),
  titre varchar(255) NOT NULL,
  description text NOT NULL,
  type evenement_type_enum NOT NULL,
  image_url varchar(255),
  date_debut date NOT NULL,
  date_fin date NOT NULL,
  actif boolean NOT NULL DEFAULT true,
  donnees_specifiques json,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_evenements PRIMARY KEY (id)
);

ALTER SEQUENCE evenements_id_seq OWNED BY evenements.id;

--
-- Table `promotions`
--
CREATE TABLE promotions (
  id integer NOT NULL DEFAULT nextval('promotions_id_seq'),
  titre varchar(255) NOT NULL,
  description text NOT NULL,
  image_url varchar(255),
  date_debut date NOT NULL,
  date_fin date NOT NULL,
  reduction numeric(10,2) NOT NULL,
  actif boolean NOT NULL DEFAULT true,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT pk_promotions PRIMARY KEY (id)
);

ALTER SEQUENCE promotions_id_seq OWNED BY promotions.id;


-- ========================================================================
-- ÉTAPE 11 : CRÉATION DES INDEX
-- ========================================================================

CREATE INDEX idx_etudiants_utilisateur_id ON etudiants(utilisateur_id);
CREATE INDEX idx_etudiants_parrain_id ON etudiants(parrain_id);
CREATE INDEX idx_gerants_utilisateur_id ON gerants(utilisateur_id);
CREATE INDEX idx_employes_utilisateur_id ON employes(utilisateur_id);
CREATE INDEX idx_administrateurs_utilisateur_id ON administrateurs(utilisateur_id);
CREATE INDEX idx_categories_nom ON categories(nom);
CREATE INDEX idx_produits_categorie_id ON produits(categorie_id);
CREATE INDEX idx_produits_nom ON produits(nom);
CREATE INDEX idx_paniers_utilisateur_id ON paniers(utilisateur_id);
CREATE INDEX idx_paniers_commande_id ON paniers(commande_id);
CREATE INDEX idx_platpaniers_panier_id ON platpaniers(panier_id);
CREATE INDEX idx_platpaniers_produit_id ON platpaniers(produit_id);
CREATE INDEX idx_commande_items_commande_id ON commande_items(commande_id);
CREATE INDEX idx_commande_items_produit_id ON commande_items(produit_id);
CREATE INDEX idx_commandes_utilisateur_id ON commandes(utilisateur_id);
CREATE INDEX idx_paiements_commande_id ON paiements(commande_id);
CREATE INDEX idx_parrainages_parrain_id ON parrainages(parrain_id);
CREATE INDEX idx_parrainages_filleul_id ON parrainages(filleul_id);
CREATE INDEX idx_reclamations_commande_id ON reclamations(commande_id);
CREATE INDEX idx_reclamations_utilisateur_id ON reclamations(utilisateur_id);
CREATE INDEX idx_evenements_type ON evenements(type);
CREATE INDEX idx_promotions_actif ON promotions(actif);
CREATE INDEX idx_historique_points_etudiant_id ON historique_points(etudiant_id);


-- ========================================================================
-- ÉTAPE 12 : TRIGGERS POUR updated_at
-- ========================================================================

-- Fonction pour mettre à jour le timestamp 'updated_at'
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

-- Triggers pour chaque table
CREATE TRIGGER update_utilisateurs_updated_at BEFORE UPDATE ON utilisateurs FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_etudiants_updated_at BEFORE UPDATE ON etudiants FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_gerants_updated_at BEFORE UPDATE ON gerants FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_employes_updated_at BEFORE UPDATE ON employes FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_administrateurs_updated_at BEFORE UPDATE ON administrateurs FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_categories_updated_at BEFORE UPDATE ON categories FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_produits_updated_at BEFORE UPDATE ON produits FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_paniers_updated_at BEFORE UPDATE ON paniers FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_platpaniers_updated_at BEFORE UPDATE ON platpaniers FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_commande_items_updated_at BEFORE UPDATE ON commande_items FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_commandes_updated_at BEFORE UPDATE ON commandes FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_paiements_updated_at BEFORE UPDATE ON paiements FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_parrainages_updated_at BEFORE UPDATE ON parrainages FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_reclamations_updated_at BEFORE UPDATE ON reclamations FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_evenements_updated_at BEFORE UPDATE ON evenements FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_promotions_updated_at BEFORE UPDATE ON promotions FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_historique_points_updated_at BEFORE UPDATE ON historique_points FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

-- ========================================================================
-- FIN DU SCRIPT
-- ========================================================================