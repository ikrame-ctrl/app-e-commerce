<?php
session_start();
// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    $isLoggedIn = false;
} else {
    $isLoggedIn = true;
    // Vérifie si 'name' existe avant d'y accéder
    $name = '';
    
    if (isset($_SESSION['user_id'])) {
        $name = $_SESSION['user_name'];
    }else {
        $name = 'Utilisateur'; // Valeur par défaut si le nom d'utilisateur n'est pas défini
    }
}
require("connecter.php"); // Inclure le fichier de connexion
$isAdmin = false;
if (isset($_SESSION['email'],$_SESSION['password'])) {
try {

            // Vérification de l'utilisateur dans la base de données
            $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
            $stmt->execute([$_SESSION['email']]);
            $user = $stmt->fetch();
            if ($user['email']==$_SESSION['email'] && $user['password']==$_SESSION['password'] ) { 
                $isAdmin = true;
            } else {
                // Email ou mot de passe incorrect*l
                $error_message = "Email ou mot de passe incorrect.";
            }
        } catch (PDOException $e) {
            die("Erreur : " . $e->getMessage());
        }}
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
</head>
<body>
<?php
// Vérifier si le formulaire a été soumis
$afficherTousProduits = false;
if (isset($_POST['voir_tous_produits'])) {
    $afficherTousProduits = true; // Mettre à jour la variable pour afficher tous les produits
}
// Préparer la requête pour récupérer un maximum de 15 produits
$req = $conn->prepare("SELECT * FROM produit");
$req->execute();
$produits = $req->fetchAll(PDO::FETCH_ASSOC); // Récupérer les produits
// Préparer la requête pour récupérer tous les produits si nécessaire
$produits = array_reverse($produits);
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['commander'])) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['user_id'])) {
        // Rediriger l'utilisateur vers la page de connexion s'il n'est pas connecté
        header("Location: login.php");
        exit;
    }
    // Récupérer les informations de la commande depuis le formulaire
    $id_client = $_SESSION['user_id']; // ID de l'utilisateur connecté
    $id_produit = $_POST['id_produit']; // ID du produit à partir du formulaire
    $quantite = $_POST['quantite']; // quantite commandée
    $prix_unitaire = $_POST['prix_unitaire']; // Prix unitaire du produit
    $prix_unitaire= $prix_unitaire*$quantite ;
    $date_commande = date('Y-m-d'); // Date de la commande (aujourd'hui)
   // Assurez-vous que ce code se trouve juste après l'insertion de la commande
try {
  // Insertion de la commande dans la base de données
  $req = $conn->prepare("INSERT INTO commande (id_client, id_produit, quantite, prix_unitaire, date_commande) 
                         VALUES (?, ?, ?, ?, ?)");
  $req->execute([$id_client, $id_produit, $quantite, $prix_unitaire, $date_commande]);
  // Récupérer l'ID de la commande insérée
  $id_commande = $conn->lastInsertId();
  // Rediriger vers la page de paiement avec l'ID de la commande
  header("Location: paiment.php?id_commande=". $id_commande);
  exit;
} catch (PDOException $e) {
  die("Erreur lors de l'insertion de la commande : " . $e->getMessage());
}
}
// Vérifier si le formulaire de contact a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['envoyer'], $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['message'])) {
  // Récupérer les données du formulaire
  $nom = $_POST['name'];
  $email = $_POST['email'];
  $telephone = $_POST['phone'];
  $message = $_POST['message'];

  try {
      // Insérer les données dans la table contact
      $req = $conn->prepare("INSERT INTO contact (nom, email, telephone, message) VALUES (?, ?, ?, ?)");
      $req->execute([$nom, $email, $telephone, $message]);

      // Optionnel : Message de confirmation
      echo "<script>alert('Votre message a été envoyé avec succès !');</script>";
  } catch (PDOException $e) {
      die("Erreur lors de l'insertion du message : " . $e->getMessage());
  }
}
?>
  <div class="hero_area">
   <!-- header section -->
   <header class="header_section">
      <nav class="navbar navbar-expand-lg custom_nav-container ">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class=""></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav">
            <li class="nav-item active">
              <a class="nav-link" href="index.php">Accueil <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#shop_section">Boutique</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#contact_section">Nous contacter</a>
            </li>
            <li class="nav-item">
            <?php if ($isAdmin): ?>
              <a class="nav-link" href="Ajouter.php">Ajouter</a>
            <?php endif; ?>
            </li>
          </ul>
          <div class="user_option">
              <a href="">
                  <i class="fa fa-user" aria-hidden="true"></i>
                  <?php if ($isLoggedIn): ?>
                      <span>Bienvenue, <?php echo htmlspecialchars($name); ?></span>
                      <!-- Lien de déconnexion -->
                      <span><a href="logout.php">Déconnexion</a></span>
                  <?php else: ?>
                      <!-- Lien de connexion si non connecté -->
                      <span><a href="login.php">Connexion</a></span>
                  <?php endif; ?>
              </a>
          </div>
        </div>
      </nav>
    </header>
    <section class="slider_section">
      <div class="slider_container">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-7">
                    <div class="detail-box">
                      <h1>Découvrez nos <br> Produits de Beauté</h1>
                      <p>Explorez une large gamme de maquillage et de parfums de qualité supérieure, adaptés à chaque style.</p>
                      <a href="#contact_section">Nous contacter</a>
                    </div>
                  </div>
                  <div class="col-md-5 ">
                    <div class="img-box">
                      <img src="images/slider-img.png" alt="" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="carousel-item ">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-7">
                    <div class="detail-box">
                      <h1>Découvrez nos <br> Produits de Beauté</h1>
                      <p>Explorez une large gamme de maquillage et de parfums de qualité supérieure, adaptés à chaque style.</p>
                      <a href="#contact_section">Nous contacter</a>
                    </div>
                  </div>
                  <div class="col-md-5 ">
                    <div class="img-box">
                      <img src="images/slider-img.png" alt="" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="carousel-item ">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-7">
                    <div class="detail-box">
                      <h1>Découvrez nos <br> Produits de Beauté</h1>
                      <p>Explorez une large gamme de maquillage et de parfums de qualité supérieure, adaptés à chaque style.</p>
                      <a href="#contact_section">Nous contacter</a>
                    </div>
                  </div>
                  <div class="col-md-5 ">
                    <div class="img-box">
                      <img src="images/slider-img.png" alt="" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel_btn-box">
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
              <i class="fa fa-arrow-left" aria-hidden="true"></i>
              <span class="sr-only">Précédent</span>
            </a>
            <img src="images/line.png" alt="" />
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
              <i class="fa fa-arrow-right" aria-hidden="true"></i>
              <span class="sr-only">Suivant</span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </div>
  <!-- end hero area -->
<!-- shop section -->
<section class="shop_section layout_padding" id='shop_section'>
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Derniers Produits</h2>
        </div>
        <div class="row">
        <?php
        // Vérifier si des produits existent
        if (!empty($produits)) {
            // Afficher chaque produit avec foreach
            foreach ($produits as $row) {
              echo '<div class="col-sm-6 col-md-4 col-lg-3">';
              echo '<div class="box">';
              echo '<div class="img-box">';
              echo '<img src="' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['nom_produit']) . '">';
              echo '</div>';
              echo '<div class="detail-box">';
              echo '<h6>' . htmlspecialchars($row['nom_produit']) . '</h6>';
              echo '<h6>Price <span>' . number_format($row['prix'], 2) . ' Dh</span></h6>';
              echo '</div>';
              echo '<form method="POST">';
              echo '<input type="hidden" name="id_produit" value="'.htmlspecialchars($row['id_produit']).'">';
              echo '<input type="hidden" name="prix_unitaire" value="'.htmlspecialchars($row['prix']).'">';
              echo '<input type="number" name="quantite" value="1" min="1" class="form-control" style="width: 60px;">';
              echo '<br><button type="submit" class="add-to-cart-btn" name="commander">Achete</button><br>';
              echo '</form>';          
              echo '</div>'; // fin de la box
              echo '</div>'; // fin de la colonne
          } 
        } else {
            echo '<p>Aucun produit trouvé.</p>';
        }
        ?> 
        </div></a>        
    </div>
</section>
  <!-- end shop section -->
  <section class="contact_section" id="contact_section">
    <div class="container px-0">
      <div class="heading_container ">
        <h2 class="">
          Contact Us
        </h2>
      </div>
    </div>
    <div class="container container-bg">
      <div class="row">
        <div class="col-lg-7 col-md-6 px-0">
          <div class="map_container">
            <div class="map-responsive">
              <iframe src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA0s1a7phLN0iaD6-UE7m4qP-z21pH0eSc&q=Eiffel+Tower+fes+maroc" width="600" height="300" frameborder="0" style="border:0; width: 100%; height:100%" allowfullscreen></iframe>
            </div>
          </div>
        </div>
    <div class="col-md-6 col-lg-5 px-0">
  <form action="#" method="POST">
    <div>
      <input type="text" name="name" placeholder="Nom " required />
    </div>
    <div>
      <input type="email" name="email" placeholder="Email" required />
    </div>
    <div>
      <input type="text" name="phone" placeholder="Telephone" required />
    </div>
    <div>
      <textarea class="message-box" name="message" placeholder="Message" required></textarea>
    </div>
    <div class="d-flex">
      <button type="submit" name="envoyer">
        ENVOYER
      </button>
    </div>
  </form>
</div>
      </div>
    </div>
</section>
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
                <span>+21212345678</span>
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
  function updateQuantity(productId, change) {
    const quantityElement = document.getElementById('quantity-' + productId);
    let currentQuantity = parseInt(quantityElement.textContent);
    // Mettre à jour la quantite
    currentQuantity += change;
    // Ne pas laisser la quantite être inférieure à 1
    if (currentQuantity < 1) {
        currentQuantity = 1;
    }
    quantityElement.textContent = currentQuantity; // Mettre à jour l'affichage
}
function addToCart(productId) {
    const quantityElement = document.getElementById('quantity-' + productId);
    const quantity = parseInt(quantityElement.textContent);
    // Envoyer la commande à PHP via AJAX
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ productId: productId, quantity: quantity }),
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message); // Afficher un message de confirmation
    })
    .catch(error => {
        console.error('Erreur:', error);
    });
}
</script>
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <script src="js/custom.js"></script>
</body>

</html>