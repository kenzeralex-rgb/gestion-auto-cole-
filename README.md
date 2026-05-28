# Gestion des Stagiaires - CREM Solution

## 📋 Description

Application web complète de gestion des stagiaires pour l'entreprise CREM Solution, développée en **PHP**, **HTML** et **CSS**.

Cette application permet de :
- Gérer les informations des stagiaires (ajout, modification, suppression)
- Consulter les détails de chaque stagiaire
- Rechercher et filtrer les stagiaires par statut
- Visualiser des statistiques sur les stages
- Générer des rapports

## 🚀 Fonctionnalités

### Authentification
- Système de connexion sécurisé
- Gestion des utilisateurs
- Comptes administrateurs

### Gestion des Stagiaires
- **CRUD Complet** : Créer, Lire, Modifier, Supprimer
- **Informations Personnelles** : Nom, prénom, email, téléphone, adresse, etc.
- **Informations Académiques** : Université, diplôme, domaine d'étude
- **Données du Stage** : Dates, département, encadrant, description du poste
- **Statut du Stage** : En cours, Terminé, Annulé

### Dashboard
- Statistiques globales (nombre de stagiaires par statut)
- Stagiaires récemment ajoutés
- Stagiaires par département
- Actions rapides

### Recherche et Filtrage
- Recherche par nom, prénom, email, université
- Filtrage par statut
- Affichage de tous les stagiaires

## 📁 Structure des Fichiers

```
crem_solution/
├── config/
│   └── database.php          # Configuration et connexion à la base de données
├── includes/
│   ├── header.php            # En-tête HTML (menu, navigation)
│   ├── footer.php            # Pied de page HTML
│   └── functions.php         # Fonctions réutilisables (CRUD, authentification)
├── pages/
│   ├── stagiaires.php        # Liste des stagiaires
│   ├── ajouter_stagiaire.php # Formulaire d'ajout
│   ├── modifier_stagiaire.php# Formulaire de modification
│   ├── voir_stagiaire.php    # Détails du stagiaire
│   └── supprimer_stagiaire.php# Action de suppression
├── css/
│   └── style.css             # Feuille de styles CSS
├── js/
│   └── script.js             # Scripts JavaScript
├── index.php                 # Page de connexion
├── dashboard.php             # Tableau de bord
├── logout.php                # Déconnexion
└── README.md                 # Ce fichier
```

## 🔧 Installation

### Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache, Nginx, etc.)

### Étapes d'installation

1. **Cloner ou télécharger le projet**
   ```bash
   git clone <repository_url>
   cd crem_solution
   ```

2. **Créer une base de données MySQL**
   ```sql
   CREATE DATABASE crem_stagiaires DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Configurer la connexion à la base de données**
   - Ouvrir `config/database.php`
   - Modifier les constantes si nécessaire :
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'crem_stagiaires');
     ```

4. **Accéder à l'application**
   - Ouvrir votre navigateur
   - Accéder à `http://localhost/crem_solution/` (ou le chemin où vous avez placé les fichiers)

## 📝 Identifiants de Connexion

**Compte Admin par défaut :**
- **Utilisateur** : `admin`
- **Mot de passe** : `admin123`

> ⚠️ **Important** : Changez le mot de passe par défaut en production !

## 📊 Base de Données

### Tables créées automatiquement

#### utilisateurs
- id (INT, PK, AI)
- username (VARCHAR, UNIQUE)
- password (VARCHAR, hasé)
- email (VARCHAR)
- nom (VARCHAR)
- prenom (VARCHAR)
- role (ENUM: admin, user)
- date_creation (TIMESTAMP)

#### stagiaires
- id (INT, PK, AI)
- nom, prenom (VARCHAR)
- email, telephone (VARCHAR)
- date_naissance (DATE)
- adresse, ville, code_postal, pays (VARCHAR)
- diplome, universite, domaine_etude (VARCHAR)
- date_debut, date_fin (DATE)
- duree_semaines (INT)
- departement, encadrant (VARCHAR)
- description_poste (TEXT)
- statut (ENUM: En cours, Terminé, Annulé)
- date_creation, date_modification (TIMESTAMP)

#### evaluations
- id (INT, PK, AI)
- stagiaire_id (INT, FK)
- date_evaluation (DATE)
- note_competences, note_adaptation, note_autonomie (INT)
- commentaires (TEXT)
- evaluateur (VARCHAR)

## 🎨 Design

- **Design Responsive** : Compatible avec les appareils mobiles, tablettes et ordinateurs de bureau
- **Couleurs** : Palette bleue professionnelle
- **Thème** : Interface claire et intuitive
- **Accessibilité** : Formulaires bien structurés, textes lisibles

## 🔐 Sécurité

- **Mots de passe** : Hashés avec `password_hash()`
- **Requêtes SQL** : Préparées avec `prepared statements` pour éviter les injections SQL
- **Authentification** : Gestion de sessions PHP
- **Validation** : Données validées côté serveur et client

## 📱 Fonctionnalités Supplémentaires

- **Formatage automatique des téléphones**
- **Calcul automatique de la durée du stage**
- **Validation des formulaires** (côté client et serveur)
- **Formatage des dates** en français
- **Système d'alerte** pour les succès/erreurs
- **Interface utilisateur agréable** avec animations CSS

## 🚦 Utilisation

### Ajouter un stagiaire
1. Cliquer sur "Ajouter" dans la barre de navigation
2. Remplir le formulaire avec les informations du stagiaire
3. Cliquer sur "Ajouter le Stagiaire"

### Modifier un stagiaire
1. Aller à la liste des stagiaires
2. Cliquer sur "Modifier" pour le stagiaire concerné
3. Modifier les informations
4. Cliquer sur "Enregistrer les Modifications"

### Supprimer un stagiaire
1. Aller à la liste des stagiaires ou consulter les détails
2. Cliquer sur "Supprimer"
3. Confirmer la suppression

### Rechercher un stagiaire
1. Utiliser le champ de recherche en haut
2. Entrer le nom, prénom, email ou université
3. Cliquer sur "Rechercher"

## 🐛 Dépannage

### Erreur de connexion à la base de données
- Vérifier que MySQL est démarré
- Vérifier les identifiants dans `config/database.php`
- S'assurer que l'utilisateur MySQL a les permissions nécessaires

### Les tables ne se créent pas
- S'assurer que l'utilisateur MySQL a la permission CREATE
- Vérifier la version de MySQL (5.7 ou supérieur)

### Les fichiers CSS/JS ne se chargent pas
- Vérifier les chemins d'accès
- S'assurer que le serveur web a les permissions de lecture

## 📞 Support

Pour toute question ou problème, veuillez contacter le département informatique de CREM Solution.

## 📄 Licence

© 2026 CREM Solution. Tous droits réservés.

## 👥 Auteur

Développé pour CREM Solution
Version 1.0

---

**Dernière mise à jour** : Mai 2026
