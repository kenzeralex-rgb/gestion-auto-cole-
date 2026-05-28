# Guide de Configuration - CREM Solution

## 🚀 Installation et Démarrage Rapide

### Prérequis
- PHP 7.4 ou supérieur
- MySQL/MariaDB
- XAMPP ou serveur web local
- Navigateur web moderne

### Étapes d'Installation

#### 1. **Préparation de la Base de Données**
```bash
# La base de données se crée automatiquement lors du premier accès
# Les tables sont créées automatiquement par config/database.php
```

#### 2. **Configuration de la Base de Données**
Éditer le fichier `config/database.php` :
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Votre mot de passe MySQL
define('DB_NAME', 'crem_stagiaires');
```

#### 3. **Initialisation des Données**
Accédez à : `http://localhost/app_crem%20solution/init-data.php`

Cela créera les utilisateurs de test :
- **Administrateur** : `admin` / `admin123`
- **Stagiaire 1** : `stagiaire1` / `stagiaire123`
- **Stagiaire 2** : `stagiaire2` / `stagiaire123`

#### 4. **Accès à la Plateforme**
- URL : `http://localhost/app_crem%20solution/`
- Vous serez redirigé vers la page de connexion

---

## 📖 Architecture et Flux d'Accès

### Structure des Pages

#### **Page de Connexion** (`login.php`)
- Interface unifiée avec choix du type d'utilisateur
- Deux options : Administrateur ou Stagiaire
- Redirection automatique vers le dashboard approprié

#### **Dashboard Admin** (`admin-dashboard.php`)
- Statistiques complètes de la plateforme
- Accès à la gestion des stagiaires, utilisateurs et rapports
- Menu avec actions rapides

#### **Dashboard Stagiaire** (`stagiaire-dashboard.php`)
- Vue d'ensemble des informations de stage
- Accès aux profils des autres stagiaires
- Informations personnelles limitées

### Structure des Dossiers

```
app_crem solution/
├── login.php                     # Page de connexion principale
├── admin-dashboard.php           # Dashboard administrateur
├── stagiaire-dashboard.php       # Dashboard stagiaire
├── logout.php                    # Déconnexion
├── index.php                     # Redirection vers login
├── config/
│   └── database.php             # Configuration BD
├── includes/
│   ├── header.php               # En-tête commun
│   ├── footer.php               # Pied de page
│   └── functions.php            # Fonctions utilitaires
├── pages/
│   ├── stagiaires.php          # Gestion des stagiaires
│   ├── voir_stagiaire.php      # Détails d'un stagiaire
│   ├── ajouter_stagiaire.php   # Ajout de stagiaire
│   ├── modifier_stagiaire.php  # Modification stagiaire
│   ├── supprimer_stagiaire.php # Suppression stagiaire
│   ├── utilisateurs.php        # Gestion utilisateurs
│   ├── rapports.php            # Génération rapports
│   ├── parametres.php          # Paramètres système
│   └── profile.php             # Profil utilisateur
├── css/
│   └── style.css               # Styles CSS
└── js/
    └── script.js               # Scripts JavaScript
```

---

## 🔐 Système d'Authentification

### Fonctionnalités

#### **Authentification Améliorée**
- **Vérification par rôle** : Les utilisateurs se connectent en tant qu'admin ou stagiaire
- **Sessions sécurisées** : Utilisation de `password_hash()` et `password_verify()`
- **Redirection automatique** : Direction vers le dashboard approprié selon le rôle

#### **Rôles et Permissions**

| Fonctionnalité | Admin | Stagiaire |
|---|---|---|
| Dashboard personnalisé | ✓ | ✓ |
| Voir tous les stagiaires | ✓ | ✓ |
| Ajouter stagiaire | ✓ | ✗ |
| Modifier stagiaire | ✓ | ✗ |
| Supprimer stagiaire | ✓ | ✗ |
| Gérer utilisateurs | ✓ | ✗ |
| Générer rapports | ✓ | ✗ |
| Paramètres système | ✓ | ✗ |

---

## 💡 Utilisation des Pages

### Pour les Administrateurs

1. **Tableau de Bord**
   - Statistiques générales
   - Actions rapides
   - Stagiaires récemment ajoutés

2. **Gestion des Stagiaires**
   - Lister tous les stagiaires
   - Ajouter un nouveau stagiaire
   - Modifier les informations
   - Supprimer un stagiaire
   - Consulter les détails complets

3. **Gestion des Utilisateurs**
   - Créer de nouveaux comptes
   - Attribuer des rôles
   - Réinitialiser les mots de passe

4. **Rapports**
   - Générer des rapports PDF
   - Exporter des données
   - Filtrer par période

### Pour les Stagiaires

1. **Tableau de Bord Personnel**
   - Accès rapide aux informations
   - Statistiques du programme

2. **Consultation**
   - Voir les autres stagiaires
   - Consulter les profils
   - Accéder à ses informations

---

## 🛠️ Fonctions Principales

### `functions.php`

#### Authentification
```php
// Authentification avec vérification de rôle
authenticate_user($username, $password, $login_type, $conn)

// Vérification d'authentification
check_auth()

// Vérification rôle admin
check_admin_auth()

// Vérification rôle stagiaire
check_stagiaire_auth()

// Déconnexion
logout_user()
```

#### Gestion des Stagiaires
```php
get_all_stagiaires($conn)
get_stagiaire($id, $conn)
add_stagiaire($data, $conn)
update_stagiaire($id, $data, $conn)
delete_stagiaire($id, $conn)
search_stagiaires($search_term, $conn)
```

#### Utilitaires
```php
format_date($date)
calculate_duration($date_debut, $date_fin)
```

---

## 📊 Données de Référence

### Table `utilisateurs`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
username VARCHAR(50) UNIQUE NOT NULL
password VARCHAR(255) NOT NULL
email VARCHAR(100) NOT NULL
nom VARCHAR(100) NOT NULL
prenom VARCHAR(100) NOT NULL
role ENUM('admin', 'stagiaire') DEFAULT 'stagiaire'
date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
```

### Table `stagiaires`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
nom VARCHAR(100) NOT NULL
prenom VARCHAR(100) NOT NULL
email VARCHAR(100) NOT NULL
telephone VARCHAR(20)
date_naissance DATE
adresse VARCHAR(255)
ville VARCHAR(100)
code_postal VARCHAR(10)
pays VARCHAR(100)
diplome VARCHAR(100)
universite VARCHAR(100)
domaine_etude VARCHAR(100)
date_debut DATE
date_fin DATE
departement VARCHAR(100)
encadrant VARCHAR(100)
description_poste TEXT
statut ENUM('En cours', 'Terminé', 'Annulé')
date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
```

---

## 🎨 Thème et Couleurs

### Palette de Couleurs
```css
--primary: #1e3c72      /* Bleu foncé */
--secondary: #2a5298    /* Bleu moyen */
--accent: #00a8e8       /* Bleu clair */
--success: #28a745      /* Vert */
--danger: #dc3545       /* Rouge */
--warning: #ffc107      /* Jaune */
--info: #17a2b8         /* Cyan */
```

---

## ⚙️ Configuration Avancée

### Changer le Mot de Passe d'un Utilisateur

```php
<?php
require_once 'config/database.php';

$conn = new mysqli('localhost', 'root', '', 'crem_stagiaires');
$username = 'admin';
$new_password = password_hash('nouveau_mot_de_passe', PASSWORD_BCRYPT);

$sql = "UPDATE utilisateurs SET password = ? WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $new_password, $username);
$stmt->execute();

echo "Mot de passe mis à jour !";
?>
```

### Créer un Nouvel Utilisateur

```php
<?php
require_once 'config/database.php';

$conn = new mysqli('localhost', 'root', '', 'crem_stagiaires');

$username = 'nouvel_user';
$password = password_hash('mot_de_passe', PASSWORD_BCRYPT);
$email = 'user@example.com';
$nom = 'Nom';
$prenom = 'Prénom';
$role = 'stagiaire'; // ou 'admin'

$sql = "INSERT INTO utilisateurs (username, password, email, nom, prenom, role) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $username, $password, $email, $nom, $prenom, $role);
$stmt->execute();

echo "Utilisateur créé !";
?>
```

---

## 🐛 Dépannage

### La page de connexion ne fonctionne pas
1. Vérifier que la BD est créée
2. Vérifier les identifiants dans `config/database.php`
3. Vérifier que PHP est correctement configuré
4. Consulter les logs du serveur web

### Les sessions ne fonctionnent pas
1. Vérifier que `session.save_path` est correct dans `php.ini`
2. S'assurer que PHP a les droits d'écriture sur le dossier de sessions
3. Vérifier que les cookies sont activés

### Erreur "Accès non autorisé"
1. Vérifier votre rôle dans la base de données
2. S'assurer d'utiliser le bon type de connexion (admin vs stagiaire)

---

## 📞 Support et Contact

Pour toute question ou problème, consultez les fichiers de documentation inclus :
- `README.md` - Vue d'ensemble générale
- `QUICKSTART.md` - Guide de démarrage rapide
- `CHANGELOG.md` - Historique des modifications

---

**Version** : 2.0  
**Dernière mise à jour** : Mai 2026  
**Développé par** : CREM Solution
