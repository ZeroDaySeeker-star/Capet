-- =====================================================
-- CAPET - Schéma de Base de Données
-- Version: 1.0
-- Date: 2026-02-10
-- =====================================================

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS capet_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE capet_db;

-- =====================================================
-- Table: admins
-- Description: Gestion des administrateurs du système
-- =====================================================
CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nom_complet VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    actif BOOLEAN DEFAULT TRUE,
    derniere_connexion DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_actif (actif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: actualites
-- Description: Gestion des actualités et news de l'école
-- =====================================================
CREATE TABLE actualites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(200) NOT NULL,
    slug VARCHAR(220) UNIQUE NOT NULL,
    contenu TEXT NOT NULL,
    extrait VARCHAR(300),
    image VARCHAR(255),
    date_publication DATE NOT NULL,
    publie BOOLEAN DEFAULT FALSE,
    auteur_id INT,
    vues INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_publie (publie),
    INDEX idx_date (date_publication),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: programmes
-- Description: Programmes et filières de l'école
-- =====================================================
CREATE TABLE programmes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    slug VARCHAR(170) UNIQUE NOT NULL,
    niveau ENUM('primaire', 'college', 'lycee') NOT NULL,
    description TEXT NOT NULL,
    objectifs TEXT,
    matieres TEXT,
    icone VARCHAR(50) DEFAULT '📚',
    ordre INT DEFAULT 0,
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_niveau (niveau),
    INDEX idx_actif (actif),
    INDEX idx_ordre (ordre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: messages_contact
-- Description: Messages reçus via le formulaire de contact
-- =====================================================
CREATE TABLE messages_contact (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    sujet VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    lu BOOLEAN DEFAULT FALSE,
    repondu BOOLEAN DEFAULT FALSE,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_lu (lu),
    INDEX idx_date (created_at),
    INDEX idx_repondu (repondu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: galerie
-- Description: Images de la galerie photo de l'école
-- =====================================================
CREATE TABLE galerie (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(150) NOT NULL,
    description VARCHAR(300),
    fichier VARCHAR(255) NOT NULL,
    categorie ENUM('evenement', 'infrastructure', 'activite', 'autre') DEFAULT 'autre',
    ordre INT DEFAULT 0,
    visible BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_categorie (categorie),
    INDEX idx_visible (visible),
    INDEX idx_ordre (ordre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: sections_page
-- Description: Contenu dynamique des sections du site
-- =====================================================
CREATE TABLE sections_page (
    id INT PRIMARY KEY AUTO_INCREMENT,
    page VARCHAR(50) NOT NULL COMMENT 'Nom de la page (accueil, about, etc.)',
    section VARCHAR(50) NOT NULL COMMENT 'Nom de la section',
    titre VARCHAR(200),
    contenu TEXT,
    actif BOOLEAN DEFAULT TRUE,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_page_section (page, section),
    INDEX idx_page (page),
    INDEX idx_actif (actif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: parametres
-- Description: Paramètres globaux du site
-- =====================================================
CREATE TABLE parametres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cle VARCHAR(100) UNIQUE NOT NULL,
    valeur TEXT,
    type ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text',
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_cle (cle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Données initiales
-- =====================================================

-- Créer le premier administrateur
-- Mot de passe par défaut: Admin@2024 (À CHANGER IMMÉDIATEMENT)
-- Hash généré avec: password_hash('Admin@2024', PASSWORD_DEFAULT)
INSERT INTO admins (username, email, password, nom_complet, role) VALUES
('admin', 'admin@capet.tg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrateur CAPET', 'super_admin');

-- Paramètres par défaut
INSERT INTO parametres (cle, valeur, type, description) VALUES
('site_nom', 'CAPET - Complexe d\'Apprentissage et de Perfectionnement en Enseignement Technique', 'text', 'Nom complet du site'),
('site_email', 'cpl.capet@gmail.com', 'text', 'Email principal'),
('site_telephone', '+228 93 21 85 99', 'text', 'Téléphone principal'),
('site_telephone_2', '+228 98 91 73 43', 'text', 'Téléphone secondaire'),
('site_adresse', 'KEGUE – AGOE, Lomé, Togo', 'text', 'Adresse physique'),
('whatsapp_numero', '22893218599', 'text', 'Numéro WhatsApp'),
('facebook_url', '', 'text', 'URL page Facebook'),
('messages_par_page', '20', 'number', 'Nombre de messages par page'),
('actualites_par_page', '10', 'number', 'Nombre d\'actualités par page');

-- Sections de la page d'accueil
INSERT INTO sections_page (page, section, titre, contenu, actif) VALUES
('accueil', 'hero_titre', 'Votre Enfant Mérite le Meilleur Avenir', 'Formation d\'Excellence • Discipline Positive • Résultats Garantis', TRUE),
('accueil', 'hero_description', 'Au CAPET, nous transformons les élèves en leaders de demain', 'Rejoignez les 100+ familles qui nous font confiance depuis 2024.', TRUE),
('about', 'mission', 'Notre Mission', 'Offrir une éducation de qualité qui prépare nos élèves à exceller dans un monde en constante évolution.', TRUE);

-- Programmes par défaut
INSERT INTO programmes (nom, slug, niveau, description, objectifs, matieres, icone, ordre, actif) VALUES
('École Primaire', 'ecole-primaire', 'primaire', 
 'De la CP1 au CM2, nous posons les bases solides de l\'apprentissage avec une approche ludique et structurée.',
 'Maîtrise des fondamentaux (lecture, écriture, calcul)\nDéveloppement de la curiosité et de l\'autonomie\nÉveil artistique et sportif',
 'Français, Mathématiques, Sciences, Histoire-Géographie, Anglais, Arts, Sport',
 '📚', 1, TRUE),

('Collège', 'college', 'college',
 'De la 6ème à la 3ème, nous accompagnons nos élèves vers l\'excellence académique et le développement personnel.',
 'Approfondissement des connaissances\nPréparation au BEPC\nOrientation professionnelle',
 'Français, Mathématiques, Sciences Physiques, SVT, Histoire-Géo, Anglais, Informatique',
 '🎓', 2, TRUE),

('Lycée', 'lycee', 'lycee',
 'De la 2nde à la Terminale, préparation intensive au Baccalauréat et aux études supérieures.',
 'Excellence académique\nPréparation au BAC\nAccompagnement vers les grandes écoles',
 'Selon les séries (Scientifique, Littéraire, Économique)',
 '🏆', 3, TRUE);

-- Actualités exemples
INSERT INTO actualites (titre, slug, contenu, extrait, date_publication, publie, auteur_id) VALUES
('Rentrée Scolaire 2024-2025', 'rentree-scolaire-2024-2025',
 'La rentrée scolaire 2024-2025 aura lieu le lundi 2 septembre 2024. Nous invitons tous les parents à venir récupérer les listes de fournitures dès maintenant.',
 'Informations importantes sur la rentrée scolaire 2024-2025',
 '2024-08-15', TRUE, 1),

('Journée Portes Ouvertes', 'journee-portes-ouvertes',
 'Le CAPET organise une journée portes ouvertes le samedi 20 juillet 2024 de 9h à 16h. Venez découvrir nos infrastructures et rencontrer notre équipe pédagogique.',
 'Découvrez le CAPET lors de notre journée portes ouvertes',
 '2024-07-10', TRUE, 1);

-- =====================================================
-- Vues utiles (optionnel)
-- =====================================================

-- Vue: Messages non lus
CREATE VIEW messages_non_lus AS
SELECT id, nom, email, sujet, created_at
FROM messages_contact
WHERE lu = FALSE
ORDER BY created_at DESC;

-- Vue: Actualités publiées
CREATE VIEW actualites_publiees AS
SELECT a.id, a.titre, a.slug, a.extrait, a.image, a.date_publication, ad.nom_complet as auteur
FROM actualites a
LEFT JOIN admins ad ON a.auteur_id = ad.id
WHERE a.publie = TRUE
ORDER BY a.date_publication DESC;

-- =====================================================
-- Fin du schéma
-- =====================================================
