# 📱 Gestion des Stagiaires - CREM Solution

## 🎯 À Propos

Ceci est une application web complète de gestion des stagiaires développée pour **CREM Solution**.

L'application est entièrement fonctionnelle et prête à être déployée en production.

## 📂 Fichiers Importants

| Fichier | Description |
|---------|-------------|
| `README.md` | Documentation complète du projet |
| `INSTALL.md` | Guide détaillé d'installation |
| `database_setup.sql` | Scripts SQL pour créer la base de données |
| `config/database.php` | Configuration de la connexion MySQL |
| `index.php` | Page de connexion |
| `dashboard.php` | Tableau de bord principal |
| `includes/functions.php` | Fonctions réutilisables et CRUD |
| `css/style.css` | Feuille de styles CSS |
| `js/script.js` | Scripts JavaScript |

## 🚀 Démarrage Rapide

```bash
# 1. Placer les fichiers dans le répertoire web
# 2. Créer la base de données avec database_setup.sql
# 3. Configurer database.php avec les identifiants MySQL
# 4. Accéder à http://localhost/crem_solution
# 5. Se connecter avec admin/admin123
```

## 🎨 Pages Principales

### 1. **Connexion** (`index.php`)
   - Authentification utilisateur
   - Validation des identifiants
   - Gestion des sessions

### 2. **Tableau de Bord** (`dashboard.php`)
   - Statistiques globales
   - Stagiaires récemment ajoutés
   - Actions rapides
   - Stagiaires par département

### 3. **Liste des Stagiaires** (`pages/stagiaires.php`)
   - Affichage de tous les stagiaires
   - Recherche par mots-clés
   - Filtrage par statut
   - Actions (Voir, Modifier, Supprimer)

### 4. **Ajouter Stagiaire** (`pages/ajouter_stagiaire.php`)
   - Formulaire complet
   - Validation des données
   - Calcul automatique de la durée
   - Retour d'erreur détaillé

### 5. **Modifier Stagiaire** (`pages/modifier_stagiaire.php`)
   - Édition des informations existantes
   - Validation des modifications
   - Historique des modifications

### 6. **Voir Détails** (`pages/voir_stagiaire.php`)
   - Affichage complet des informations
   - Liens de modification/suppression
   - Formatage professionnel des données

## 🎯 Fonctionnalités Clés

✅ **Authentification** - Système de login sécurisé  
✅ **CRUD Complet** - Créer, lire, modifier, supprimer  
✅ **Recherche** - Recherche par nom, email, université  
✅ **Filtrage** - Filtrer par statut du stage  
✅ **Statistiques** - Tableau de bord avec résumés  
✅ **Validation** - Contrôle côté client et serveur  
✅ **Design Responsive** - Compatible mobile/tablette  
✅ **Sécurité** - Mots de passe hashés, requêtes préparées  

## 🔒 Sécurité

- Mots de passe hashés avec `password_hash()`
- Requêtes SQL préparées pour éviter les injections
- Gestion de sessions PHP sécurisées
- Protection contre les accès non autorisés
- Validation des formulaires côté serveur

## 📱 Compatibilité

- ✅ Chrome/Chromium
- ✅ Firefox
- ✅ Safari
- ✅ Microsoft Edge
- ✅ Appareils mobiles
- ✅ Tablettes

## 🎨 Design

- **Couleurs**: Palette bleue professionnelle (#1e3c72, #2a5298)
- **Typographie**: Segoe UI, Tahoma, Verdana
- **Responsive**: Grid CSS moderne et flexible
- **Animations**: Transitions fluides et hover effects

## 🗄️ Base de Données

### Tables
1. **utilisateurs** - Comptes utilisateurs et admins
2. **stagiaires** - Données des stagiaires
3. **evaluations** - Évaluations des stagiaires

### Caractéristiques
- Charset UTF-8mb4 pour les caractères spéciaux
- Index optimisés pour les performances
- Relations clés étrangères pour l'intégrité

## 💻 Stack Technologique

| Composant | Technologie |
|-----------|-------------|
| Backend | PHP 7.4+ |
| Frontend | HTML5, CSS3, JavaScript |
| Database | MySQL 5.7+ |
| Design | CSS Grid, Flexbox |
| Validation | PHP, JavaScript |

## 🔐 Identifiants par Défaut

```
Utilisateur: admin
Mot de passe: admin123
Email: admin@cremsolution.com
```

⚠️ **Changez ces identifiants en production!**

## 📋 Checklist Installation

- [ ] Télécharger les fichiers
- [ ] Créer la base de données
- [ ] Configurer `config/database.php`
- [ ] Accéder à l'application
- [ ] Tester la connexion
- [ ] Ajouter un stagiaire
- [ ] Vérifier toutes les fonctionnalités

## 📞 Assistance

Pour l'assistance, consultez:
1. `README.md` - Documentation complète
2. `INSTALL.md` - Guide d'installation
3. Les fichiers PHP commentés

## 📄 Licence

© 2026 CREM Solution. Tous droits réservés.

## ✨ Version

**Version 1.0.0** - Mai 2026

---

**L'application est prête à l'emploi!** 🎉
