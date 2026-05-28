<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
check_auth();

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer et valider les données
    $data = [
        'nom' => $_POST['nom'] ?? '',
        'prenom' => $_POST['prenom'] ?? '',
        'email' => $_POST['email'] ?? '',
        'telephone' => $_POST['telephone'] ?? '',
        'date_naissance' => $_POST['date_naissance'] ?? '',
        'adresse' => $_POST['adresse'] ?? '',
        'ville' => $_POST['ville'] ?? '',
        'code_postal' => $_POST['code_postal'] ?? '',
        'pays' => $_POST['pays'] ?? '',
        'diplome' => $_POST['diplome'] ?? '',
        'universite' => $_POST['universite'] ?? '',
        'domaine_etude' => $_POST['domaine_etude'] ?? '',
        'date_debut' => $_POST['date_debut'] ?? '',
        'date_fin' => $_POST['date_fin'] ?? '',
        'departement' => $_POST['departement'] ?? '',
        'encadrant' => $_POST['encadrant'] ?? '',
        'description_poste' => $_POST['description_poste'] ?? '',
        'statut' => $_POST['statut'] ?? 'En cours'
    ];
    
    // Validation
    if (empty($data['nom']) || empty($data['prenom']) || empty($data['email']) || 
        empty($data['date_debut']) || empty($data['date_fin'])) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse email n'est pas valide.";
    } elseif (strtotime($data['date_debut']) >= strtotime($data['date_fin'])) {
        $error = "La date de début doit être avant la date de fin.";
    } else {
        if (add_stagiaire($data, $conn)) {
            $success = true;
            $_POST = [];
        } else {
            $error = "Erreur lors de l'ajout du stagiaire: " . $conn->error;
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2 class="page-title">Ajouter un Nouveau Stagiaire</h2>

    <?php if ($success): ?>
        <div class="alert alert-success">
            Stagiaire ajouté avec succès! <a href="stagiaires.php">Voir la liste</a>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="card">
            <div class="card-title">Informations Personnelles</div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone" value="<?php echo htmlspecialchars($_POST['telephone'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="date_naissance">Date de Naissance</label>
                    <input type="date" id="date_naissance" name="date_naissance" value="<?php echo htmlspecialchars($_POST['date_naissance'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label for="adresse">Adresse</label>
                    <input type="text" id="adresse" name="adresse" value="<?php echo htmlspecialchars($_POST['adresse'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="ville">Ville</label>
                    <input type="text" id="ville" name="ville" value="<?php echo htmlspecialchars($_POST['ville'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="code_postal">Code Postal</label>
                    <input type="text" id="code_postal" name="code_postal" value="<?php echo htmlspecialchars($_POST['code_postal'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label for="pays">Pays</label>
                    <input type="text" id="pays" name="pays" value="<?php echo htmlspecialchars($_POST['pays'] ?? ''); ?>">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">Informations Académiques</div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="diplome">Diplôme</label>
                    <input type="text" id="diplome" name="diplome" value="<?php echo htmlspecialchars($_POST['diplome'] ?? ''); ?>" placeholder="Ex: License, Master">
                </div>
                <div class="form-group">
                    <label for="universite">Université</label>
                    <input type="text" id="universite" name="universite" value="<?php echo htmlspecialchars($_POST['universite'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label for="domaine_etude">Domaine d'Étude</label>
                    <input type="text" id="domaine_etude" name="domaine_etude" value="<?php echo htmlspecialchars($_POST['domaine_etude'] ?? ''); ?>">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">Informations du Stage</div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="date_debut">Date de Début *</label>
                    <input type="date" id="date_debut" name="date_debut" value="<?php echo htmlspecialchars($_POST['date_debut'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="date_fin">Date de Fin *</label>
                    <input type="date" id="date_fin" name="date_fin" value="<?php echo htmlspecialchars($_POST['date_fin'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="departement">Département</label>
                    <input type="text" id="departement" name="departement" value="<?php echo htmlspecialchars($_POST['departement'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="encadrant">Encadrant</label>
                    <input type="text" id="encadrant" name="encadrant" value="<?php echo htmlspecialchars($_POST['encadrant'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label for="description_poste">Description du Poste</label>
                    <textarea id="description_poste" name="description_poste"><?php echo htmlspecialchars($_POST['description_poste'] ?? ''); ?></textarea>
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label for="statut">Statut</label>
                    <select id="statut" name="statut">
                        <option value="En cours" <?php echo ($_POST['statut'] ?? 'En cours') == 'En cours' ? 'selected' : ''; ?>>En cours</option>
                        <option value="Terminé" <?php echo ($_POST['statut'] ?? '') == 'Terminé' ? 'selected' : ''; ?>>Terminé</option>
                        <option value="Annulé" <?php echo ($_POST['statut'] ?? '') == 'Annulé' ? 'selected' : ''; ?>>Annulé</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Ajouter le Stagiaire</button>
            <a href="stagiaires.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
