# Site Web CAPET - École Privée à Lomé, Togo

Site web vitrine professionnel pour le **Complexe d'Apprentissage et de Perfectionnement en Enseignement Technique (CAPET)**, une école privée située à KEGUE – AGOE, Lomé, Togo.

## 📋 Description

Ce site web présente l'établissement CAPET, ses programmes éducatifs, ses niveaux d'enseignement (Primaire, Collège, Lycée) et facilite les inscriptions scolaires. Il a été conçu pour être moderne, responsive et facilement déployable.

## 🎯 Caractéristiques

- ✅ **10 pages HTML complètes** avec contenu professionnel
- ✅ **Design moderne et responsive** (mobile, tablette, desktop)
- ✅ **Formulaires fonctionnels** avec validation JavaScript
- ✅ **Navigation cohérente** entre toutes les pages
- ✅ **SEO optimisé** (meta tags, hiérarchie des titres)
- ✅ **Accessibilité de base** (balises sémantiques, contrastes)
- ✅ **Code propre et commenté**

## 📁 Structure du Projet

```
capet-site/
│
├── index.html              # Page d'accueil
├── about.html              # À propos de l'école
├── director.html           # Mot du directeur
├── programs.html           # Programmes & filières
├── levels.html             # Niveaux & classes
├── admission.html          # Formulaire d'inscription
├── news.html               # Actualités & événements
├── gallery.html            # Galerie photos
├── results.html            # Résultats académiques
├── contact.html            # Contact + Google Maps
│
├── assets/
│   ├── css/
│   │   └── style.css      # Styles principaux
│   ├── js/
│   │   └── main.js        # JavaScript principal
│   └── images/            # Dossier pour les images
│
└── README.md              # Documentation
```

## 🚀 Installation et Utilisation

### Prérequis

Aucun prérequis particulier. Le site utilise uniquement HTML, CSS et JavaScript vanilla (pas de framework, pas de backend).

### Démarrage

1. **Cloner ou télécharger le projet**
   ```bash
   # Si vous avez le projet en local, ouvrez simplement index.html dans votre navigateur
   ```

2. **Ouvrir le site**
   - Ouvrez `index.html` dans votre navigateur web
   - Ou utilisez un serveur local (recommandé) :
     ```bash
     # Avec Python
     python -m http.server 8000
     
     # Avec Node.js (http-server)
     npx http-server
     
     # Avec PHP
     php -S localhost:8000
     ```

3. **Accéder au site**
   - Ouvrez votre navigateur et allez sur `http://localhost:8000`

## 📄 Pages Disponibles

| Page | Description |
|------|-------------|
| **index.html** | Page d'accueil avec présentation générale |
| **about.html** | Présentation détaillée de l'école, mission, valeurs |
| **director.html** | Message de la direction |
| **programs.html** | Programmes et filières par niveau |
| **levels.html** | Détails des niveaux (Primaire, Collège, Lycée) |
| **admission.html** | Formulaire d'inscription en ligne |
| **news.html** | Actualités et événements de l'école |
| **gallery.html** | Galerie photos avec filtres |
| **results.html** | Résultats académiques et palmarès |
| **contact.html** | Formulaire de contact + plan d'accès |

## 🎨 Personnalisation

### Couleurs

Les couleurs principales sont définies dans `assets/css/style.css` via les variables CSS :

```css
:root {
    --primary-color: #1e3a8a;    /* Bleu institutionnel */
    --secondary-color: #3b82f6;   /* Bleu clair */
    --accent-color: #f59e0b;      /* Orange/Or */
    --success-color: #10b981;     /* Vert */
    /* ... */
}
```

### Images

Pour ajouter des images réelles :
1. Placez vos images dans `assets/images/`
2. Remplacez les placeholders dans `gallery.html` par des balises `<img>`
3. Ajoutez un logo dans le header si nécessaire

### Google Maps

Pour intégrer une vraie carte Google Maps dans `contact.html` :
1. Allez sur [Google Maps](https://www.google.com/maps)
2. Recherchez l'adresse : "KEGUE AGOE, Lomé, Togo"
3. Cliquez sur "Partager" → "Intégrer une carte"
4. Copiez le code iframe et remplacez le placeholder dans `contact.html`

## 📝 Formulaires

### Formulaire de Contact (`contact.html`)
- Validation JavaScript côté client
- Champs : nom, email, téléphone, sujet, message
- Message de confirmation après soumission

### Formulaire d'Inscription (`admission.html`)
- Validation complète des champs
- Gestion dynamique des classes selon le niveau sélectionné
- Liste des documents à fournir

**Note :** Les formulaires sont actuellement en mode simulation. Pour un déploiement réel, vous devrez :
- Configurer un backend (PHP, Node.js, etc.)
- Ou utiliser un service de formulaire (Formspree, Netlify Forms, etc.)

## 🔧 Technologies Utilisées

- **HTML5** : Structure sémantique
- **CSS3** : Flexbox, Grid, Variables CSS, Responsive Design
- **JavaScript (Vanilla)** : Validation de formulaires, menu mobile, galerie

## 📱 Responsive Design

Le site est entièrement responsive avec des breakpoints pour :
- **Mobile** : < 480px
- **Tablette** : 480px - 768px
- **Desktop** : > 768px

## 🌐 Multilingue

Le site est actuellement en français. La structure est prête pour l'ajout d'une version anglaise :
- Créer des versions `*-en.html` des pages
- Ajouter un sélecteur de langue dans le header

## 📞 Informations de Contact

- **Téléphones** : +228 93 21 85 99 / +228 98 91 73 43
- **Email** : cpl.capet@gmail.com
- **Adresse** : KEGUE – AGOE, Lomé, Togo
- **Réseaux sociaux** : Facebook, Instagram, TikTok

## 🚀 Déploiement

### Options de Déploiement

1. **GitHub Pages** (gratuit)
   - Créez un repository GitHub
   - Activez GitHub Pages dans les paramètres
   - Le site sera accessible à `https://votre-username.github.io/capet-site`

2. **Netlify** (gratuit)
   - Glissez-déposez le dossier ou connectez votre repository Git
   - Déploiement automatique

3. **Vercel** (gratuit)
   - Similaire à Netlify, très simple à utiliser

4. **Hébergement Web Classique**
   - Téléversez tous les fichiers via FTP
   - Assurez-vous que `index.html` est à la racine

## 📋 Checklist de Déploiement

Avant de déployer le site en production :

- [ ] Remplacer les images placeholders par de vraies photos
- [ ] Intégrer une vraie carte Google Maps
- [ ] Configurer les formulaires avec un backend ou service externe
- [ ] Vérifier tous les liens internes
- [ ] Tester sur différents navigateurs (Chrome, Firefox, Safari, Edge)
- [ ] Tester la responsivité sur mobile et tablette
- [ ] Vérifier les meta descriptions pour le SEO
- [ ] Ajouter un favicon
- [ ] Configurer les liens des réseaux sociaux (actuellement en `#`)

## 🐛 Résolution de Problèmes

### Les formulaires ne fonctionnent pas
- Les formulaires sont en mode simulation. Configurez un backend pour les rendre fonctionnels.

### Les images ne s'affichent pas
- Vérifiez que les images sont dans `assets/images/`
- Vérifiez les chemins dans le code HTML

### Le menu mobile ne s'ouvre pas
- Vérifiez que `main.js` est bien chargé
- Ouvrez la console du navigateur pour voir les erreurs éventuelles

## 📄 Licence

Ce projet a été créé pour le CAPET. Tous droits réservés.

## 👨‍💻 Support

Pour toute question ou problème :
- Email : cpl.capet@gmail.com
- Téléphone : +228 93 21 85 99

---

**Créé en 2024 pour le CAPET - Complexe d'Apprentissage et de Perfectionnement en Enseignement Technique**
