# Guide d'Installation - CREM Solution Gestion des Stagiaires

## 📋 Prérequis

Avant de démarrer, assurez-vous que vous disposez des éléments suivants :

- **PHP** version 7.4 ou supérieur
- **MySQL** version 5.7 ou supérieur (ou MariaDB)
- **Serveur Web** (Apache, Nginx, etc.)
- **Navigateur Web** moderne (Chrome, Firefox, Safari, Edge)

## 🔧 Installation Détaillée

### Étape 1: Préparer l'Environnement

#### Sur Windows (avec XAMPP ou WAMP)
1. Télécharger et installer [XAMPP](https://www.apachefriends.org/) ou [WAMP](http://www.wampserver.com/)
2. Démarrer les services Apache et MySQL via le panneau de contrôle

#### Sur Mac (avec MAMP)
1. Télécharger et installer [MAMP](https://www.mamp.info/)
2. Démarrer les services

#### Sur Linux
1. Installer PHP et MySQL via le gestionnaire de paquets:
   ```bash
   sudo apt-get update
   sudo apt-get install php php-mysql mysql-server apache2 php-curl
   ```
2. Démarrer les services:
   ```bash
   sudo systemctl start apache2
   sudo systemctl start mysql
   ```

### Étape 2: Télécharger les Fichiers

1. Télécharger ou cloner le projet
2. Placer les fichiers dans le répertoire web:
   - **XAMPP/WAMP**: `C:\xampp\htdocs\crem_solution` (Windows)
   - **MAMP**: `/Applications/MAMP/htdocs/crem_solution` (Mac)
   - **Linux**: `/var/www/html/crem_solution`

### Étape 3: Créer la Base de Données

#### Méthode 1: Avec phpMyAdmin

1. Ouvrir phpMyAdmin: `http://localhost/phpmyadmin`
2. Cliquer sur "Nouvelle base de données"
3. Entrer le nom: `crem_stagiaires`
4. Charset: UTF-8 Unicode (utf8mb4)
5. Cliquer sur "Créer"
6. Sélectionner la base de données créée
7. Aller dans l'onglet "SQL"
8. Copier-coller le contenu de `database_setup.sql`
9. Cliquer sur "Exécuter"

#### Méthode 2: Avec MySQL Command Line

```bash
# Se connecter à MySQL
mysql -u root -p

# Exécuter le script SQL
source /chemin/vers/database_setup.sql;

# Quitter
exit;
```

#### Méthode 3: Automatic (La base de données se crée automatiquement)

L'application crée automatiquement la base de données lors du premier accès si le fichier `config/database.php` est correctement configuré.

### Étape 4: Configurer la Base de Données

1. Ouvrir le fichier `config/database.php`
2. Vérifier et modifier si nécessaire les constantes:
   ```php
   define('DB_HOST', 'localhost');      // Adresse du serveur MySQL
   define('DB_USER', 'root');           // Utilisateur MySQL
   define('DB_PASS', '');               // Mot de passe (vide pour localhost)
   define('DB_NAME', 'crem_stagiaires'); // Nom de la base de données
   ```

### Étape 5: Vérifier les Permissions

Les répertoires suivants doivent être accessibles en écriture:
- Le répertoire racine du projet
- Le répertoire `includes/`
- Le répertoire `pages/`

Sur Linux/Mac, exécuter:
```bash
chmod -R 755 /chemin/vers/crem_solution
chmod -R 777 /chemin/vers/crem_solution/config
```

### Étape 6: Accéder à l'Application

1. Ouvrir votre navigateur web
2. Aller à: `http://localhost/crem_solution`
3. Se connecter avec:
   - **Utilisateur**: `admin`
   - **Mot de passe**: `admin123`

## 🔐 Sécurisation pour la Production

### Avant de mettre en production:

1. **Changer le mot de passe admin**
   - Se connecter avec `admin/admin123`
   - Aller dans les paramètres utilisateur
   - Changer le mot de passe

2. **Configurer les permissions de fichiers**
   ```bash
   # Rendre les fichiers de configuration en lecture seule
   chmod 640 config/database.php
   chmod 640 includes/functions.php
   ```

3. **Désactiver l'affichage des erreurs PHP** (dans `config/database.php`)
   ```php
   error_reporting(0);
   ini_set('display_errors', 0);
   ini_set('log_errors', 1);
   ini_set('error_log', '/var/log/php_errors.log');
   ```

4. **Utiliser HTTPS** (certificat SSL/TLS)

5. **Ajouter des pare-feu** et des règles de sécurité

6. **Faire des sauvegardes régulières** de la base de données

## 📊 Structure de la Base de Données

L'application crée automatiquement les tables suivantes:

### Table: utilisateurs
- Stocke les comptes utilisateurs et administrateurs
- Mots de passe hashés avec `password_hash()`

### Table: stagiaires
- Contient toutes les informations relatives aux stagiaires
- Inclut les données personnelles, académiques et du stage
- Index sur les colonnes fréquemment recherchées

### Table: evaluations
- Permet de stocker les évaluations des stagiaires
- Lie avec la table stagiaires par une clé étrangère

## 🧪 Test de Fonctionnement

1. **Vérifier la connexion à la base de données**
   - Accéder à l'application
   - L'absence d'erreur indique une connexion réussie

2. **Tester les fonctionnalités**
   - Ajouter un stagiaire
   - Modifier un stagiaire
   - Rechercher un stagiaire
   - Consulter le tableau de bord

3. **Vérifier les formulaires**
   - Validation côté client
   - Validation côté serveur
   - Messages d'erreur/succès

## 🐛 Dépannage

### Erreur: "Erreur de connexion : Access denied for user"
- **Cause**: Mauvais identifiants de base de données
- **Solution**: Vérifier le fichier `config/database.php`

### Erreur: "Fatal error: Call to undefined function"
- **Cause**: Fichier PHP non trouvé ou chemin incorrect
- **Solution**: Vérifier les chemins d'inclusion dans `includes/functions.php`

### Erreur: "Cannot connect to MySQL server"
- **Cause**: Serveur MySQL non démarré
- **Solution**: Démarrer le service MySQL dans le panneau de contrôle

### Les fichiers CSS/JS ne se chargent pas
- **Cause**: Chemin d'accès incorrect
- **Solution**: Vérifier les chemins relatifs et absolus

### Permission denied sur les fichiers
- **Cause**: Permissions insuffisantes
- **Solution**: Exécuter `chmod 755` sur les répertoires

## 📞 Support

Pour toute question ou problème, veuillez:
1. Consulter la documentation dans `README.md`
2. Vérifier les journaux d'erreur PHP
3. Contacter l'administrateur système

## 📝 Notes Importantes

- L'application utilise les sessions PHP pour l'authentification
- Les cookies doivent être activés dans le navigateur
- La base de données doit être sauvegardée régulièrement
- Les identifiants par défaut doivent être changés immédiatement

## ✅ Checklist de Déploiement

- [ ] PHP 7.4+ installé et fonctionnel
- [ ] MySQL 5.7+ installé et fonctionnel
- [ ] Fichiers déployés dans le répertoire web
- [ ] Base de données créée
- [ ] Configuration de la base de données correcte
- [ ] Permissions de fichiers correctes
- [ ] Application accessible via le navigateur
- [ ] Connexion admin fonctionnelle
- [ ] CRUD (Ajouter/Modifier/Supprimer) testé
- [ ] Recherche et filtrage fonctionnels
- [ ] Mot de passe admin changé
- [ ] Sauvegardes mises en place

---

**Vous êtes prêt!** L'application CREM Solution de gestion des stagiaires est maintenant opérationnelle.
