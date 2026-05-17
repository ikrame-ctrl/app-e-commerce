<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
} else {
    $name = $_SESSION['user_name'] ?? 'Utilisateur'; // Utilisation d'une syntaxe simplifiée
}
require("connecter.php");
// Vérifier si l'ID de la commande est passé dans l'URL
if (!isset($_GET['id_commande'])) {
    die("ID de commande non fourni.");
}
$id_commande = $_GET['id_commande'];
require('fpdf/fpdf.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $nom_complet = $_POST['nom_complet'];
    $numero_carte = $_POST['numero_carte'];
    $cvv = $_POST['cvv'];
    $date_expiration = $_POST['date_expiration'];
    try {
        // Insérer les données dans la table paiement
        $req = $conn->prepare("INSERT INTO paiement (id_commande, nom_complet, numero_carte, cvv, date_expiration) 
                               VALUES (?, ?, ?, ?, ?)");
        $req->execute([$id_commande, $nom_complet, $numero_carte, $cvv, $date_expiration]);
        // Récupérer les informations du client et de la commande
        $commande = $conn->prepare("SELECT client.nom_client, client.email, client.adresse, produit.nom_produit, commande.quantite, commande.prix_unitaire 
                                    FROM commande
                                    JOIN client ON commande.id_client = client.id_client
                                    JOIN produit ON commande.id_produit = produit.id_produit
                                    WHERE commande.id_commande = ?");
        $commande->execute([$id_commande]);
        $commande_data = $commande->fetch(PDO::FETCH_ASSOC);
        if ($commande_data) {
            // Créer un fichier PDF
            $pdf = new FPDF();
            $pdf->AddPage();
            // Ajouter les informations du client
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(40, 10, 'Recapitulatif de la commande');
            $pdf->Ln(20);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(40, 10, 'Nom complet: ' . $commande_data['nom_client']);
            $pdf->Ln(10);
            $pdf->Cell(40, 10, 'Email: ' . $commande_data['email']);
            $pdf->Ln(10);
            $pdf->Cell(40, 10, 'Adresse: ' . $commande_data['adresse']);
            $pdf->Ln(20);
            // Ajouter les informations de la commande
            $pdf->Cell(40, 10, 'Produit: ' . $commande_data['nom_produit']);
            $pdf->Ln(10);
            $pdf->Cell(40, 10, 'Quantite: ' . $commande_data['quantite']);
            $pdf->Ln(10);
            $pdf->Cell(40, 10, 'Prix unitaire: ' . $commande_data['prix_unitaire'] . ' EUR');
            $pdf->Ln(20);
            // Sauvegardr le PDF dans un fichier
            $file_name = 'commande_' . $id_commande . '.pdf';
            $pdf->Output('F', $file_name);
            // Télécharger le fichier PDF
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $file_name . '"');
            readfile($file_name);
            exit;
        } else {
            echo "Commande introuvable.";
        }
    } catch (PDOException $e) {
        die("Erreur " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
    <title>BeautyShop - Maquillage & Parfums</title>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
    <link href="css/style.css" rel="stylesheet" />
    <link href="css/responsive.css" rel="stylesheet" />
    <style>
        .form__group {
            position: relative;
            padding: 15px 0 0;
            margin-top: 10px;
            width: 50%;
        }

        .form__field {
            font-family: inherit;
            width: 100%;
            border: 0;
            border-bottom: 2px solid #9b9b9b;
            outline: 0;
            font-size: 1.3rem;
            color: #9b9b9b;
            padding: 7px 0;
            background: transparent;
            transition: border-color 0.2s;

            ::placeholder {
                color: transparent;
            }

            :placeholder-shown~.form__label {
                font-size: 1.3rem;
                cursor: text;
                top: 20px;
            }
        }

        .form__label {
            position: absolute;
            top: 0;
            display: block;
            transition: 0.2s;
            font-size: 1rem;
            color: #9b9b9b;
        }

        .form__label {
            position: absolute;
            top: 0;
            display: block;
            transition: 0.2s;
            font-size: 1rem;
            color: #11998e;
            font-weight: 700;
        }

        .form__field:focus {

            padding-bottom: 6px;
            font-weight: 700;
            border-width: 3px;
            border-image: linear-gradient(to right, #11998e, #38ef7d);
            border-image-slice: 1;
        }

        /* reset input */
        .form__field {

            &:required,
            &:invalid {
                box-shadow: none;
            }
        }
        /* demo */
    </style>
</head>
<body>
    <div class="hero_area">
        <!-- header section -->
        <header class="header_section">
            <nav class="navbar navbar-expand-lg custom_nav-container ">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class=""></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav  ">
                        <li class="nav-item active">
                            <a class="nav-link" href="index.php">Accueil <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Boutique</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Nous contacter</a>
                        </li>
                    </ul>
                    <div class="user_option">
                        <a href="">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <span>Bienvenue, <?php echo htmlspecialchars($name); ?></span>
                            <!-- Lien de déconnexion -->
                            <span><a href="logout.php">Déconnexion</a></span>
                        </a>
                    </div>
                </div>
            </nav>
        </header>
        <section class="add_product_section layout_padding">
        <div class="container">
        <h2>Paiment</h2>
        <form method="POST"  onsubmit="return validerPaiement();">
            <div class="form-group">
                <label for="nom_complet">Nom complet</label>
                <input type="text" class="form-control" id="nom_complet" name="nom_complet" required>
            </div>
            <div class="form-group">
                <label for="numero_carte">Numéro de carte</label>
                <input type="text" class="form-control" id="numero_carte" name="numero_carte" maxlength="16" required>
            </div>
            <div class="form-group">
                <label for="cvv">CVV</label>
                <input type="text" class="form-control" id="cvv" name="cvv" maxlength="3" required>
            </div>
            <div class="form-group">
                <label for="date_expiration">Date d'expiration</label>
                <input type="text" class="form-control" id="date_expiration" name="date_expiration" required placeholder="dd/mm"   pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])" 
                title="Veuillez entrer une date au format jj/mm (par exemple : 12/08)">
            </div>
            <!-- Champ caché pour transmettre l'ID de la commande -->
            <button type="submit" class="btn btn-primary">Payer</button>
        </form>
    </div>
        </section>
    </div>
<br><br><br>
    <br> <br>
    <section class="info_section  layout_padding2-top">
        <div class="social_container">
            <div class="social_box">
                <a href="">
                    <i class="fa fa-facebook" aria-hidden="true"></i>
                </a>
                <a href="">
                    <i class="fa fa-twitter" aria-hidden="true"></i>
                </a>
                <a href="">
                    <i class="fa fa-instagram" aria-hidden="true"></i>
                </a>
                <a href="">
                    <i class="fa fa-youtube" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <div class="info_container ">
            <div class="container">
                <div style="display: flex; justify-content: space-around;" class="row">
                    <div class="col-md-6 col-lg-3">
                        <h6>
                            À PROPOS DE NOUS
                        </h6>
                        <p>
                            Chez BeautyShop, nous sommes passionnés par la beauté et nous nous engageons à offrir une vaste sélection de produits de maquillage, de soins de la peau et de parfums. Notre objectif est de vous aider à vous sentir belle et confiante, avec des produits de qualité à portée de main.
                        </p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h6>
                            BESOIN D'AIDE ?
                        </h6>
                        <p>
                            Notre équipe est là pour vous aider ! Que vous ayez des questions sur nos produits ou que vous ayez besoin de conseils sur votre commande, n'hésitez pas à nous contacter. Vous pouvez consulter notre FAQ ou nous joindre par e-mail ou téléphone.
                        </p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h6>
                            CONTACT US
                        </h6>
                        <div class="info_link-box">
                            <a href="">
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                <span> hay bensouda fes</span>
                            </a>
                            <a href="">
                                <i class="fa fa-phone" aria-hidden="true"></i>
                                <span>+01 12345678901</span>
                            </a>
                            <a href="">
                                <i class="fa fa-envelope" aria-hidden="true"></i>
                                <span> ikrame@gmail.com</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- footer section -->
        <footer class=" footer_section">
            <div class="container">
                <p>
                    &copy; <span id="displayYear"></span> All Rights Reserved By ikrame </p>
            </div>
        </footer>
    </section>
    <!-- end info section -->
    <script>
    function validerPaiement() {
        // Récupérer les valeurs des champs
        var nomComplet = document.getElementById("nom_complet").value.trim();
        var numeroCarte = document.getElementById("numero_carte").value.trim();
        var cvv = document.getElementById("cvv").value.trim();
        // Validation du nom complet (ne doit pas être vide)
        if (nomComplet === "") {
            alert("Le nom complet est obligatoire.");
            return false;
        }
        // Validation du numéro de carte (16 chiffres)
        var regexCarte = /^[0-9]{16}$/;
        if (!regexCarte.test(numeroCarte)) {
            alert("Le numéro de carte doit contenir 16 chiffres.");
            return false;
        }
        // Validation du CVV (3 chiffres)
        var regexCVV = /^[0-9]{3}$/;
        if (!regexCVV.test(cvv)) {
            alert("Le CVV doit contenir 3 chiffres.");
            return false;
        }
             // Si tout est correct, on soumet le formulaire
        return true;
    }
</script>
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
    </script>
    <script src="js/custom.js"></script>
</body>
</html>