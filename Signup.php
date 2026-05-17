<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulaire d'inscription</title>
    <!-- Main css -->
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
        <!-- Sign up form -->
        <section class="signup">
            <div class="container">
                <div class="signup-content">
                    <div class="signup-form">
                        <h2 class="form-title">Inscription</h2>
                        <form method="POST" class="register-form" id="register-form" onsubmit="return validateForm()">
                            <div class="form-group">
                                <label for="nom_client"><i class="zmdi zmdi-account material-icons-name"></i></label>
                                <input type="text" name="nom_client" id="nom_client" placeholder="Votre Nom"/>
                                <div class="error-message" id="error-nom"></div>
                            </div>
                            <div class="form-group">
                                <label for="email"><i class="zmdi zmdi-email"></i></label>
                                <input type="email" name="email" id="email" placeholder="Votre Email"/>
                                <div class="error-message" id="error-email"></div>
                            </div>
                            <div class="form-group">
                                <label for="adresse"><i class="zmdi zmdi-home"></i></label>
                                <input type="text" name="adresse" id="adresse" placeholder="Votre Adresse"/>
                                <div class="error-message" id="error-adresse"></div>
                            </div>
                            <div class="form-group">
                                <label for="telephone"><i class="zmdi zmdi-phone"></i></label>
                                <input type="tel" name="telephone" id="telephone" placeholder="Votre Téléphone"/>
                                <div class="error-message" id="error-telephone"></div>
                            </div>
                            <div class="form-group">
                                <label for="password"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="password" id="password" placeholder="Mot de passe"/>
                                <div class="error-message" id="error-password"></div>
                            </div>
                            <div class="form-group">
                                <label for="re_pass"><i class="zmdi zmdi-lock-outline"></i></label>
                                <input type="password" name="re_pass" id="re_pass" placeholder="Confirmez le mot de passe"/>
                                <div class="error-message" id="error-re_pass"></div>
                            </div>
                            <div class="form-group form-button">
                                <input type="submit" name="signup" id="signup" class="form-submit" value="S'inscrire"/>
                            </div>
                        </form>
                    </div>
                    <div class="signup-image">
                        <figure><img src="images/signup-image.jpg" alt="inscription image"></figure>
                        <a href="login.php" class="signup-image-link">inscription</a>  
                        </div>
                </div>
            </div>
        </section>
    </div>
    <?php
require("connecter.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_client = trim($_POST['nom_client']);
    $email = trim($_POST['email']);
    $adresse = trim($_POST['adresse']);
    $telephone = trim($_POST['telephone']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    try {
            if (isset($_POST["signup"])){
            $req = $conn->prepare("INSERT INTO client (nom_client, email, adresse, telephone, password) 
                                   VALUES (?, ?, ?, ?, ?)");
            $req->execute([$nom_client, $email, $adresse, $telephone, $password]);
            header("Location:login.php");
            exit; 
        }
        } catch (PDOException $e) {
            die("Erreur " . $e->getMessage());
        }
    }
?>
    <!-- Validation JavaScript -->
    <script>
        function clearErrors() {
            document.getElementById('error-nom').textContent = "";
            document.getElementById('error-email').textContent = "";
            document.getElementById('error-adresse').textContent = "";
            document.getElementById('error-telephone').textContent = "";
            document.getElementById('error-password').textContent = "";
            document.getElementById('error-re_pass').textContent = "";
        }
        function validateForm() {
            clearErrors();
            let isValid = true;
            const nom_client = document.getElementById('nom_client').value;
            const email = document.getElementById('email').value;
            const adresse = document.getElementById('adresse').value;
            const telephone = document.getElementById('telephone').value;
            const password = document.getElementById('password').value;
            const re_pass = document.getElementById('re_pass').value;
            if (nom_client === "") {
                document.getElementById('error-nom').textContent = "Le nom est requis.";
                isValid = false;
            }
            if (email === "") {
                document.getElementById('error-email').textContent = "L'email est requis.";
                isValid = false;
            }
            if (adresse === "") {
                document.getElementById('error-adresse').textContent = "L'adresse est requise.";
                isValid = false;
            }
            if (telephone === "") {
                document.getElementById('error-telephone').textContent = "Le téléphone est requis.";
                isValid = false;
            }
            if (password === "") {
                document.getElementById('error-password').textContent = "Le mot de passe est requis.";
                isValid = false;
            }
            if (password !== re_pass) {
                document.getElementById('error-re_pass').textContent = "Les mots de passe ne correspondent pas.";
                isValid = false;
            }
            return isValid;
        }
    </script>
</body>
</html>
