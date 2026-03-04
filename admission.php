<?php
require_once 'config/config.php';
require_once 'config/security.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Formulaire d'inscription en ligne au CAPET. Inscrivez votre enfant pour l'année scolaire 2024-2025.">
    <title>Inscription - CAPET | École Privée à Lomé, Togo</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- HEADER -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="assets/images/logo.png" alt="Logo CAPET" class="logo-image">
                <div class="logo-text">
                    <h1>CAPET</h1>
                    <p>École Privée - Lomé, Togo</p>
                </div>
            </div>
            <button class="menu-toggle" aria-label="Menu">☰</button>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="about.html">À propos</a></li>
                    <li><a href="director.html">Mot du Directeur</a></li>
                    <li><a href="programs.php">Programmes</a></li>
                    <li><a href="levels.html">Niveaux</a></li>
                    <li><a href="admission.php" class="active">Inscription</a></li>
                    <li><a href="news.php">Actualités</a></li>
                    <li><a href="gallery.php">Galerie</a></li>
                    <li><a href="results.html">Résultats</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li>Inscription</li>
        </ul>
    </div>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Inscription Scolaire</h1>
            <p>Remplissez le formulaire ci-dessous pour demander une inscription</p>
        </div>
    </section>

    <!-- SECTION: INFORMATIONS -->
    <section>
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto;">
                <div class="card" style="margin-bottom: 2rem; background-color: var(--bg-light);">
                    <h3>📋 Informations Importantes</h3>
                    <ul style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                        <li>Les inscriptions sont ouvertes pour l'année scolaire 2024-2025</li>
                        <li>Veuillez remplir tous les champs obligatoires (marqués d'un *)</li>
                        <li>Après soumission, nous vous contacterons dans les plus brefs délais</li>
                        <li>Des documents complémentaires pourront être demandés lors de l'entretien</li>
                        <li>Pour toute question, contactez-nous au +228 93 21 85 99</li>
                    </ul>
                </div>

                <!-- FORMULAIRE -->
                <form id="admissionForm" class="card">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <!-- Honeypot -->
                    <div style="display:none;">
                        <label for="fax">Fax</label>
                        <input type="text" id="fax" name="fax" tabindex="-1" autocomplete="off">
                    </div>

                    <h2 class="form-title">Formulaire d'Inscription</h2>

                    <!-- Informations sur l'élève -->
                    <h3 class="form-section-title">Informations sur l'Élève</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom de l'élève *</label>
                            <input type="text" id="nom" name="nom" required>
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom de l'élève *</label>
                            <input type="text" id="prenom" name="prenom" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="dateNaissance">Date de naissance *</label>
                            <input type="date" id="dateNaissance" name="dateNaissance" required>
                        </div>
                        <div class="form-group">
                            <label for="lieuNaissance">Lieu de naissance *</label>
                            <input type="text" id="lieuNaissance" name="lieuNaissance" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="sexe">Sexe *</label>
                            <select id="sexe" name="sexe" required>
                                <option value="">Sélectionnez</option>
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="nationalite">Nationalité *</label>
                            <input type="text" id="nationalite" name="nationalite" value="Togolaise" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="adresse">Adresse de résidence *</label>
                        <textarea id="adresse" name="adresse" rows="3" required></textarea>
                    </div>

                    <!-- Niveau et classe -->
                    <h3 class="form-section-title">Niveau et Classe</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="niveau">Niveau souhaité *</label>
                            <select id="niveau" name="niveau" required>
                                <option value="">Sélectionnez un niveau</option>
                                <option value="primaire">Primaire</option>
                                <option value="college">Collège</option>
                                <option value="lycee">Lycée</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="classe">Classe souhaitée *</label>
                            <select id="classe" name="classe" required>
                                <option value="">Sélectionnez d'abord un niveau</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="etablissementPrecedent">Établissement précédent (si applicable)</label>
                        <input type="text" id="etablissementPrecedent" name="etablissementPrecedent">
                        <small>Indiquez l'école où l'élève était inscrit précédemment</small>
                    </div>

                    <!-- Informations sur le parent/tuteur -->
                    <h3 class="form-section-title">Informations sur le Parent/Tuteur</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="parentNom">Nom et prénom du parent/tuteur *</label>
                            <input type="text" id="parentNom" name="parentNom" required>
                        </div>
                        <div class="form-group">
                            <label for="parentLien">Lien de parenté *</label>
                            <select id="parentLien" name="parentLien" required>
                                <option value="">Sélectionnez</option>
                                <option value="pere">Père</option>
                                <option value="mere">Mère</option>
                                <option value="tuteur">Tuteur</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="parentTel">Téléphone *</label>
                            <input type="tel" id="parentTel" name="parentTel" placeholder="+228 XX XX XX XX" required>
                        </div>
                        <div class="form-group">
                            <label for="parentEmail">Email</label>
                            <input type="email" id="parentEmail" name="parentEmail" placeholder="exemple@email.com">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="parentProfession">Profession</label>
                        <input type="text" id="parentProfession" name="parentProfession">
                    </div>

                    <!-- Informations complémentaires -->
                    <h3 class="form-section-title">Informations Complémentaires</h3>

                    <div class="form-group">
                        <label for="allergies">Allergies ou problèmes de santé (si applicable)</label>
                        <textarea id="allergies" name="allergies" rows="2"></textarea>
                        <small>Important : Informez-nous de tout problème de santé pour assurer le bien-être de
                            l'élève</small>
                    </div>

                    <div class="form-group">
                        <label for="remarques">Remarques ou informations supplémentaires</label>
                        <textarea id="remarques" name="remarques" rows="3"></textarea>
                    </div>

                    <!-- Documents à fournir -->
                    <div
                        style="background-color: var(--bg-light); padding: 1.5rem; border-radius: 8px; margin: 2rem 0;">
                        <h3 style="margin-bottom: 1rem;">📄 Documents à Fournir (lors de l'entretien)</h3>
                        <ul style="list-style: disc; margin-left: 1.5rem; line-height: 1.8;">
                            <li>Acte de naissance de l'élève (copie)</li>
                            <li>Bulletins scolaires de l'année précédente</li>
                            <li>Certificat de scolarité (si changement d'établissement)</li>
                            <li>Photos d'identité (2 exemplaires)</li>
                            <li>Certificat médical</li>
                            <li>Photocopie de la pièce d'identité du parent/tuteur</li>
                        </ul>
                    </div>

                    <!-- Bouton de soumission -->
                    <div style="text-align: center; margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem;">
                            Soumettre la demande d'inscription
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- SECTION: CONTACT -->
    <section style="background-color: var(--bg-light);">
        <div class="container">
            <div class="text-center" style="max-width: 700px; margin: 0 auto;">
                <h2>Besoin d'aide ?</h2>
                <p style="font-size: 1.1rem; margin-bottom: 2rem;">Pour toute question concernant l'inscription,
                    n'hésitez pas à nous contacter.</p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="contact.php" class="btn btn-primary">Nous contacter</a>
                    <a href="https://wa.me/22893218599" class="btn btn-secondary" target="_blank" rel="noopener noreferrer">WhatsApp : +228 93 21 85 99</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>CAPET</h3>
                <p>Complexe d'Apprentissage et de Perfectionnement en Enseignement Technique</p>
                <p>KEGUE – AGOE, Lomé, Togo</p>
                <p>Créé en 2024</p>
            </div>
            <div class="footer-section">
                <h3>Liens Rapides</h3>
                <ul>
                    <li><a href="about.html">À propos</a></li>
                    <li><a href="programs.php">Programmes</a></li>
                    <li><a href="levels.html">Niveaux</a></li>
                    <li><a href="admission.php">Inscription</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p>📞 +228 93 21 85 99</p>
                <p>📞 +228 98 91 73 43</p>
                <p>✉️ cpl.capet@gmail.com</p>
                <div class="social-links">
                    <a href="https://www.facebook.com" target="_blank" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    </a>
                    <a href="https://www.instagram.com" target="_blank" aria-label="Instagram">
                         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Horaires</h3>
                <p>Lundi - Vendredi</p>
                <p>7h30 - 17h00</p>
                <p>Samedi</p>
                <p>8h00 - 12h00</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 CAPET. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/main.js?v=2.1"></script>
</body>

</html>
