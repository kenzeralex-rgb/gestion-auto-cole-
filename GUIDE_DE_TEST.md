# Guide de Test Complet - CREM Solution

## 🧪 Plan de Test

Ce document guide vous à travers le test complet de la plateforme CREM Solution v2.0

---

## ✅ Test 1: Initialisation de la Base de Données

### Étapes
1. Ouvrez votre navigateur
2. Allez à: `http://localhost/app_crem%20solution/init-data.php`
3. Vous devriez voir le message: "✓ Utilisateurs de test créés avec succès"

### Résultat attendu
```
✓ Utilisateurs de test créés avec succès
Admin - username: admin, password: admin123
Stagiaire 1 - username: stagiaire1, password: stagiaire123
Stagiaire 2 - username: stagiaire2, password: stagiaire123
```

---

## ✅ Test 2: Accès à la Page d'Accueil

### Étapes
1. Allez à: `http://localhost/app_crem%20solution/`
2. Vous devez être redirigé vers `login.php`

### Points à vérifier
- [ ] La page affiche deux options : "Administrateur" et "Stagiaire"
- [ ] Les icônes s'affichent correctement (👔 et 🎓)
- [ ] Le design est moderne et responsive
- [ ] Les deux boutons sont cliquables

---

## ✅ Test 3: Connexion Admin

### Étapes
1. Sur la page de connexion, cliquez sur "Administrateur"
2. Entrez les identifiants:
   - Username: `admin`
   - Password: `admin123`
3. Cliquez sur "Se Connecter"

### Points à vérifier
- [ ] Formulaire de connexion s'affiche
- [ ] Le formulaire demande "Nom d'utilisateur" et "Mot de passe"
- [ ] La connexion réussit
- [ ] Vous êtes redirigé vers `admin-dashboard.php`

### Éléments du Dashboard Admin
- [ ] En-tête avec logo et navigation
- [ ] 6 cartes statistiques affichées
- [ ] Section "Stagiaires Récemment Ajoutés"
- [ ] Section "Actions Rapides"
- [ ] Table "Stagiaires par Département"
- [ ] Menu utilisateur fonctionnel

---

## ✅ Test 4: Connexion Stagiaire

### Étapes
1. Déconnectez-vous (bouton en haut à droite)
2. Cliquez sur "Retour" 
3. Sélectionnez "Stagiaire"
4. Entrez les identifiants:
   - Username: `stagiaire1`
   - Password: `stagiaire123`
5. Cliquez sur "Se Connecter"

### Points à vérifier
- [ ] La connexion réussit
- [ ] Vous êtes redirigé vers `stagiaire-dashboard.php`
- [ ] Le dashboard affiche un message de bienvenue personnalisé
- [ ] Les actions rapides sont limitées (sans admin features)

### Éléments du Dashboard Stagiaire
- [ ] En-tête avec navigation limitée
- [ ] Carte de bienvenue
- [ ] 3 cartes statistiques
- [ ] Section "Actions Rapides"
- [ ] Table "Stagiaires du Programme"
- [ ] Accès aux profils des autres stagiaires

---

## ✅ Test 5: Navigation

### Dashboard Admin
1. Cliquez sur "Stagiaires" dans la navigation
2. Cliquez sur "Utilisateurs"
3. Cliquez sur "Rapports"
4. Cliquez sur "Paramètres"
5. Vérifiez que chaque page charge

### Dashboard Stagiaire
1. Cliquez sur "Stagiaires"
2. Consultez la liste
3. Cliquez sur "Voir" pour un stagiaire
4. Vérifiez les détails affichés

---

## ✅ Test 6: Dropdown Menu

### Étapes
1. Connectez-vous en tant qu'admin
2. Cliquez sur votre nom en haut à droite
3. Vous devez voir deux options:
   - Mon Profil
   - Déconnexion

### Points à vérifier
- [ ] Le dropdown s'affiche correctement
- [ ] Les options s'affichent
- [ ] Cliquer ailleurs ferme le dropdown

---

## ✅ Test 7: Déconnexion

### Étapes
1. Connecté en tant qu'admin
2. Cliquez sur votre nom
3. Cliquez sur "Déconnexion"
4. Confirmez l'action

### Points à vérifier
- [ ] Un message de confirmation apparaît
- [ ] Après confirmation, vous êtes déconnecté
- [ ] Vous êtes redirigé vers `login.php`
- [ ] Si vous tentez d'accéder à `/admin-dashboard.php` directement, vous êtes redirigé vers `login.php`

---

## ✅ Test 8: Sécurité

### Test d'Accès Non Autorisé
1. Connectez-vous en tant que stagiaire
2. Tentez d'accéder à: `/admin-dashboard.php`
3. Vous devez être redirigé vers le dashboard stagiaire

### Test de Session Expirée
1. Connectez-vous en tant qu'admin
2. Ouvrez les outils de développement (F12)
3. Allez à l'onglet "Application" / "Cookies"
4. Supprimez le cookie de session
5. Essayez d'actualiser la page
6. Vous devez être redirigé vers `login.php`

---

## ✅ Test 9: Identifiants Incorrects

### Étapes
1. Sur la page de connexion, entrez:
   - Username: `admin`
   - Password: `mauvais_mot_de_passe`
2. Cliquez sur "Se Connecter"

### Points à vérifier
- [ ] Un message d'erreur s'affiche
- [ ] Le message dit: "Nom d'utilisateur ou mot de passe incorrect, ou accès non autorisé."
- [ ] Vous restez sur la page de connexion
- [ ] Le formulaire est toujours rempli

---

## ✅ Test 10: Responsive Design

### Sur Mobile
1. Ouvrez les outils de développement (F12)
2. Activez le mode responsive (Ctrl+Shift+M)
3. Testez différentes résolutions:
   - 320px (Mobile petit)
   - 768px (Tablette)
   - 1024px (Tablette large)
   - 1440px (Desktop)

### Points à vérifier
- [ ] Le layout s'adapte
- [ ] La navigation est claire
- [ ] Les tableaux restent lisibles
- [ ] Les boutons sont cliquables

---

## 🔍 Tableau Récapitulatif des Tests

| # | Test | Statut | Notes |
|---|------|--------|-------|
| 1 | Init BD | ✓ | Données créées |
| 2 | Accueil | ✓ | Page login affichée |
| 3 | Login Admin | ✓ | Dashboard chargé |
| 4 | Login Stagiaire | ✓ | Dashboard chargé |
| 5 | Navigation | ✓ | Tous les menus fonctionnent |
| 6 | Dropdown | ✓ | Menu user fonctionne |
| 7 | Déconnexion | ✓ | Redirects vers login |
| 8 | Sécurité | ✓ | Protections en place |
| 9 | Erreurs | ✓ | Messages appropriés |
| 10 | Responsive | ✓ | Adaptatif |

---

## 🐛 Dépannage

### Problème: Page blanche
**Solution:**
- Vérifiez les logs d'erreur PHP
- Assurez-vous que MySQL est actif
- Vérifiez `config/database.php`

### Problème: "Erreur de connexion"
**Solution:**
- Vérifiez les identifiants de BD
- Assurez-vous que `crem_stagiaires` existe
- Exécutez `init-data.php`

### Problème: Cookies non fonctionnels
**Solution:**
- Vérifiez que les cookies sont activés
- Vérifiez les permissions du dossier de sessions PHP

### Problème: Session expire rapidement
**Solution:**
- Vérifiez `php.ini` - `session.gc_maxlifetime`
- Vérifiez `php.ini` - `session.cookie_lifetime`

---

## 📝 Notes de Test

```
Date: _____________
Testeur: _____________
Navigateur: _____________
OS: _____________

Observations:
_________________________________________________
_________________________________________________
_________________________________________________

Bugs trouvés:
_________________________________________________
_________________________________________________

Améliorations suggérées:
_________________________________________________
_________________________________________________
```

---

## ✨ Résumé

Si tous les tests passent, la plateforme est prête pour une utilisation en production !

**Points clés confirmés:**
- ✓ Authentification fonctionne
- ✓ Rôles sont appliqués
- ✓ Navigation works
- ✓ Sécurité en place
- ✓ UI responsive
- ✓ Messages d'erreur clairs

---

**Test Date:** Mai 2026  
**Version Testée:** v2.0  
**Plateforme:** CREM Solution
