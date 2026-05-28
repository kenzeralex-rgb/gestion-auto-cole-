<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
check_auth();

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: stagiaires.php");
    exit();
}

$stagiaire = get_stagiaire($id, $conn);

if (!$stagiaire) {
    header("Location: stagiaires.php");
    exit();
}

// Obtenir les évaluations si elles existent
$eval_query = "SELECT * FROM evaluations WHERE stagiaire_id = ? ORDER BY date_evaluation DESC";
$eval_stmt = $conn->prepare($eval_query);
$eval_stmt->bind_param("i", $id);
$eval_stmt->execute();
$evals = $eval_stmt->get_result();
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2 class="page-title">Détails du Stagiaire</h2>

    <div class="details-container">
        <!-- En-tête -->
        <div style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 30px; border-radius: 8px; margin-bottom: 30px;">
            <h3 style="font-size: 24px; margin-bottom: 10px;"><?php echo htmlspecialchars($stagiaire['prenom'] . ' ' . $stagiaire['nom']); ?></h3>
            <p style="opacity: 0.9;"><?php echo htmlspecialchars($stagiaire['universite'] ?? 'Non spécifié'); ?> - <?php echo htmlspecialchars($stagiaire['domaine_etude'] ?? ''); ?></p>
            <span style="padding: 5px 15px; border-radius: 3px; 
                background-color: <?php 
                    echo ($stagiaire['statut'] == 'En cours') ? 'rgba(40, 167, 69, 0.5)' : 
                         (($stagiaire['statut'] == 'Terminé') ? 'rgba(23, 162, 184, 0.5)' : 'rgba(220, 53, 69, 0.5)');
                ?>;">
                <?php echo htmlspecialchars($stagiaire['statut']); ?>
            </span>
        </div>

        <!-- Informations personnelles -->
        <h4 style="color: #1e3c72; margin-bottom: 20px; border-bottom: 2px solid #00a8e8; padding-bottom: 10px;">Informations Personnelles</h4>
        
        <div class="detail-row">
            <div>
                <div class="detail-label">Nom Complet</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['prenom'] . ' ' . $stagiaire['nom']); ?></div>
            </div>
            <div>
                <div class="detail-label">Email</div>
                <div class="detail-value"><a href="mailto:<?php echo htmlspecialchars($stagiaire['email']); ?>"><?php echo htmlspecialchars($stagiaire['email']); ?></a></div>
            </div>
        </div>

        <div class="detail-row">
            <div>
                <div class="detail-label">Téléphone</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['telephone'] ?? '-'); ?></div>
            </div>
            <div>
                <div class="detail-label">Date de Naissance</div>
                <div class="detail-value"><?php echo format_date($stagiaire['date_naissance']); ?></div>
            </div>
        </div>

        <div class="detail-row full">
            <div>
                <div class="detail-label">Adresse</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['adresse'] ?? '-'); ?> <?php echo htmlspecialchars($stagiaire['code_postal'] ?? ''); ?> <?php echo htmlspecialchars($stagiaire['ville'] ?? ''); ?> <?php echo htmlspecialchars($stagiaire['pays'] ?? ''); ?></div>
            </div>
        </div>

        <!-- Informations académiques -->
        <h4 style="color: #1e3c72; margin-top: 30px; margin-bottom: 20px; border-bottom: 2px solid #00a8e8; padding-bottom: 10px;">Informations Académiques</h4>
        
        <div class="detail-row">
            <div>
                <div class="detail-label">Université</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['universite'] ?? '-'); ?></div>
            </div>
            <div>
                <div class="detail-label">Diplôme</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['diplome'] ?? '-'); ?></div>
            </div>
        </div>

        <div class="detail-row full">
            <div>
                <div class="detail-label">Domaine d'Étude</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['domaine_etude'] ?? '-'); ?></div>
            </div>
        </div>

        <!-- Informations du stage -->
        <h4 style="color: #1e3c72; margin-top: 30px; margin-bottom: 20px; border-bottom: 2px solid #00a8e8; padding-bottom: 10px;">Informations du Stage</h4>
        
        <div class="detail-row">
            <div>
                <div class="detail-label">Date de Début</div>
                <div class="detail-value"><?php echo format_date($stagiaire['date_debut']); ?></div>
            </div>
            <div>
                <div class="detail-label">Date de Fin</div>
                <div class="detail-value"><?php echo format_date($stagiaire['date_fin']); ?></div>
            </div>
        </div>

        <div class="detail-row">
            <div>
                <div class="detail-label">Durée</div>
                <div class="detail-value"><?php echo calculate_duration($stagiaire['date_debut'], $stagiaire['date_fin']); ?></div>
            </div>
            <div>
                <div class="detail-label">Département</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['departement'] ?? '-'); ?></div>
            </div>
        </div>

        <div class="detail-row full">
            <div>
                <div class="detail-label">Encadrant</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['encadrant'] ?? '-'); ?></div>
            </div>
        </div>

        <div class="detail-row full">
            <div>
                <div class="detail-label">Description du Poste</div>
                <div class="detail-value"><?php echo htmlspecialchars($stagiaire['description_poste'] ?? '-'); ?></div>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="btn-group" style="margin-top: 30px;">
            <a href="modifier_stagiaire.php?id=<?php echo $stagiaire['id']; ?>" class="btn btn-warning">✏️ Modifier</a>
            <a href="supprimer_stagiaire.php?id=<?php echo $stagiaire['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stagiaire?');">🗑️ Supprimer</a>
            <a href="stagiaires.php" class="btn btn-secondary">← Retour à la liste</a>
        </div>

        <!-- Section Évaluations -->
        <h4 style="color: #1e3c72; margin-top: 30px; margin-bottom: 20px; border-bottom: 2px solid #00a8e8; padding-bottom: 10px;">📋 Évaluations</h4>
        
        <?php if ($evals->num_rows > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Compétences</th>
                            <th>Adaptation</th>
                            <th>Autonomie</th>
                            <th>Moyenne</th>
                            <th>Évaluateur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($eval = $evals->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo format_date($eval['date_evaluation']); ?></td>
                            <td><?php echo $eval['note_competences']; ?>/20</td>
                            <td><?php echo $eval['note_adaptation']; ?>/20</td>
                            <td><?php echo $eval['note_autonomie']; ?>/20</td>
                            <td><strong><?php echo round(($eval['note_competences'] + $eval['note_adaptation'] + $eval['note_autonomie']) / 3, 1); ?>/20</strong></td>
                            <td><?php echo htmlspecialchars($eval['evaluateur'] ?? '-'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="padding: 20px; text-align: center; color: #999; background: #f8f9fa; border-radius: 5px;">
                Aucune évaluation enregistrée pour ce stagiaire.
            </p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
