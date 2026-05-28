<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();

// Si l'utilisateur est déjà connecté, le rediriger
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin-dashboard.php");
    } else {
        header("Location: stagiaire-dashboard.php");
    }
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? 'login';

    if ($action === 'register') {
        // Inscription
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');

        // Validations
        if (empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
            $error = "Tous les champs sont obligatoires.";
        } elseif (strlen($password) < 6) {
            $error = "Le mot de passe doit contenir au moins 6 caractères.";
        } elseif ($password !== $password_confirm) {
            $error = "Les mots de passe ne correspondent pas.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Adresse email invalide.";
        } else {
            // Vérifier si l'utilisateur existe déjà
            $check = $conn->prepare("SELECT id FROM utilisateurs WHERE username = ? OR email = ?");
            $check->bind_param("ss", $username, $email);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                $error = "Cet utilisateur ou email existe déjà.";
            } else {
                // Créer le nouvel utilisateur
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                $role = 'stagiaire';

                $insert = $conn->prepare("INSERT INTO utilisateurs (username, password, email, nom, prenom, role) VALUES (?, ?, ?, ?, ?, ?)");
                $insert->bind_param("ssssss", $username, $password_hash, $email, $nom, $prenom, $role);

                if ($insert->execute()) {
                    $success = "✓ Inscription réussie! Vous pouvez maintenant vous connecter.";
                    // Vider le formulaire
                    $_POST = array();
                } else {
                    $error = "Erreur lors de l'inscription. Veuillez réessayer.";
                }
            }
        }
    } else {
        // Login
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $login_type = $_POST['login_type'] ?? 'admin';

        if (empty($username) || empty($password)) {
            $error = "Veuillez entrer le nom d'utilisateur et le mot de passe.";
        } else {
            if (authenticate_user($username, $password, $login_type, $conn)) {
                if ($_SESSION['role'] === 'admin') {
                    header("Location: admin-dashboard.php");
                } else {
                    header("Location: stagiaire-dashboard.php");
                }
                exit();
            } else {
                $error = "Nom d'utilisateur ou mot de passe incorrect, ou accès non autorisé.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREM Solution - Connexion & Inscription</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 450px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
            animation: slideDown 0.6s ease;
        }

        .logo {
            display: inline-block;
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: bounce 1s ease infinite;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .title {
            color: white;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .tabs {
            display: flex;
            border-bottom: 2px solid #f0f0f0;
        }

        .tab-btn {
            flex: 1;
            padding: 18px;
            border: none;
            background: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            color: #999;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab-btn.active {
            color: #667eea;
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .tab-content {
            display: none;
            padding: 30px;
            animation: fadeIn 0.3s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .login-type-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .login-type-option input[type="radio"] {
            display: none;
        }

        .login-type-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            color: #666;
            transition: all 0.3s ease;
        }

        .login-type-option input[type="radio"]:checked + .login-type-label {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            background: #ff6b6b;
            transition: all 0.3s ease;
        }

        .password-strength-bar.medium {
            width: 50%;
            background: #ffc107;
        }

        .password-strength-bar.strong {
            width: 100%;
            background: #28a745;
        }

        .divider {
            text-align: center;
            margin: 20px 0;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .title {
                font-size: 24px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Logo Section -->
        <div class="logo-section">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h1 class="title">CREM Solution</h1>
            <p class="subtitle">Gestion des Stagiaires</p>
        </div>

        <!-- Main Card -->
        <div class="card">
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('login', this)">
                    <i class="fas fa-sign-in-alt"></i> Connexion
                </button>
                <button class="tab-btn" onclick="switchTab('register', this)">
                    <i class="fas fa-user-plus"></i> Inscription
                </button>
            </div>

            <!-- LOGIN TAB -->
            <div id="login" class="tab-content active">
                <?php if ($error && (!isset($_POST['action']) || $_POST['action'] === 'login')): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="action" value="login">

                    <div class="form-group">
                        <label>Type de Compte</label>
                        <div class="login-type-selector">
                            <div class="login-type-option">
                                <input type="radio" id="admin" name="login_type" value="admin" checked>
                                <label for="admin" class="login-type-label">
                                    <i class="fas fa-user-tie"></i> Admin
                                </label>
                            </div>
                            <div class="login-type-option">
                                <input type="radio" id="stagiaire" name="login_type" value="stagiaire">
                                <label for="stagiaire" class="login-type-label">
                                    <i class="fas fa-user-graduate"></i> Stagiaire
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="login-username">Nom d'utilisateur</label>
                        <input type="text" id="login-username" name="username" placeholder="Entrez votre nom d'utilisateur" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="login-password">Mot de passe</label>
                        <input type="password" id="login-password" name="password" placeholder="Entrez votre mot de passe" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Se Connecter
                    </button>
                </form>

                <div class="divider" style="margin-top: 25px; padding-top: 25px; border-top: 1px solid #e0e0e0;">
                    <p style="color: #999; font-size: 13px;">
                        Pas encore de compte? <a href="#" onclick="switchTab('register'); return false;" style="color: #667eea; text-decoration: none; font-weight: 600;">S'inscrire</a>
                    </p>
                </div>
            </div>

            <!-- REGISTER TAB -->
            <div id="register" class="tab-content">
                <?php if ($error && isset($_POST['action']) && $_POST['action'] === 'register'): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="action" value="register">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="reg-nom">Nom</label>
                            <input type="text" id="reg-nom" name="nom" placeholder="Votre nom" required value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="reg-prenom">Prénom</label>
                            <input type="text" id="reg-prenom" name="prenom" placeholder="Votre prénom" required value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reg-email">Adresse Email</label>
                        <input type="email" id="reg-email" name="email" placeholder="exemple@email.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="reg-username">Nom d'utilisateur</label>
                        <input type="text" id="reg-username" name="username" placeholder="Choisissez un nom d'utilisateur" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="reg-password">Mot de passe</label>
                        <input type="password" id="reg-password" name="password" placeholder="Au moins 6 caractères" required onkeyup="checkPasswordStrength(this.value)">
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reg-password-confirm">Confirmer le mot de passe</label>
                        <input type="password" id="reg-password-confirm" name="password_confirm" placeholder="Confirmez votre mot de passe" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> S'Inscrire
                    </button>
                </form>

                <div class="divider" style="margin-top: 25px; padding-top: 25px; border-top: 1px solid #e0e0e0;">
                    <p style="color: #999; font-size: 13px;">
                        Déjà inscrit? <a href="#" onclick="switchTab('login'); return false;" style="color: #667eea; text-decoration: none; font-weight: 600;">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>© 2026 CREM Solution. Tous droits réservés.</p>
            <p>Système de Gestion des Stagiaires</p>
        </div>
    </div>

    <script>
        function switchTab(tabName, button = null) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            document.getElementById(tabName).classList.add('active');
            if (button) {
                button.classList.add('active');
            } else {
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    if ((tabName === 'login' && btn.textContent.includes('Connexion')) ||
                        (tabName === 'register' && btn.textContent.includes('Inscription'))) {
                        btn.classList.add('active');
                    }
                });
            }
        }

        function checkPasswordStrength(password) {
            const bar = document.getElementById('strengthBar');
            let strength = 0;

            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^a-zA-Z\d]/.test(password)) strength++;

            bar.className = 'password-strength-bar';
            if (strength >= 4) {
                bar.classList.add('strong');
            } else if (strength >= 2) {
                bar.classList.add('medium');
            }
        }
    </script>
</body>
</html>
