# SCHOLIA - Trombinoscope Étudiant

Site web complet pour l'école SCHOLIA avec un trombinoscope dynamique des étudiants.

## 🎯 Projet

Site web moderne et responsive pour l'école SCHOLIA (École de Commerce & Informatique à Thiais) avec :
- Frontend : HTML + CSS + JavaScript
- Backend : PHP (sans framework)
- Base de données : MySQL
- Trombinoscope dynamique avec CRUD complet

## 🎨 Design

- **Couleurs** :
  - Orange : `#F35F34`
  - Violet foncé : `#2F294D`
  - Blanc / gris clair pour le fond
- **Style** : Moderne et épuré, responsive, animations CSS

## 📁 Structure du projet

```
/project
├── css/
│   └── style.css              # Feuille de style principale
├── js/
│   └── script.js              # Interactions JavaScript
├── images/                    # Images du site
├── includes/
│   ├── header.php            # En-tête commun
│   ├── footer.php            # Pied de page commun
│   └── db.php                # Connexion à la base de données
├── index.php                  # Page d'accueil
├── presentation.php           # Page présentation
├── promo.php                  # Trombinoscope
├── contact.php                # Contact
├── admin.php                  # Administration CRUD
├── database.sql               # Script SQL
└── README.md                  # Documentation
```

## 🚀 Installation

### Prérequis

- XAMPP/WAMP/MAMP (ou serveur web avec PHP et MySQL)
- PHP 7.4+
- MySQL 5.7+

### Étapes d'installation

1. **Placer le projet** :
   ```bash
   Copier le dossier dans htdocs (XAMPP) ou www (WAMP)
   ```

2. **Créer la base de données** :
   - Ouvrir phpMyAdmin
   - Importer le fichier `database.sql`
   OU exécuter manuellement le script SQL

3. **Configurer la connexion** (si nécessaire) :
   - Modifier `includes/db.php` avec vos identifiants MySQL
   ```php
   $host = 'localhost';
   $dbname = 'scholia_trombinoscope';
   $username = 'root';
   $password = ''; // Votre mot de passe MySQL
   ```

4. **Lancer le serveur** :
   - Démarrer Apache et MySQL via XAMPP
   - Accéder au site : `http://localhost/Trombinoscop_scholia/`

## 📄 Pages du site

### 1. Accueil (`index.php`)
- Hero avec présentation
- Sections : formations, témoignages, newsletter
- Design moderne avec animations

### 2. Présentation (`presentation.php`)
- Texte complet sur l'école
- Valeurs, méthode pédagogique
- Installations et équipe

### 3. Trombinoscope (`promo.php`)
- Grille d'étudiants avec photos
- Filtres par formation (MCO, GPME, SIO)
- Statistiques dynamiques

### 4. Contact (`contact.php`)
- Formulaire de contact
- Informations de contact
- FAQ

### 5. Administration (`admin.php`)
- Interface CRUD complète
- Login simple (mot de passe : `admin123`)
- Gestion des étudiants
- **Upload de photos depuis la galerie**
- Prévisualisation des photos avant upload
- Validation des formats et tailles d'images

## 🗄️ Base de données

### Table `students`

| Champ | Type | Description |
|-------|------|-------------|
| id | INT AUTO_INCREMENT | Identifiant unique |
| prenom | VARCHAR(100) | Prénom de l'étudiant |
| nom | VARCHAR(100) | Nom de l'étudiant |
| formation | VARCHAR(50) | Formation (MCO/GPME/SIO) |
| photo | VARCHAR(255) | URL de la photo |
| created_at | TIMESTAMP | Date de création |
| updated_at | TIMESTAMP | Date de modification |

### Données initiales

Le script SQL insère 20 étudiants avec :
- 5 étudiants MCO
- 5 étudiants GPME  
- 5 étudiants SIO
- Photos générées avec `i.pravatar.cc`

## 🔧 Fonctionnalités

### Frontend
- **Design responsive** : Mobile + Desktop
- **Animations CSS** : Hover, transitions, fade-in
- **Navigation fluide** : Menu hamburger mobile
- **Filtrage dynamique** : Trombinoscope par formation
- **Validation formulaires** : HTML5 + JavaScript
- **Prévisualisation photos** : Aperçu avant upload

### Backend
- **Connexion PDO** : Sécurisée avec MySQL
- **CRUD complet** : Créer, Lire, Modifier, Supprimer
- **Session admin** : Protection simple
- **Gestion erreurs** : Messages utilisateur
- **Upload sécurisé** : Validation fichiers images
- **Gestion photos** : Stockage local avec sécurité

### Bonus
- **Compteurs animés** : Statistiques
- **Lazy loading** : Optimisation images
- **Notifications** : Messages succès/erreur
- **Smooth scroll** : Navigation fluide

## 🎯 Formations

- **MCO** : Management Commercial Opérationnel
- **GPME** : Gestion de Petite et Moyenne Entreprise  
- **SIO** : Services Informatiques aux Organisations

## 🔐 Administration

**Accès admin** :
- URL : `admin.php`
- Mot de passe : `admin123`
- Fonctionnalités : Ajouter/Modifier/Supprimer étudiants
- **Upload photos** : Importer depuis la galerie (JPG, JPEG, PNG, GIF - max 5MB)
- **Prévisualisation** : Voir la photo avant de sauvegarder
- **Gestion photos** : Remplacer ou conserver les photos existantes

## 📱 Responsive

Le site est entièrement responsive :
- **Desktop** : 1200px+ (grille 3-4 colonnes)
- **Tablette** : 768px-1199px (grille 2-3 colonnes)
- **Mobile** : <768px (grille 1 colonne, menu hamburger)

## 🌟 Technologies utilisées

### Frontend
- **HTML5** : Sémantique moderne
- **CSS3** : Grid, Flexbox, Animations
- **JavaScript ES6+** : Interactions riches
- **Font Awesome** : Icônes
- **Google Fonts** : Typographie (Inter)

### Backend
- **PHP 7.4+** : Sans framework
- **MySQL** : Base de données
- **PDO** : Connexion sécurisée

### Outils
- **XAMPP** : Environnement de développement
- **phpMyAdmin** : Gestion base de données

## 🔄 Maintenance

### Mises à jour régulières
- Mettre à jour les photos d'étudiants
- Ajouter de nouveaux étudiants
- Modifier les contenus textuels

### Sécurité
- Changer le mot de passe admin
- Valider les entrées utilisateur
- Utiliser HTTPS en production

## 📈 Évolutions possibles

- **Authentification avancée** : Comptes utilisateurs
- **API REST** : Application mobile
- **Upload photos** : Gestion fichiers
- **Export PDF** : Trombinoscope imprimable
- **Multilingue** : Version anglaise

## 📞 Support

Pour toute question ou problème :
- **Email** : contact@scholia.fr
- **Téléphone** : +33 1 88 38 02 53

---

**Développé avec ❤️ pour SCHOLIA**
