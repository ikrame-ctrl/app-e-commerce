<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");  
} else {
  $name = '';
  if (isset($_SESSION['user_id'])) {
      $name = $_SESSION['user_name'];
  }else {
      $name = 'Utilisateur'; // Valeur par défaut si le nom d'utilisateur n'est pas défini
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

  :placeholder-shown ~ .form__label {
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
    font-weight:700;    
  }
.form__field:focus {
  
  padding-bottom: 6px;  
  font-weight: 700;
  border-width: 3px;
  border-image: linear-gradient(to right, #11998e,#38ef7d);
  border-image-slice: 1;
}
/* reset input */
.form__field{
  &:required,&:invalid { box-shadow:none; }
}
/* demo */
  </style>
</head>
<body>
<?php
require("connecter.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $categorie = $_POST['categorie'];
    $nom_produit = trim($_POST['nom_produit']);
    $description = trim($_POST['description']);
    $prix = trim($_POST['prix']);
    $stock = trim($_POST['stock']);
    // Gestion de l'image
    if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] == 0) {
        $image_name = $_FILES['image_url']['name'];
        $image_tmp_name = $_FILES['image_url']['tmp_name'];
        // Dossier de destination des images
        $target_dir = "uploads/";
        $unique_image_name = uniqid() . '_' . basename($image_name);
        $target_file = $target_dir . $unique_image_name;
        // Vérification du type de fichier
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $valid_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($image_file_type, $valid_extensions)) {
            // Déplacer l'image dans le dossier cible
            if (move_uploaded_file($image_tmp_name, $target_file)) {
                try {
                    // Insertion dans la base de données
                    $req = $conn->prepare("INSERT INTO produit (categorie, nom_produit, description, prix, stock, image_url) 
                                           VALUES (?, ?, ?, ?, ?, ?)");
                    $req->execute([$categorie, $nom_produit, $description, $prix, $stock, $target_file]);
                    header("Location:index.php"); // Rediriger vers la page des produits après succès
                    exit;
                } catch (PDOException $e) {
                    die("Erreur " . $e->getMessage());
                }
            } else {
                echo "Erreur lors du téléchargement de l'image.";
            }
        } else {
            echo "Type de fichier non valide. Seuls les fichiers JPG, JPEG, PNG et GIF sont acceptés.";
        }
    } else {
        echo "Veuillez télécharger une image.";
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
    <div class="heading_container heading_center">
      <h2>Ajouter un Produit</h2>
    </div>
<form method="POST" class="product_form" onsubmit="return validateForm()" enctype="multipart/form-data">
        <div class="row">
          <!-- Nom du produit -->
          <div class="col-md-6">
            <div class="form__group field">
              <input type="text" class="form__field" name="nom_produit" id="nom_produit" placeholder="Nom du produit" required />
              <label for="nom_produit" class="form__label">Nom du Produit</label>
              <div class="error-message" id="error-nom_produit"></div>
            </div>
          </div>
          <!-- Catégorie -->
          <div class="col-md-6">
            <div class="form__group field">
              <select name="categorie" id="id_categorie" class="form__field" required>
                <option value="">Sélectionnez une catégorie</option>
                <option value="parfums">parfums</option>
                <option value="maquillage">maquillage</option>
              </select>
              <label for="id_categorie" class="form__label">Catégorie</label>
              <div class="error-message" id="error-id_categorie"></div>
            </div>
          </div>
        </div><br><br>
        <!-- Description -->
        <div class="form__group field">
          <textarea name="description" id="description" class="form__field" placeholder="Description du produit" required></textarea>
          <label for="description" class="form__label">Description</label>
          <div class="error-message" id="error-description"></div>
        </div>
      <br><br>
        <div class="row">
          <!-- Prix -->
          <div class="col-md-6">
            <div class="form__group field">
              <input type="number" class="form__field" name="prix" id="prix" placeholder="Prix du produit" step="0.01" required />
              <label for="prix" class="form__label">Prix</label>
              <div class="error-message" id="error-prix"></div>
            </div>
          </div>
          <!-- Stock -->
          <div class="col-md-6">
            <div class="form__group field">
              <input type="number" class="form__field" name="stock" id="stock" placeholder="Quantité en stock" required />
              <label for="stock" class="form__label">Stock</label>
              <div class="error-message" id="error-stock"></div>
            </div>
          </div>
        </div>
      <br><br>
        <!-- URL de l'image -->
        <div class="form__group field">
          <input type="file" class="form__field" name="image_url" id="image_url" placeholder="URL de l'image" required />
          <label for="image_url" class="form__label">l'image</label>
          <div class="error-message" id="error-image_url"></div>
        </div>
        <!-- Bouton de soumission --><br><br>
        <div class="d-flex justify-content-center"> 
          <button type="submit" class="btn btn-primary">
            Ajouter le Produit
          </button>
        </div>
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
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <script src="js/custom.js"></script>
  <script>
    function validateForm() {
      let isValid = true;
      // Réinitialiser les messages d'erreur
      document.querySelectorAll('.error-message').forEach(function(msg) {
        msg.innerText = '';
      });
      // Validation Nom du Produit
      const nomProduit = document.getElementById('nom_produit');
      if (nomProduit.value.trim() === '') {
        document.getElementById('error-nom_produit').innerText = 'Le nom du produit est requis.';
        isValid = false;
      }
      // Validation Catégorie
      const categorie = document.getElementById('id_categorie');
      if (categorie.value === '') {
        document.getElementById('error-id_categorie').innerText = 'Veuillez sélectionner une catégorie.';
        isValid = false;
      }
      // Validation Description
      const description = document.getElementById('description');
      if (description.value.trim() === '') {
        document.getElementById('error-description').innerText = 'La description est requise.';
        isValid = false;
      }
      // Validation Prix
      const prix = document.getElementById('prix');
      if (prix.value.trim() === '' || isNaN(prix.value) || parseFloat(prix.value) <= 0) {
        document.getElementById('error-prix').innerText = 'Veuillez entrer un prix valide.';
        isValid = false;
      }
      // Validation Stock
      const stock = document.getElementById('stock');
      if (stock.value.trim() === '' || isNaN(stock.value) || parseInt(stock.value) < 0) {
        document.getElementById('error-stock').innerText = 'Veuillez entrer une quantité de stock valide.';
        isValid = false;
      }
      // Validation URL de l'image
      const imageUrl = document.getElementById('image_url');
      if (imageUrl.value.trim() === '') {
        document.getElementById('error-image_url').innerText = 'L\'URL de l\'image est requise.';
        isValid = false;
      } else {
        // Vérifier si c'est une URL valide
      // Validation URL de l'image
      const imageUrl = document.getElementById('image_url');
      if (imageUrl.files.length === 0) {
          document.getElementById('error-image_url').innerText = 'Veuillez sélectionner une image.';
          isValid = false;
      } 
      }
      return isValid;
    }
    </script>
</body>
</html>