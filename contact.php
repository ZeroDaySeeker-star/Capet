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
        content="Contactez le CAPET. Adresse, téléphone, email et plan d'accès. Formulaire de contact en ligne.">
    <title>Contact - CAPET | École Privée à Lomé, Togo</title>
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
                    <li><a href="admission.php">Inscription</a></li>
                    <li><a href="news.php">Actualités</a></li>
                    <li><a href="gallery.php">Galerie</a></li>
                    <li><a href="results.html">Résultats</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li>Contact</li>
        </ul>
    </div>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Contactez-Nous</h1>
            <p>Nous sommes à votre écoute pour répondre à toutes vos questions</p>
        </div>
    </section>

    <!-- SECTION: INFORMATIONS DE CONTACT -->
    <section>
        <div class="container">
            <div class="grid grid-3">
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📞</div>
                    <h3>Téléphone</h3>
                    <p style="margin-bottom: 0.5rem;"><strong>+228 93 21 85 99</strong></p>
                    <p><strong>+228 98 91 73 43</strong></p>
                    <p style="margin-top: 1rem; font-size: 0.9rem; color: var(--text-light);">
                        Du lundi au vendredi : 7h30 - 17h00<br>
                        Samedi : 8h00 - 12h00
                    </p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">✉️</div>
                    <h3>Email</h3>
                    <p style="margin-bottom: 1rem;"><strong>cpl.capet@gmail.com</strong></p>
                    <p style="font-size: 0.9rem; color: var(--text-light);">
                        Nous répondons généralement dans les 24 heures
                    </p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📍</div>
                    <h3>Adresse</h3>
                    <p style="margin-bottom: 1rem;"><strong>KEGUE – AGOE</strong></p>
                    <p style="font-size: 0.9rem; color: var(--text-light);">
                        Lomé, Togo
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: FORMULAIRE DE CONTACT -->
    <section style="background-color: var(--bg-light);">
        <div class="container">
            <div class="grid grid-2" style="align-items: start; gap: 3rem;">
                <div>
                    <h2>Envoyez-nous un Message</h2>
                    <p style="line-height: 1.8; margin-bottom: 2rem;">
                        Utilisez le formulaire ci-contre pour nous envoyer un message. Nous vous répondrons dans les
                        plus brefs délais. Pour les questions urgentes, n'hésitez pas à nous appeler directement.
                    </p>
                    <div style="background-color: white; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <h3 style="margin-bottom: 1rem;">🕒 Horaires d'Ouverture</h3>
                        <ul style="list-style: none; line-height: 2;">
                            <li><strong>Lundi - Vendredi :</strong> 7h30 - 17h00</li>
                            <li><strong>Samedi :</strong> 8h00 - 12h00</li>
                            <li><strong>Dimanche :</strong> Fermé</li>
                        </ul>
                    </div>
                    <div style="background-color: white; padding: 1.5rem; border-radius: 8px;">
                        <h3 style="margin-bottom: 1rem;">📱 Réseaux Sociaux</h3>
                        <div class="contact-social-links">
                            <a href="https://www.facebook.com" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="#1877F2"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg> 
                                Facebook
                            </a>
                            <a href="https://www.instagram.com" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="#E4405F"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></path></svg> 
                                Instagram
                            </a>
                            <a href="https://www.tiktok.com" aria-label="TikTok" target="_blank" rel="noopener noreferrer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="#000000"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93v6.14c0 3.48-2.3 6.51-5.69 7.42-3.39.91-7.06-.63-8.83-3.69-1.77-3.07-1.02-6.99 1.83-9.52 2.37-2.11 5.86-2.58 8.78-1.18v4.03c-1.16-.92-2.68-1.25-4.14-.93-1.49.32-2.78 1.34-3.43 2.72-.65 1.39-.46 3.05.5 4.26.96 1.21 2.59 1.79 4.12 1.46 1.53-.33 2.75-1.52 2.94-3.08.02-3.84.02-7.68.02-11.52.02-1.3-.02-2.61.02-3.92z"/></svg> 
                                TikTok
                            </a>
                        </div>
                    </div>
                </div>
                <div>
                    <form id="contactForm" class="card">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <!-- Honeypot (Invisible) -->
                        <div style="display:none;">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="name">Nom et Prénom *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" placeholder="+228 XX XX XX XX">
                        </div>
                        <div class="form-group">
                            <label for="subject">Sujet *</label>
                            <select id="subject" name="subject" required style="width: 100%; padding: 0.8rem; border: 1px solid var(--border-color); border-radius: 4px; background-color: white;">
                                <option value="" disabled selected>Choisissez un sujet</option>
                                <option value="Renseignement">Demande de renseignements</option>
                                <option value="Inscription">Inscription</option>
                                <option value="Partenariat">Proposition de partenariat</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" required></textarea>
                        </div>
                        <div style="text-align: center;">
                            <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">
                                Envoyer le Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: GOOGLE MAPS -->
    <section>
        <div class="container">
            <div class="section-title">
                <h2>Plan d'Accès</h2>
                <p>Retrouvez-nous à KEGUE – AGOE, Lomé</p>
            </div>
            <div style="max-width: 1000px; margin: 0 auto;">
                <div
                    style="width: 100%; height: 400px; background-color: var(--bg-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 2px solid var(--border-color);">
                    <div style="text-align: center; padding: 2rem;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">🗺️</div>
                        <h3 style="margin-bottom: 1rem;">CAPET - KEGUE – AGOE</h3>
                        <p style="margin-bottom: 0.5rem;"><strong>Lomé, Togo</strong></p>
                        <p style="color: var(--text-light); font-size: 0.9rem; margin-top: 1rem;">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15865.26768393527!2d1.233333!3d6.216667!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1021589d89196d09%3A0x6b19a18d18400000!2sLom%C3%A9%2C%20Togo!5e0!3m2!1sfr!2s!4v1647895432100!5m2!1sfr!2s"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </p>
                        <a href="https://www.google.com/maps/search/KEGUE+AGOE+Lomé+Togo" target="_blank"
                            class="btn btn-primary" style="margin-top: 1rem;">
                            Ouvrir dans Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: FAQ -->
    <section style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title">
                <h2>Questions Fréquentes</h2>
            </div>
            <div style="max-width: 800px; margin: 0 auto;">
                <div class="card" style="margin-bottom: 1rem;">
                    <h3>Comment puis-je inscrire mon enfant ?</h3>
                    <p>Vous pouvez remplir notre formulaire d'inscription en ligne sur la page <a href="admission.php"
                            style="color: var(--primary-color);">Inscription</a>, ou nous contacter directement par
                        téléphone ou email.</p>
                </div>
                <div class="card" style="margin-bottom: 1rem;">
                    <h3>Quels sont les documents nécessaires pour l'inscription ?</h3>
                    <p>Les documents nécessaires incluent : acte de naissance, bulletins scolaires, certificat de
                        scolarité, photos d'identité, certificat médical, et photocopie de la pièce d'identité du
                        parent/tuteur.</p>
                </div>
                <div class="card" style="margin-bottom: 1rem;">
                    <h3>Quels sont les horaires d'ouverture ?</h3>
                    <p>L'école est ouverte du lundi au vendredi de 7h30 à 17h00, et le samedi de 8h00 à 12h00. Pour les
                        visites, nous vous recommandons de prendre rendez-vous.</p>
                </div>
                <div class="card">
                    <h3>Proposez-vous des visites de l'établissement ?</h3>
                    <p>Oui, nous organisons régulièrement des journées portes ouvertes et proposons des visites
                        personnalisées sur rendez-vous. Contactez-nous pour planifier votre visite.</p>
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
                         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://www.tiktok.com" target="_blank" aria-label="TikTok">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93v6.14c0 3.48-2.3 6.51-5.69 7.42-3.39.91-7.06-.63-8.83-3.69-1.77-3.07-1.02-6.99 1.83-9.52 2.37-2.11 5.86-2.58 8.78-1.18v4.03c-1.16-.92-2.68-1.25-4.14-.93-1.49.32-2.78 1.34-3.43 2.72-.65 1.39-.46 3.05.5 4.26.96 1.21 2.59 1.79 4.12 1.46 1.53-.33 2.75-1.52 2.94-3.08.02-3.84.02-7.68.02-11.52.02-1.3-.02-2.61.02-3.92z"/></svg>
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
