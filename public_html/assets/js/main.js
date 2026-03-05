/* ============================================
   CAPET - Site Web École Privée
   JavaScript principal - Fonctionnalités
   Version: 2.1 - Production Ready
   ============================================ */

// Mode debug (mettre à true uniquement en développement local)
const DEBUG_MODE = false;

function debugLog(message, data = null) {
    if (DEBUG_MODE) {
        console.log(`[CAPET Debug] ${message}`, data || '');
    }
}

// ============================================================
// === INITIALISATION PRINCIPALE (DOMContentLoaded unique) ===
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
    debugLog('DOM Content Loaded - Initialisation...');

    // --- MENU MOBILE ---
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('nav');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function () {
            nav.classList.toggle('active');
            // Accessibilité : aria-expanded
            const expanded = nav.classList.contains('active');
            menuToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            debugLog('Menu mobile toggled');
        });

        // Fermer le menu quand on clique sur un lien
        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
                nav.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
        debugLog('Menu mobile initialisé');
    }

    // --- ACTIVE NAV LINK (correction : une seule déclaration de navLinks) ---
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('nav a').forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || (currentPage === '' && linkPage === 'index.php')) {
            link.classList.add('active');
        }
    });
    debugLog(`Page active: ${currentPage}`);

    // --- FORMULAIRE CONTACT ---
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateContactForm()) {
                submitContactForm(contactForm);
            }
        });
    }

    // --- FORMULAIRE INSCRIPTION ---
    const admissionForm = document.getElementById('admissionForm');
    if (admissionForm) {
        admissionForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateAdmissionForm()) {
                submitAdmissionForm(admissionForm);
            }
        });
    }

    // --- GESTION CLASSES PAR NIVEAU (formulaire inscription) ---
    const niveauSelect = document.getElementById('niveau');
    const classeSelect = document.getElementById('classe');
    if (niveauSelect && classeSelect) {
        niveauSelect.addEventListener('change', function () {
            const niveau = this.value;
            classeSelect.innerHTML = '<option value="">Sélectionnez une classe</option>';
            const classesMap = {
                primaire: ['CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2'],
                college:  ['6ème', '5ème', '4ème', '3ème'],
                lycee:    ['2nde', '1ère', 'Terminale']
            };
            (classesMap[niveau] || []).forEach(cls => {
                const option = document.createElement('option');
                option.value = cls;
                option.textContent = cls;
                classeSelect.appendChild(option);
            });
            debugLog(`Classes mises à jour pour niveau: ${niveau}`);
        });
    }

    // --- GALERIE LIGHTBOX ---
    initGallery();

    // --- SCROLL ANIMATIONS (IntersectionObserver) ---
    const animatedEls = document.querySelectorAll('.card, .section-title, .hero-content > *');
    if (animatedEls.length > 0 && 'IntersectionObserver' in window) {
        animatedEls.forEach(el => el.classList.add('fade-in-up'));

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        animatedEls.forEach(el => observer.observe(el));
        debugLog(`Animations initialisées sur ${animatedEls.length} éléments`);
    }

    debugLog('Initialisation terminée');
});

// ============================================================
// === BACK TO TOP BUTTON (exécuté au chargement du script) ===
// ============================================================
(function () {
    const btn = document.getElementById('backToTop');
    if (!btn) return;
    window.addEventListener('scroll', () => {
        btn.classList.toggle('visible', window.scrollY > 300);
    }, { passive: true });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();

// ============================================================
// === VALIDATION FORMULAIRE DE CONTACT ===
// ============================================================
function validateContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return false;

    clearErrors(form);
    let isValid = true;

    const name    = form.querySelector('#name');
    const email   = form.querySelector('#email');
    const subject = form.querySelector('#subject');
    const message = form.querySelector('#message');

    if (!name?.value.trim())              { showFieldError(name, 'Le nom est requis'); isValid = false; }
    if (!email?.value.trim())             { showFieldError(email, "L'email est requis"); isValid = false; }
    else if (!isValidEmail(email.value))  { showFieldError(email, "Format d'email invalide"); isValid = false; }
    if (!subject?.value.trim())           { showFieldError(subject, 'Le sujet est requis'); isValid = false; }
    if (!message?.value.trim())           { showFieldError(message, 'Le message est requis'); isValid = false; }
    else if (message.value.trim().length < 10) { showFieldError(message, 'Le message doit contenir au moins 10 caractères'); isValid = false; }

    return isValid;
}

// ============================================================
// === VALIDATION FORMULAIRE D'INSCRIPTION ===
// ============================================================
function validateAdmissionForm() {
    const form = document.getElementById('admissionForm');
    if (!form) return false;

    clearErrors(form);
    let isValid = true;

    const fields = [
        { id: '#nom',              msg: 'Le nom est requis' },
        { id: '#prenom',           msg: 'Le prénom est requis' },
        { id: '#dateNaissance',    msg: 'La date de naissance est requise' },
        { id: '#lieuNaissance',    msg: 'Le lieu de naissance est requis' },
        { id: '#niveau',           msg: 'Le niveau est requis' },
        { id: '#classe',           msg: 'La classe est requise' },
        { id: '#parentNom',        msg: 'Le nom du parent est requis' },
        { id: '#parentTel',        msg: 'Le téléphone du parent est requis' }
    ];

    fields.forEach(({ id, msg }) => {
        const el = form.querySelector(id);
        if (!el?.value.trim()) { showFieldError(el, msg); isValid = false; }
    });

    const parentTel   = form.querySelector('#parentTel');
    const parentEmail = form.querySelector('#parentEmail');

    if (parentTel?.value.trim() && !isValidPhone(parentTel.value)) {
        showFieldError(parentTel, 'Format de téléphone invalide');
        isValid = false;
    }
    if (parentEmail?.value.trim() && !isValidEmail(parentEmail.value)) {
        showFieldError(parentEmail, "Format d'email invalide");
        isValid = false;
    }

    return isValid;
}

// ============================================================
// === FONCTIONS UTILITAIRES ===
// ============================================================
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
    return /^[\+]?[0-9\s\-\(\)]{8,}$/.test(phone);
}

function showFieldError(field, message) {
    if (!field) return;
    const formGroup = field.closest('.form-group');
    if (!formGroup) return;
    formGroup.classList.add('error');
    formGroup.querySelector('.error-message')?.remove();
    const div = document.createElement('div');
    div.className = 'error-message';
    div.textContent = message;
    formGroup.appendChild(div);
}

function clearErrors(form) {
    if (!form) return;
    form.querySelectorAll('.form-group.error').forEach(group => {
        group.classList.remove('error');
        group.querySelector('.error-message')?.remove();
    });
}

function showAlert(message, type = 'info') {
    // Supprimer les alertes existantes
    document.querySelectorAll('.alert').forEach(a => a.remove());

    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;

    const colors = {
        success: { bg: '#d1fae5', color: '#065f46', border: '#10b981' },
        error:   { bg: '#fee2e2', color: '#991b1b', border: '#ef4444' },
        info:    { bg: '#dbeafe', color: '#1e40af', border: '#3b82f6' }
    };
    const c = colors[type] || colors.info;

    Object.assign(alertDiv.style, {
        padding: '15px 20px',
        marginBottom: '20px',
        borderRadius: '8px',
        fontSize: '14px',
        lineHeight: '1.5',
        position: 'fixed',
        top: '20px',
        right: '20px',
        zIndex: '9999',
        boxShadow: '0 4px 12px rgba(0,0,0,0.15)',
        maxWidth: '400px',
        animation: 'slideIn 0.3s ease-out',
        backgroundColor: c.bg,
        color: c.color,
        borderLeft: `5px solid ${c.border}`
    });

    alertDiv.textContent = message;
    document.body.appendChild(alertDiv);

    setTimeout(() => {
        alertDiv.style.animation = 'slideOut 0.3s ease-in forwards';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

// ============================================================
// === GALERIE LIGHTBOX ===
// ============================================================
function initGallery() {
    document.querySelectorAll('.gallery-item').forEach(item => {
        item.addEventListener('click', function () {
            const img = this.querySelector('img');
            if (img) openLightbox(img.src, img.alt);
        });
    });
}

function openLightbox(src, alt) {
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox-overlay';
    Object.assign(lightbox.style, {
        position: 'fixed', top: 0, left: 0, width: '100%', height: '100%',
        backgroundColor: 'rgba(0,0,0,0.92)', display: 'flex',
        alignItems: 'center', justifyContent: 'center', zIndex: '10000', cursor: 'pointer'
    });

    const img = document.createElement('img');
    img.src = src;
    img.alt = alt;
    Object.assign(img.style, { maxWidth: '90%', maxHeight: '90vh', objectFit: 'contain', borderRadius: '8px' });

    lightbox.appendChild(img);
    document.body.appendChild(lightbox);
    document.body.style.overflow = 'hidden';

    const close = () => {
        document.body.removeChild(lightbox);
        document.body.style.overflow = '';
        document.removeEventListener('keydown', escHandler);
    };

    lightbox.addEventListener('click', close);

    function escHandler(e) { if (e.key === 'Escape') close(); }
    document.addEventListener('keydown', escHandler);
}

// ============================================================
// === SOUMISSION FORMULAIRE CONTACT (AJAX) ===
// ============================================================
function submitContactForm(form) {
    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Envoi en cours…';

    const formData = new FormData();
    formData.append('nom',       form.querySelector('#name')?.value    || '');
    formData.append('email',     form.querySelector('#email')?.value   || '');
    formData.append('telephone', form.querySelector('#phone')?.value   || '');
    formData.append('sujet',     form.querySelector('#subject')?.value || '');
    formData.append('message',   form.querySelector('#message')?.value || '');
    formData.append('csrf_token', form.querySelector('input[name="csrf_token"]')?.value || '');
    formData.append('website',    form.querySelector('input[name="website"]')?.value    || '');

    fetch('api/submit_contact.php', { method: 'POST', body: formData })
        .then(async res => {
            let data;
            try { data = await res.json(); } catch { throw new Error(`Erreur serveur (${res.status})`); }
            if (!res.ok) throw new Error(data.message || `Erreur HTTP ${res.status}`);
            return data;
        })
        .then(data => {
            if (data.success) { showAlert(data.message, 'success'); form.reset(); }
            else { showAlert(data.errors?.join(', ') || data.message || 'Erreur inconnue', 'error'); }
        })
        .catch(err => { showAlert(err.message, 'error'); })
        .finally(() => { btn.disabled = false; btn.textContent = originalText; });
}

// ============================================================
// === SOUMISSION FORMULAIRE INSCRIPTION (AJAX) ===
// ============================================================
function submitAdmissionForm(form) {
    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Envoi en cours…';

    const fields = [
        'nom','prenom','dateNaissance','lieuNaissance','sexe','nationalite','adresse',
        'niveau','classe','etablissementPrecedent',
        'parentNom','parentLien','parentTel','parentEmail','parentProfession',
        'allergies','remarques'
    ];
    const formData = new FormData();
    fields.forEach(f => formData.append(f, form.querySelector(`#${f}`)?.value || ''));
    formData.append('csrf_token', form.querySelector('input[name="csrf_token"]')?.value || '');
    formData.append('website',    form.querySelector('input[name="website"]')?.value    || '');

    fetch('api/submit_admission.php', { method: 'POST', body: formData })
        .then(async res => {
            let data;
            try { data = await res.json(); } catch { throw new Error(`Erreur serveur (${res.status})`); }
            if (!res.ok) throw new Error(data.message || `Erreur HTTP ${res.status}`);
            return data;
        })
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                form.reset();
                const classeSelect = form.querySelector('#classe');
                if (classeSelect) classeSelect.innerHTML = "<option value=''>Sélectionnez d'abord un niveau</option>";
            } else {
                showAlert(data.errors?.join(', ') || data.message || 'Erreur inconnue', 'error');
            }
        })
        .catch(err => { showAlert(err.message, 'error'); })
        .finally(() => { btn.disabled = false; btn.textContent = originalText; });
}
