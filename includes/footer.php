    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3><?= htmlspecialchars($site_params['nom_site'] ?? 'CAPET') ?></h3>
                <p>Complexe d'Apprentissage et de Perfectionnement en Enseignement Technique</p>
                <p><?= htmlspecialchars($site_params['adresse'] ?? 'KEGUE – AGOE, Lomé, Togo') ?></p>
                <p>Créé en 2024</p>
            </div>
            <div class="footer-section">
                <h3>Liens Rapides</h3>
                <ul>
                    <li><a href="<?= SITE_URL ?>/about.html">À propos</a></li>
                    <li><a href="<?= SITE_URL ?>/programs.php">Programmes</a></li>
                    <li><a href="<?= SITE_URL ?>/levels.html">Niveaux</a></li>
                    <li><a href="<?= SITE_URL ?>/admission.php">Inscription</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p>📞 <?= htmlspecialchars($site_params['telephone'] ?? '+228 93 21 85 99') ?></p>
                <p>📞 <?= htmlspecialchars($site_params['telephone2'] ?? '+228 98 91 73 43') ?></p>
                <p>✉️ <?= htmlspecialchars($site_params['email'] ?? 'cpl.capet@gmail.com') ?></p>
                <div class="social-links">
                    <a href="https://www.facebook.com" target="_blank" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    </a>
                    <a href="https://www.instagram.com" target="_blank" aria-label="Instagram">
                         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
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
            <p>&copy; <?= date('Y') ?> CAPET. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- WHATSAPP FLOATING BUTTON -->
    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $site_params['telephone'] ?? '22893218599') ?>?text=Bonjour%2C%20je%20souhaite%20des%20informations%20sur%20l'inscription%20de%20mon%20enfant%20au%20CAPET"
        class="whatsapp-float" target="_blank" aria-label="Contactez-nous sur WhatsApp">
        <svg viewBox="0 0 32 32" fill="currentColor">
            <path d="M16 0C7.164 0 0 7.164 0 16c0 2.828.736 5.484 2.02 7.78L0 32l8.384-2.02C10.68 31.264 13.336 32 16 32c8.836 0 16-7.164 16-16S24.836 0 16 0zm0 29.332c-2.492 0-4.86-.688-6.888-1.98l-.492-.292-5.096 1.228 1.228-5.096-.292-.492C2.688 20.86 2 18.492 2 16 2 8.268 8.268 2 16 2s14 6.268 14 14-6.268 13.332-14 13.332zm7.332-9.332c-.4-.2-2.368-1.168-2.736-1.3-.368-.132-.636-.2-.904.2-.268.4-1.036 1.3-1.268 1.568-.232.268-.468.3-.868.1-.4-.2-1.688-.624-3.216-1.988-1.188-1.06-1.992-2.368-2.224-2.768-.232-.4-.024-.616.176-.816.18-.18.4-.468.6-.7.2-.232.268-.4.4-.668.132-.268.068-.5-.032-.7-.1-.2-.904-2.176-1.236-2.98-.324-.784-.652-.68-.904-.692-.232-.012-.5-.016-.768-.016s-.7.1-1.068.5c-.368.4-1.404 1.372-1.404 3.348s1.436 3.884 1.636 4.152c.2.268 2.828 4.316 6.852 6.052.956.412 1.704.66 2.288.844.96.304 1.836.26 2.528.156.772-.116 2.368-.968 2.7-1.904.332-.936.332-1.74.232-1.904-.1-.164-.368-.264-.768-.464z" />
        </svg>
    </a>

    <!-- BACK TO TOP BUTTON -->
    <button id="backToTop" class="back-to-top" aria-label="Retour en haut">↑</button>

    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
