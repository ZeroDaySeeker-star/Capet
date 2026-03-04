# 🚀 Guide de Déploiement - Site CAPET

## Prérequis Serveur

### Configuration Minimale
- **PHP:** Version 7.4 ou supérieure
- **MySQL:** Version 5.7 ou supérieure
- **Apache:** Version 2.4 avec modules:
  - mod_rewrite
  - mod_headers
  - mod_deflate
  - mod_expires
- **Espace disque:** 500 MB minimum
- **Mémoire PHP:** 128 MB minimum

### Vérifier la Configuration
```bash
php -v
mysql --version
apache2 -v
```

---

## 📦 Étape 1: Préparation des Fichiers

### 1.1 Télécharger le Projet
```bash
# Si utilisant Git
git clone [URL_DU_REPO] capet
cd capet

# Ou copier les fichiers manuellement via FTP
```

### 1.2 Configurer les Variables d'Environnement
```bash
# Copier le template
cp .env.example .env

# Éditer avec vos valeurs
nano .env
```

**Exemple de configuration `.env`:**
```env
DB_HOST=localhost
DB_NAME=capet_db
DB_USER=capet_user
DB_PASSWORD=VotreMotDePasseSecurise123!

SITE_URL=https://www.capet.tg
SITE_NAME=CAPET
SITE_EMAIL=cpl.capet@gmail.com

WHATSAPP_NUMBER=22893218599

DEBUG_MODE=false
```

### 1.3 Configurer les Permissions
```bash
# Dossier uploads en écriture
chmod 755 uploads/

# Fichiers de configuration en lecture seule
chmod 644 config/*.php
chmod 644 .env

# .htaccess en lecture seule
chmod 644 .htaccess
```

---

## 🗄️ Étape 2: Configuration Base de Données

### 2.1 Créer la Base de Données
```sql
CREATE DATABASE capet_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2.2 Créer l'Utilisateur
```sql
CREATE USER 'capet_user'@'localhost' IDENTIFIED BY 'VotreMotDePasseSecurise123!';
GRANT ALL PRIVILEGES ON capet_db.* TO 'capet_user'@'localhost';
FLUSH PRIVILEGES;
```

### 2.3 Importer le Schéma
```bash
# Importer le schéma principal
mysql -u capet_user -p capet_db < sql/schema.sql

# Importer la table inscriptions
mysql -u capet_user -p capet_db < sql/add_inscriptions_table.sql
```

### 2.4 Vérifier les Tables
```sql
USE capet_db;
SHOW TABLES;

-- Devrait afficher:
-- admins
-- actualites
-- programmes
-- messages_contact
-- galerie
-- sections_page
-- parametres
-- inscriptions
```

### 2.5 Créer l'Administrateur
```sql
-- Mot de passe par défaut: admin123 (À CHANGER!)
INSERT INTO admins (username, password, email, nom, prenom) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cpl.capet@gmail.com', 'Admin', 'CAPET');
```

---

## 🔧 Étape 3: Configuration Apache

### 3.1 Vérifier .htaccess
Le fichier `.htaccess` doit être à la racine du site. Vérifier qu'il est bien chargé:
```bash
# Tester la configuration Apache
apache2ctl configtest
```

### 3.2 Activer les Modules Requis
```bash
sudo a2enmod rewrite
sudo a2enmod headers
sudo a2enmod deflate
sudo a2enmod expires
sudo systemctl restart apache2
```

### 3.3 Configurer le VirtualHost
```apache
<VirtualHost *:80>
    ServerName www.capet.tg
    ServerAlias capet.tg
    DocumentRoot /var/www/capet
    
    <Directory /var/www/capet>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/capet_error.log
    CustomLog ${APACHE_LOG_DIR}/capet_access.log combined
</VirtualHost>
```

---

## 🔒 Étape 4: Configuration SSL (HTTPS)

### 4.1 Installer Certbot (Let's Encrypt)
```bash
sudo apt update
sudo apt install certbot python3-certbot-apache
```

### 4.2 Obtenir le Certificat
```bash
sudo certbot --apache -d capet.tg -d www.capet.tg
```

### 4.3 Activer HSTS
Après configuration SSL, décommenter dans `.htaccess`:
```apache
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
```

### 4.4 Activer Redirection HTTPS
Décommenter dans `.htaccess`:
```apache
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## ✅ Étape 5: Tests Post-Déploiement

### 5.1 Test de Connectivité
```bash
curl -I https://www.capet.tg
# Devrait retourner: HTTP/2 200
```

### 5.2 Test des Formulaires

**Formulaire Contact:**
1. Ouvrir `https://www.capet.tg/contact.html`
2. Remplir tous les champs requis
3. Soumettre
4. Vérifier message de succès
5. Vérifier dans BDD:
```sql
SELECT * FROM messages_contact ORDER BY id DESC LIMIT 1;
```

**Formulaire Inscription:**
1. Ouvrir `https://www.capet.tg/admission.html`
2. Remplir tous les champs requis
3. Soumettre
4. Vérifier message de succès
5. Vérifier dans BDD:
```sql
SELECT * FROM inscriptions ORDER BY id DESC LIMIT 1;
```

### 5.3 Test de Sécurité

**Test XSS (doit échouer):**
```
Nom: <script>alert('XSS')</script>
```
Le script ne doit PAS s'exécuter.

**Test Accès Dossiers Sensibles:**
```bash
curl https://www.capet.tg/config/database.php
# Devrait retourner: 403 Forbidden

curl https://www.capet.tg/sql/schema.sql
# Devrait retourner: 403 Forbidden
```

### 5.4 Test Performance
```bash
# Tester temps de chargement
curl -o /dev/null -s -w 'Total: %{time_total}s\n' https://www.capet.tg/
# Devrait être < 3 secondes
```

### 5.5 Test Responsive
- Ouvrir DevTools (F12)
- Tester tailles: 320px, 768px, 1280px
- Vérifier menu mobile fonctionne
- Vérifier pas de débordement horizontal

---

## 📊 Étape 6: Monitoring et Analytics

### 6.1 Google Analytics
1. Créer compte Google Analytics
2. Obtenir ID de suivi (ex: G-XXXXXXXXXX)
3. Ajouter dans toutes les pages avant `</head>`:
```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>
```

### 6.2 Google Search Console
1. Aller sur https://search.google.com/search-console
2. Ajouter propriété: `https://www.capet.tg`
3. Vérifier propriété (méthode DNS ou fichier HTML)
4. Soumettre sitemap: `https://www.capet.tg/sitemap.xml`

### 6.3 Uptime Monitoring
1. Créer compte UptimeRobot (gratuit)
2. Ajouter monitor: `https://www.capet.tg`
3. Configurer alertes email

---

## 🔄 Étape 7: Backup et Maintenance

### 7.1 Script de Backup Automatique
```bash
#!/bin/bash
# backup.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/backups/capet"
DB_NAME="capet_db"
DB_USER="capet_user"
DB_PASS="VotreMotDePasseSecurise123!"

# Créer dossier backup
mkdir -p $BACKUP_DIR

# Backup base de données
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Backup fichiers uploads
tar -czf $BACKUP_DIR/uploads_$DATE.tar.gz /var/www/capet/uploads/

# Garder seulement les 30 derniers backups
find $BACKUP_DIR -name "*.gz" -mtime +30 -delete

echo "Backup completed: $DATE"
```

### 7.2 Configurer Cron
```bash
# Éditer crontab
crontab -e

# Ajouter backup quotidien à 2h du matin
0 2 * * * /path/to/backup.sh >> /var/log/capet_backup.log 2>&1
```

### 7.3 Restauration
```bash
# Restaurer base de données
gunzip < db_20260211_020000.sql.gz | mysql -u capet_user -p capet_db

# Restaurer uploads
tar -xzf uploads_20260211_020000.tar.gz -C /var/www/capet/
```

---

## 🚨 Dépannage

### Problème: Formulaires ne fonctionnent pas

**Solution 1: Vérifier JavaScript**
```bash
# Ouvrir console navigateur (F12)
# Chercher erreurs en rouge
```

**Solution 2: Activer Debug Mode**
```javascript
// Dans assets/js/main.js, ligne 8
const DEBUG_MODE = true;
```

**Solution 3: Vérifier API**
```bash
curl -X POST https://www.capet.tg/api/submit_contact.php \
  -F "nom=Test" \
  -F "email=test@example.com" \
  -F "telephone=12345678" \
  -F "sujet=test" \
  -F "message=Test message"
```

### Problème: Erreur 500

**Vérifier logs Apache:**
```bash
tail -f /var/log/apache2/capet_error.log
```

**Vérifier logs PHP:**
```bash
tail -f /var/log/php/error.log
```

### Problème: Base de données inaccessible

**Vérifier connexion:**
```bash
mysql -u capet_user -p capet_db
```

**Vérifier config:**
```bash
cat config/database.php
```

### Problème: .htaccess ignoré

**Vérifier AllowOverride:**
```apache
<Directory /var/www/capet>
    AllowOverride All  # Doit être "All" et non "None"
</Directory>
```

---

## 📝 Checklist Finale

### Avant Mise en Ligne
- [ ] `.env` configuré avec vraies valeurs
- [ ] Base de données créée et importée
- [ ] Utilisateur admin créé
- [ ] Mot de passe admin changé
- [ ] Permissions fichiers configurées
- [ ] SSL/HTTPS activé
- [ ] HSTS activé
- [ ] Redirection HTTP→HTTPS activée
- [ ] Formulaires testés
- [ ] Sécurité testée (XSS, SQL injection)
- [ ] Performance testée (< 3s)
- [ ] Responsive testé
- [ ] DEBUG_MODE = false
- [ ] Backup configuré

### Après Mise en Ligne
- [ ] Google Analytics configuré
- [ ] Google Search Console configuré
- [ ] Sitemap soumis
- [ ] Uptime monitoring configuré
- [ ] Tests utilisateur réels
- [ ] Vérification emails reçus
- [ ] Tests sur différents navigateurs
- [ ] Tests sur différents appareils

---

## 📞 Support

**Email:** cpl.capet@gmail.com  
**WhatsApp:** +228 93 21 85 99  
**Documentation:** Ce guide + `audit_report.md`

---

**Dernière mise à jour:** 11 février 2026  
**Version:** 1.0
