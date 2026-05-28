# 🎓 Guide Rapide - CREM Solution

## ⚡ Installation en 5 Minutes

### Étape 1: Prérequis
- PHP 7.4+
- MySQL 5.7+
- XAMPP, WAMP, MAMP ou serveur web

### Étape 2: Placer les Fichiers
```
C:\xampp\htdocs\crem_solution\  (Windows avec XAMPP)
/Applications/MAMP/htdocs/crem_solution/  (Mac avec MAMP)
/var/www/html/crem_solution/  (Linux)
```

### Étape 3: Créer la Base de Données
1. Ouvrir phpMyAdmin: `http://localhost/phpmyadmin`
2. Créer une base: `crem_stagiaires`
3. Importer le fichier `database_setup.sql`

### Étape 4: Vérifier Config
```php
// config/database.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Vide pour localhost
define('DB_NAME', 'crem_stagiaires');
```

### Étape 5: Accéder à l'App
```
http://localhost/crem_solution/
Identifiant: admin
Mot de passe: admin123
```

## 🎯 Fonctionnalités Principales

### Tableau de Bord
- Statistiques globales
- Stagiaires récents
- Actions rapides

### Gestion des Stagiaires
- Ajouter: Menu → Ajouter
- Modifier: Liste → Modifier
- Supprimer: Liste → Supprimer
- Voir détails: Liste → Voir

### Recherche et Filtres
- Recherche par nom, email, université
- Filtrage par statut (En cours, Terminé, Annulé)

## 📊 Structure des Données

### Informations Collectées
- Données personnelles
- Données académiques
- Données du stage
- Statut du stage

## 🔐 Sécurité

- ✅ Mots de passe hashés
- ✅ Sessions sécurisées
- ✅ Requêtes préparées
- ✅ Validation des données

## 📱 Responsive Design

- ✅ Desktop
- ✅ Tablette
- ✅ Mobile

## 📞 Support

- Voir `README.md`
- Voir `INSTALL.md`

## ❓ Questions Fréquentes

**Q: Je ne peux pas me connecter**
R: Vérifiez que la base de données est créée et que `config/database.php` est correctement configuré.

**Q: Les fichiers CSS ne se chargent pas**
R: Vérifiez les chemins et que le navigateur charge `css/style.css`.

**Q: Je ne peux pas ajouter de stagiaire**
R: Vérifiez que tous les champs obligatoires sont remplis (*) et que la date de début < date de fin.

**Q: Erreur "Access denied for user"**
R: Vérifiez les identifiants MySQL dans `config/database.php`.

## ✨ Vous Êtes Prêt!

L'application est maintenant fonctionnelle et prête à l'emploi. 🎉

Consultez la documentation complète dans `README.md` pour plus de détails.
