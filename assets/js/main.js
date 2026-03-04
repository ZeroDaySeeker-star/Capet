/* ============================================
   CAPET - Site Web École Privée
   JavaScript principal - Fonctionnalités
   Version: 2.0 - Production Ready
   ============================================ */

// Mode debug (mettre à false en production)
const DEBUG_MODE = false;

function debugLog(message, data = null) {
    if (DEBUG_MODE) {
        console.log(`[CAPET Debug] ${message}`, data || '');
    }
}

// === MENU MOBILE ===
document.addEventListener('DOMContentLoaded', function () {
    debugLog('DOM Content Loaded - Initialisation...');

    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('nav');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function () {
            nav.classList.toggle('active');
            debugLog('Menu mobile toggled');
        });

        // Fermer le menu quand on clique sur un lien
        const navLinks = nav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                nav.classList.remove('active');
            });
        });
        debugLog('Menu mobile initialisé');
    }

    // === ACTIVE NAV LINK ===
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const navLinks = document.querySelectorAll('nav a');

    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || (currentPage === '' && linkPage === 'index.php')) {
            link.classList.add('active');
        }
    });
    debugLog(`Page active: ${currentPage}`);

    // === VALIDATION FORMULAIRE DE CONTACT ===
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        debugLog('Formulaire de contact trouvé');
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            debugLog('Formulaire de contact soumis');

            if (validateContactForm()) {
                debugLog('Validation réussie, soumission en cours...');
                submitContactForm(contactForm);
            } else {
                debugLog('Validation échouée');
            }
        });
    } else {
        debugLog('Formulaire de contact non trouvé sur cette page');
    }

    // === VALIDATION FORMULAIRE D'INSCRIPTION ===
    const admissionForm = document.getElementById('admissionForm');
    if (admissionForm) {
        debugLog('Formulaire d\'inscription trouvé');
        admissionForm.addEventListener('submit', function (e) {
            e.preventDefault();
            debugLog('Formulaire d\'inscription soumis');

            if (validateAdmissionForm()) {
                debugLog('Validation réussie, soumission en cours...');
                submitAdmissionForm(admissionForm);
            } else {
                debugLog('Validation échouée');
            }
        });
    } else {
        debugLog('Formulaire d\'inscription non trouvé sur cette page');
    }

    // === GALERIE LIGHTBOX ===
    initGallery();

    debugLog('Initialisation terminée');
});

// === VALIDATION FORMULAIRE DE CONTACT ===
function validateContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) {
        console.error('Formulaire de contact non trouvé');
        return false;
    }

    const name = form.querySelector('#name');
    const email = form.querySelector('#email');
    const subject = form.querySelector('#subject');
    const message = form.querySelector('#message');

    let isValid = true;

    // Réinitialiser les erreurs
    clearErrors(form);

    // Validation nom
    if (!name || !name.value.trim()) {
        showFieldError(name, 'Le nom est requis');
        isValid = false;
    }

    // Validation email
    if (!email || !email.value.trim()) {
        showFieldError(email, 'L\'email est requis');
        isValid = false;
    } else if (!isValidEmail(email.value)) {
        showFieldError(email, 'Format d\'email invalide');
        isValid = false;
    }

    // Validation sujet
    if (!subject || !subject.value.trim()) {
        showFieldError(subject, 'Le sujet est requis');
        isValid = false;
    }

    // Validation message
    if (!message || !message.value.trim()) {
        showFieldError(message, 'Le message est requis');
        isValid = false;
    } else if (message.value.trim().length < 10) {
        showFieldError(message, 'Le message doit contenir au moins 10 caractères');
        isValid = false;
    }

    return isValid;
}

// === VALIDATION FORMULAIRE D'INSCRIPTION ===
function validateAdmissionForm() {
    const form = document.getElementById('admissionForm');
    if (!form) {
        console.error('Formulaire d\'inscription non trouvé');
        return false;
    }

    const nom = form.querySelector('#nom');
    const prenom = form.querySelector('#prenom');
    const dateNaissance = form.querySelector('#dateNaissance');
    const lieuNaissance = form.querySelector('#lieuNaissance');
    const niveau = form.querySelector('#niveau');
    const classe = form.querySelector('#classe');
    const parentNom = form.querySelector('#parentNom');
    const parentTel = form.querySelector('#parentTel');
    const parentEmail = form.querySelector('#parentEmail');

    let isValid = true;

    // Réinitialiser les erreurs
    clearErrors(form);

    // Validation nom
    if (!nom || !nom.value.trim()) {
        showFieldError(nom, 'Le nom est requis');
        isValid = false;
    }

    // Validation prénom
    if (!prenom || !prenom.value.trim()) {
        showFieldError(prenom, 'Le prénom est requis');
        isValid = false;
    }

    // Validation date de naissance
    if (!dateNaissance || !dateNaissance.value) {
        showFieldError(dateNaissance, 'La date de naissance est requise');
        isValid = false;
    }

    // Validation lieu de naissance
    if (!lieuNaissance || !lieuNaissance.value.trim()) {
        showFieldError(lieuNaissance, 'Le lieu de naissance est requis');
        isValid = false;
    }

    // Validation niveau
    if (!niveau || !niveau.value) {
        showFieldError(niveau, 'Le niveau est requis');
        isValid = false;
    }

    // Validation classe
    if (!classe || !classe.value.trim()) {
        showFieldError(classe, 'La classe est requise');
        isValid = false;
    }

    // Validation nom du parent
    if (!parentNom || !parentNom.value.trim()) {
        showFieldError(parentNom, 'Le nom du parent est requis');
        isValid = false;
    }

    // Validation téléphone du parent
    if (!parentTel || !parentTel.value.trim()) {
        showFieldError(parentTel, 'Le téléphone du parent est requis');
        isValid = false;
    } else if (!isValidPhone(parentTel.value)) {
        showFieldError(parentTel, 'Format de téléphone invalide');
        isValid = false;
    }

    // Validation email du parent (optionnel mais si rempli, doit être valide)
    if (parentEmail && parentEmail.value.trim() && !isValidEmail(parentEmail.value)) {
        showFieldError(parentEmail, 'Format d\'email invalide');
        isValid = false;
    }

    return isValid;
}

// === FONCTIONS UTILITAIRES ===
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    // Accepte les formats internationaux et locaux
    const phoneRegex = /^[\+]?[0-9\s\-\(\)]{8,}$/;
    return phoneRegex.test(phone);
}

function showFieldError(field, message) {
    if (!field) return;

    const formGroup = field.closest('.form-group');
    if (formGroup) {
        formGroup.classList.add('error');

        // Supprimer l'ancien message d'erreur s'il existe
        const existingError = formGroup.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }

        // Ajouter le nouveau message d'erreur
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        formGroup.appendChild(errorDiv);
    }
}

function clearErrors(form) {
    if (!form) return;

    const errorGroups = form.querySelectorAll('.form-group.error');
    errorGroups.forEach(group => {
        group.classList.remove('error');
        const errorMessage = group.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
    });
}

function showAlert(message, type = 'info') {
    // Utiliser SweetAlert2 si disponible
    if (typeof Swal !== 'undefined') {
        const title = type === 'success' ? 'Succès !' : (type === 'error' ? 'Erreur' : 'Information');
        Swal.fire({
            title: title,
            text: message,
            icon: type,
            confirmButtonText: 'OK',
            confirmButtonColor: '#0d6efd',
            timer: type === 'success' ? 5000 : undefined,
            timerProgressBar: type === 'success'
        });
        return;
    }

    // Fallback : Alertes classiques
    // Supprimer les alertes existantes
    const existingAlerts = document.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());

    // Créer la nouvelle alerte
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.style.cssText = `
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 4px;
        font-size: 14px;
        line-height: 1.5;
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        max-width: 400px;
        animation: slideIn 0.3s ease-out;
    `;

    // Styles selon le type
    if (type === 'success') {
        alertDiv.style.backgroundColor = '#d1fae5';
        alertDiv.style.color = '#065f46';
        alertDiv.style.borderLeft = '5px solid #10b981';
    } else if (type === 'error') {
        alertDiv.style.backgroundColor = '#fee2e2';
        alertDiv.style.color = '#991b1b';
        alertDiv.style.borderLeft = '5px solid #ef4444';
    } else {
        alertDiv.style.backgroundColor = '#dbeafe';
        alertDiv.style.color = '#1e40af';
        alertDiv.style.borderLeft = '5px solid #3b82f6';
    }

    document.body.appendChild(alertDiv);

    // Supprimer l'alerte après 5 secondes
    setTimeout(() => {
        alertDiv.style.animation = 'slideOut 0.3s ease-in forwards';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

// Ajouter les styles d'animation pour le fallback
const styleSheet = document.createElement("style");
styleSheet.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(styleSheet);

// === GALERIE LIGHTBOX ===
function initGallery() {
    const galleryItems = document.querySelectorAll('.gallery-item');

    galleryItems.forEach(item => {
        item.addEventListener('click', function () {
            const img = this.querySelector('img');
            if (img) {
                openLightbox(img.src, img.alt);
            }
        });
    });

    if (galleryItems.length > 0) {
        debugLog(`Galerie initialisée avec ${galleryItems.length} items`);
    }
}

function openLightbox(src, alt) {
    // Créer le lightbox
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        cursor: pointer;
    `;

    const img = document.createElement('img');
    img.src = src;
    img.alt = alt;
    img.style.cssText = `
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    `;

    lightbox.appendChild(img);
    document.body.appendChild(lightbox);

    // Fermer au clic
    lightbox.addEventListener('click', function () {
        if (document.body.contains(lightbox)) {
            document.body.removeChild(lightbox);
        }
    });

    // Fermer avec Échap
    function escHandler(e) {
        if (e.key === 'Escape') {
            if (document.body.contains(lightbox)) {
                document.body.removeChild(lightbox);
            }
            document.removeEventListener('keydown', escHandler);
        }
    }
    document.addEventListener('keydown', escHandler);
}

// === GESTION DES CLASSES PAR NIVEAU ===
function updateClasses() {
    const niveauSelect = document.getElementById('niveau');
    const classeSelect = document.getElementById('classe');

    if (niveauSelect && classeSelect) {
        niveauSelect.addEventListener('change', function () {
            const niveau = this.value;
            classeSelect.innerHTML = '<option value="">Sélectionnez une classe</option>';

            if (niveau === 'primaire') {
                const classes = ['CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2'];
                classes.forEach(classe => {
                    const option = document.createElement('option');
                    option.value = classe;
                    option.textContent = classe;
                    classeSelect.appendChild(option);
                });
            } else if (niveau === 'college') {
                const classes = ['6ème', '5ème', '4ème', '3ème'];
                classes.forEach(classe => {
                    const option = document.createElement('option');
                    option.value = classe;
                    option.textContent = classe;
                    classeSelect.appendChild(option);
                });
            } else if (niveau === 'lycee') {
                const classes = ['2nde', '1ère', 'Terminale'];
                classes.forEach(classe => {
                    const option = document.createElement('option');
                    option.value = classe;
                    option.textContent = classe;
                    classeSelect.appendChild(option);
                });
            }
            debugLog(`Classes mises à jour pour niveau: ${niveau}`);
        });
        debugLog('Gestion des classes initialisée');
    }
}

// Initialiser la gestion des classes
document.addEventListener('DOMContentLoaded', updateClasses);

// === SOUMISSION FORMULAIRE DE CONTACT VIA AJAX ===
function submitContactForm(form) {
    const submitButton = form.querySelector('button[type="submit"]');
    if (!submitButton) {
        console.error('Bouton de soumission non trouvé');
        return;
    }

    const originalButtonText = submitButton.textContent;

    // Désactiver le bouton et afficher un loader
    submitButton.disabled = true;
    submitButton.textContent = 'Envoi en cours...';
    debugLog('Bouton désactivé, préparation des données...');

    // Préparer les données du formulaire
    const formData = new FormData();
    formData.append('nom', form.querySelector('#name')?.value || '');
    formData.append('email', form.querySelector('#email')?.value || '');
    formData.append('telephone', form.querySelector('#phone')?.value || '');
    formData.append('sujet', form.querySelector('#subject')?.value || '');
    formData.append('message', form.querySelector('#message')?.value || '');

    // Ajout CSRF et Honeypot
    formData.append('csrf_token', form.querySelector('input[name="csrf_token"]')?.value || '');
    formData.append('website', form.querySelector('input[name="website"]')?.value || '');

    debugLog('Données préparées', {
        nom: formData.get('nom'),
        email: formData.get('email')
    });

    // Envoyer la requête AJAX
    fetch('api/submit_contact.php', {
        method: 'POST',
        body: formData
    })
        .then(async response => {
            debugLog('Réponse reçue', { status: response.status });

            // Tenter de parser le JSON quelle que soit la réponse
            let data;
            try {
                data = await response.json();
            } catch (e) {
                // Si ce n'est pas du JSON valide
                if (!response.ok) throw new Error(`Erreur serveur (${response.status})`);
                throw new Error('Réponse invalide du serveur');
            }

            if (!response.ok) {
                // Si le serveur renvoie une erreur avec un message
                throw new Error(data.message || `Erreur HTTP ${response.status}`);
            }

            return data;
        })
        .then(data => {
            debugLog('Données JSON reçues', data);

            if (data.success) {
                showAlert(data.message, 'success');
                form.reset();
            } else {
                if (data.errors) {
                    showAlert(data.errors.join('<br>'), 'error');
                } else {
                    showAlert(data.message || 'Une erreur est survenue', 'error');
                }
            }
        })
        .catch(error => {
            console.error('Erreur AJAX:', error);
            debugLog('Erreur lors de la soumission', error);
            showAlert(error.message, 'error');
        })
        .finally(() => {
            // Réactiver le bouton
            submitButton.disabled = false;
            submitButton.textContent = originalButtonText;
            debugLog('Bouton réactivé');
        });
}

// === SOUMISSION FORMULAIRE D'INSCRIPTION VIA AJAX ===
function submitAdmissionForm(form) {
    const submitButton = form.querySelector('button[type="submit"]');
    if (!submitButton) {
        console.error('Bouton de soumission non trouvé');
        return;
    }

    const originalButtonText = submitButton.textContent;

    // Désactiver le bouton et afficher un loader
    submitButton.disabled = true;
    submitButton.textContent = 'Envoi en cours...';
    debugLog('Bouton désactivé, préparation des données...');

    // Préparer les données du formulaire
    const formData = new FormData();

    // Informations élève
    formData.append('nom', form.querySelector('#nom')?.value || '');
    formData.append('prenom', form.querySelector('#prenom')?.value || '');
    formData.append('dateNaissance', form.querySelector('#dateNaissance')?.value || '');
    formData.append('lieuNaissance', form.querySelector('#lieuNaissance')?.value || '');
    formData.append('sexe', form.querySelector('#sexe')?.value || '');
    formData.append('nationalite', form.querySelector('#nationalite')?.value || '');
    formData.append('adresse', form.querySelector('#adresse')?.value || '');

    // Niveau et classe
    formData.append('niveau', form.querySelector('#niveau')?.value || '');
    formData.append('classe', form.querySelector('#classe')?.value || '');
    formData.append('etablissementPrecedent', form.querySelector('#etablissementPrecedent')?.value || '');

    // Informations parent/tuteur
    formData.append('parentNom', form.querySelector('#parentNom')?.value || '');
    formData.append('parentLien', form.querySelector('#parentLien')?.value || '');
    formData.append('parentTel', form.querySelector('#parentTel')?.value || '');
    formData.append('parentEmail', form.querySelector('#parentEmail')?.value || '');
    formData.append('parentProfession', form.querySelector('#parentProfession')?.value || '');

    // Ajout CSRF et Honeypot
    formData.append('csrf_token', form.querySelector('input[name="csrf_token"]')?.value || '');
    formData.append('website', form.querySelector('input[name="website"]')?.value || '');

    // Informations complémentaires
    formData.append('allergies', form.querySelector('#allergies')?.value || '');
    formData.append('remarques', form.querySelector('#remarques')?.value || '');

    debugLog('Données préparées', {
        nom: formData.get('nom'),
        prenom: formData.get('prenom'),
        niveau: formData.get('niveau')
    });

    // Envoyer la requête AJAX
    fetch('api/submit_admission.php', {
        method: 'POST',
        body: formData
    })
        .then(async response => {
            debugLog('Réponse reçue', { status: response.status });

            // Tenter de parser le JSON quelle que soit la réponse
            let data;
            try {
                data = await response.json();
            } catch (e) {
                // Si ce n'est pas du JSON valide (ex: erreur 500 HTML)
                if (!response.ok) throw new Error(`Erreur serveur (${response.status})`);
                throw new Error('Réponse invalide du serveur');
            }

            if (!response.ok) {
                // Si le serveur renvoie une erreur (400, 403, 500) avec un message
                throw new Error(data.message || `Erreur HTTP ${response.status}`);
            }

            return data;
        })
        .then(data => {
            debugLog('Données JSON reçues', data);

            if (data.success) {
                showAlert(data.message, 'success');
                form.reset();
                // Réinitialiser le select des classes
                const classeSelect = form.querySelector('#classe');
                if (classeSelect) {
                    classeSelect.innerHTML = '<option value="">Sélectionnez d\'abord un niveau</option>';
                }
            } else {
                if (data.errors) {
                    showAlert(data.errors.join('<br>'), 'error');
                } else {
                    showAlert(data.message || 'Une erreur est survenue', 'error');
                }
            }
        })
        .catch(error => {
            console.error('Erreur AJAX:', error);
            debugLog('Erreur lors de la soumission', error);
            showAlert(error.message, 'error');
        })
        .finally(() => {
            // Réactiver le bouton
            submitButton.disabled = false;
            submitButton.textContent = originalButtonText;
            debugLog('Bouton réactivé');
        });
}

// === BACK TO TOP BUTTON ===
const backToTopButton = document.getElementById('backToTop');

if (backToTopButton) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopButton.classList.add('visible');
        } else {
            backToTopButton.classList.remove('visible');
        }
    });

    backToTopButton.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// === SCROLL ANIMATIONS ===
document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.card, .section-title, .hero-content > *');

    if (animatedElements.length > 0) {
        // Ajouter la classe de base
        animatedElements.forEach(el => {
            el.classList.add('fade-in-up');
        });

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        animatedElements.forEach(el => {
            observer.observe(el);
        });
        debugLog(`Animations initialisées sur ${animatedElements.length} éléments`);
    }
});
