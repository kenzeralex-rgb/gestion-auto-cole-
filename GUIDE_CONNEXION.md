# Guide de Connexion - CREM Solution

## 🚀 Accès Rapide

| Rôle | URL | Identifiants |
|------|-----|--------------|
| **Page Principale** | `http://localhost/app_crem%20solution/` | N/A |
| **Connexion** | `http://localhost/app_crem%20solution/login.php` | Voir ci-dessous |
| **Admin Dashboard** | `http://localhost/app_crem%20solution/admin-dashboard.php` | admin/admin123 |
| **Stagiaire Dashboard** | `http://localhost/app_crem%20solution/stagiaire-dashboard.php` | Votre compte stagiaire |

---

## 📝 S'inscrire en tant que Stagiaire

### Étapes d'Inscription:

1. **Accédez à la page de connexion**
   - Ouvrez: `http://localhost/app_crem%20solution/login.php`
   - Vous verrez une page avec un logo de graduation et deux onglets

2. **Cliquez sur l'onglet "Inscription"**
   - L'onglet se trouve en haut à droite du formulaire
   - Vous verrez une icône `👤+` avec le texte "Inscription"

3. **Remplissez le formulaire d'inscription**
   - **Nom**: Votre nom de famille
   - **Prénom**: Votre prénom
   - **Adresse Email**: Une adresse email valide (exemple: toto@gmail.com)
   - **Nom d'utilisateur**: Un pseudonyme unique (minimum 3 caractères recommandé)
   - **Mot de passe**: Au moins 6 caractères
     - 💡 Conseil: Utilisez une combinaison de majuscules, minuscules, chiffres et symboles pour plus de sécurité
   - **Confirmer le mot de passe**: Tapez le même mot de passe pour confirmation

4. **Indicateur de Force du Mot de Passe**
   - Une barre colorée s'affiche sous le champ "Mot de passe"
   - 🔴 **Rouge**: Mot de passe faible
   - 🟡 **Orange**: Mot de passe moyen
   - 🟢 **Vert**: Mot de passe fort

5. **Cliquez sur "S'Inscrire"**
   - Un message de succès s'affichera
   - ✓ "Inscription réussie! Vous pouvez maintenant vous connecter."

6. **Messages d'Erreur Possibles**
   - ❌ "Tous les champs sont obligatoires." → Remplissez tous les champs
   - ❌ "Le mot de passe doit contenir au moins 6 caractères." → Utilisez au moins 6 caractères
   - ❌ "Les mots de passe ne correspondent pas." → Vérifiez que les deux mots de passe sont identiques
   - ❌ "Adresse email invalide." → Entrez une email valide (exemple: nom@domaine.com)
   - ❌ "Cet utilisateur ou email existe déjà." → Choisissez un autre nom d'utilisateur ou email

---

## 🔐 Se Connecter en tant que Stagiaire

### Étapes de Connexion:

1. **Accédez à la page de connexion**
   - Ouvrez: `http://localhost/app_crem%20solution/login.php`

2. **Sélectionnez "Stagiaire" comme type de compte**
   - Vous verrez deux options: "Admin" et "Stagiaire"
   - Cliquez sur le bouton "Stagiaire" (avec l'icône de chapeau d'étudiant)

3. **Entrez vos identifiants**
   - **Nom d'utilisateur**: Le pseudonyme que vous avez créé lors de l'inscription
   - **Mot de passe**: Le mot de passe que vous avez choisi lors de l'inscription

4. **Cliquez sur "Se Connecter"**
   - Vous serez redirigé vers votre tableau de bord personnel

5. **Mon Tableau de Bord Stagiaire**
   - Vous verrez votre nom et prénom en haut à gauche
   - Vous aurez accès à:
     - 📊 Statistiques personnelles
     - 📋 Liste des stagiaires
     - ⚙️ Paramètres de votre compte
     - 🚪 Bouton de déconnexion

6. **Messages d'Erreur Possibles**
   - ❌ "Veuillez entrer le nom d'utilisateur et le mot de passe." → Remplissez les deux champs
   - ❌ "Nom d'utilisateur ou mot de passe incorrect, ou accès non autorisé." → Vérifiez vos identifiants ou assurez-vous que c'est un compte stagiaire

---

## 👨‍💼 Se Connecter en tant qu'Administrateur

### Identifiants par Défaut:

```
Nom d'utilisateur: admin
Mot de passe: admin123
```

### Étapes de Connexion Admin:

1. **Accédez à la page de connexion**
   - Ouvrez: `http://localhost/app_crem%20solution/login.php`

2. **Sélectionnez "Admin" comme type de compte**
   - Le bouton "Admin" est sélectionné par défaut (avec l'icône de cravate)
   - Ou cliquez-le explicitement

3. **Entrez les identifiants par défaut**
   - **Nom d'utilisateur**: `admin`
   - **Mot de passe**: `admin123`

4. **Cliquez sur "Se Connecter"**
   - Vous serez redirigé vers le tableau de bord administrateur

5. **Tableau de Bord Administrateur**
   - 📊 Vue d'ensemble avec 6 cartes de statistiques:
     - Total de stagiaires
     - Stages en cours
     - Stages terminés
     - Stages annulés
     - Utilisateurs enregistrés
     - Administrateurs
   - 📋 Tableau des stagiaires récents
   - ⚙️ Menu d'administration complet
   - 📈 Graphiques et rapports

### Créer d'Autres Comptes Administrateurs:

Pour ajouter d'autres administrateurs, exécutez le script d'initialisation:

```bash
# Ouvrez dans votre navigateur:
http://localhost/app_crem%20solution/init-data.php
```

Ce script crée automatiquement 3 comptes de test:
- Admin: `admin` / `admin123` (Administrateur)
- Stagiaire 1: `stagiaire1` / `stagiaire123` (Stagiaire)
- Stagiaire 2: `stagiaire2` / `stagiaire123` (Stagiaire)

---

## 🔄 Flux de Connexion Global

```
┌─────────────────────────────┐
│   Page de Connexion         │
│  (login.php)                │
└──────────────┬──────────────┘
               │
        ┌──────┴──────┐
        │             │
    ┌─→ Onglet    Onglet ←┐
    │  Connexion  Inscription │
    │   │              │
    │   └──Inscription──┘
    │      Réussi?
    │      │
    ├──┐  └──┐
    │  │     │
┌───┘  Erreur? │
│   Affichage ─┘
│  
┌────────────────────┐
│   Sélectionner     │
│   Rôle (Admin ou   │
│   Stagiaire)       │
└────────────┬───────┘
             │
      ┌──────┴──────┐
      │             │
   Admin         Stagiaire
      │             │
      ↓             ↓
   Admin-      Stagiaire-
   Dashboard   Dashboard
```

---

## 🆘 Dépannage

### "Je ne me souviens pas de mon mot de passe"

Actuellement, il n'y a pas de fonction "Mot de passe oublié" implémentée.

**Solutions**:
1. **Créez un nouveau compte** avec une adresse email différente
2. **Contactez l'administrateur** pour réinitialiser votre compte
3. **Réexécutez `init-data.php`** pour réinitialiser les données de test

### "Je n'arrive pas à accéder à mon compte stagiaire"

Vérifiez que:
- ✓ Vous avez complété l'inscription et reçu le message de succès
- ✓ Vous sélectionnez "Stagiaire" et non "Admin" lors de la connexion
- ✓ Vous entrez le même nom d'utilisateur et mot de passe que l'inscription
- ✓ Votre nom d'utilisateur n'existe pas déjà dans le système

### "Je n'arrive pas à accéder à l'admin"

Assurez-vous que:
- ✓ Vous sélectionnez "Admin" lors de la connexion
- ✓ Vous utilisez les identifiants par défaut: `admin` / `admin123`
- ✓ Votre compte est bien un compte administrateur (rôle = 'admin')

### "La page de connexion ne s'affiche pas"

Vérifiez que:
- ✓ XAMPP est en cours d'exécution (Apache et MySQL)
- ✓ L'URL est correcte: `http://localhost/app_crem%20solution/login.php`
- ✓ Le fichier `login.php` existe dans le répertoire `c:\xampp\htdocs\app_crem solution\`

---

## 📚 Architecture d'Authentification

### Système de Sécurité

- 🔒 **Hachage des Mots de Passe**: Utilise `PASSWORD_BCRYPT`
- 🛡️ **Gestion des Sessions**: Sessions PHP sécurisées
- 👮 **Contrôle d'Accès Basé sur les Rôles**: Deux rôles (admin, stagiaire)
- 📋 **Base de Données**: Utilisateurs stockés dans la table `utilisateurs`

### Schéma de la Table `utilisateurs`

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT | Identifiant unique |
| username | VARCHAR(50) | Nom d'utilisateur unique |
| password | VARCHAR(255) | Mot de passe haché |
| email | VARCHAR(100) | Adresse email |
| nom | VARCHAR(50) | Nom de l'utilisateur |
| prenom | VARCHAR(50) | Prénom de l'utilisateur |
| role | ENUM('admin', 'stagiaire') | Rôle d'accès |
| created_at | TIMESTAMP | Date de création |

---

## 💡 Conseils de Sécurité

1. **Mot de Passe Fort**
   - Utilisez au moins 10 caractères
   - Mélangez majuscules, minuscules, chiffres et symboles
   - Évitez les mots courants ou votre date de naissance

2. **Confidentialité du Compte**
   - Ne partagez jamais vos identifiants
   - Déconnectez-vous toujours après utilisation
   - Utilisez des mots de passe différents pour chaque compte

3. **En Cas de Problème**
   - Contactez l'administrateur du site
   - Ne communiquez jamais vos identifiants par email
   - Signalez tout accès suspect

---

## 📞 Support

Pour toute question ou problème:
- Consultez ce guide
- Contactez l'administrateur du système
- Vérifiez que XAMPP et les services sont actifs

---

**Dernière mise à jour**: 2026
**Version**: 2.0
**Plateforme**: CREM Solution - Gestion des Stagiaires
