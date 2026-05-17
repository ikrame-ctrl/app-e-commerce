<?php
session_start();
require("connecter.php");
$error_message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['your_name']); // Champ 'your_name' contient l'email dans ton formulaire
    $password = trim($_POST['your_pass']);
    if (!empty($email) && !empty($password)) {
        try {
            // Vérification de l'utilisateur dans la base de données
            $stmt = $conn->prepare("SELECT * FROM client WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            // Si l'utilisateur est trouvé et que le mot de passe correspond
            if ($user && password_verify($password, $user['password'])) {
                // Connexion réussie : démarrer la session
                $_SESSION['user_name'] = $user['nom_client'];
                $_SESSION['user_id'] = $user['id_client'];
                // Redirection vers la page d'accueil
                header("Location: index.php");
                exit;
            } else {
                // Email ou mot de passe incorrect
                $error_message = "Email ou mot de passe incorrect.";
            }
        } catch (PDOException $e) {
            die("Erreur : " . $e->getMessage());
        }
    } else {
        $error_message = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/style1.css">
    <style>
        .error-message {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="main">
        <section class="sign-in">
            <div class="container">
                <div class="signin-content">
                    <div class="signin-image">
                        <figure><img src="images/signin-image.jpg" alt="image de connexion"></figure>
                        <a href="Signup.php" class="signup-image-link">Créer un compte</a>
                        <a href="login2.php" class="signup-image-link">Espace Admin</a>
                    </div>
                    <div class="signin-form">
                        <h2 class="form-title">Connexion</h2>
                        <?php if ($error_message): ?>
                            <div class="error-message"><?= $error_message ?></div>
                        <?php endif; ?>
                        <form method="POST" class="register-form" id="login-form" onsubmit="return validateLoginForm()">
                            <div class="form-group">
                                <label for="your_name"><i class="zmdi zmdi-email"></i></label>
                                <input type="text" name="your_name" id="your_name" placeholder="Votre Email"/>
                                <div class="error-message" id="error-name"></div>
                            </div>
                            <div class="form-group">
                                <label for="your_pass"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="your_pass" id="your_pass" placeholder="Mot de passe"/>
                                <div class="error-message" id="error-password"></div>
                            </div>
                            <div class="form-group form-button">
                                <input type="submit" name="signin" id="signin" class="form-submit" value="Se connecter"/>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        function clearErrors() {
            document.getElementById('error-name').textContent = "";
            document.getElementById('error-password').textContent = "";
        }
        function validateLoginForm() {
            clearErrors();
            let isValid = true;
            const name = document.getElementById('your_name').value;
            const password = document.getElementById('your_pass').value;
            if (name === "") {
                document.getElementById('error-name').textContent = "L'email est requis.";
                isValid = false;
            }
            if (password === "") {
                document.getElementById('error-password').textContent = "Le mot de passe est requis.";
                isValid = false;
            }
            return isValid;
        }
    </script>
</body>
</html>
