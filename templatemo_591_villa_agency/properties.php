<?php
// 1. Connexion à la base
$conn = mysqli_connect('localhost', 'root', '', 'projet_hotel');
if (!$conn) {
  die("Erreur de connexion : " . mysqli_connect_error());
}

// 2. Requête SQL
$sql = "SELECT * FROM chambres";
$result = mysqli_query($conn, $sql);

// 3. Génère le HTML ici, boucle sur $result
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <title>Villa Agency - Property Listing by TemplateMo</title>
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
</head>
<body>

<!-- ***** Preloader Start ***** -->
<div id="js-preloader" class="js-preloader">
  <div class="preloader-inner">
    <span class="dot"></span>
    <div class="dots">
      <span></span><span></span><span></span>
    </div>
  </div>
</div>
<!-- ***** Preloader End ***** -->

<div class="sub-header">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 col-md-8">
        <ul class="info">
          <li><i class="fa fa-envelope"></i> info@company.com</li>
          <li><i class="fa fa-map"></i> Sunny Isles Beach, FL 33160</li>
        </ul>
      </div>
      <div class="col-lg-4 col-md-4">
        <ul class="social-links">
          <li><a href="#"><i class="fab fa-facebook"></i></a></li>
          <li><a href="https://x.com/minthu" target="_blank"><i class="fab fa-twitter"></i></a></li>
          <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
          <li><a href="#"><i class="fab fa-instagram"></i></a></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<header class="header-area header-sticky">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <nav class="main-nav">
          <a href="index.php" class="logo"><h1>Villa</h1></a>
          <ul class="nav">
            <li><a href="index.php">Home</a></li>
            <li><a href="properties.php" class="active">Properties</a></li>
            <li><a href="property-details.php">Property Details</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="#"><i class="fa fa-calendar"></i> Schedule a visit</a></li>
          </ul>
          <a class='menu-trigger'><span>Menu</span></a>
        </nav>
      </div>
    </div>
  </div>
</header>

<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <span class="breadcrumb"><a href="#">Home</a> / Properties</span>
        <h3>Properties</h3>
      </div>
    </div>
  </div>
</div>

<div class="section properties">
  <div class="container">
    <ul class="properties-filter">
      <li><a class="is_active" href="#!" data-filter="*">Show All</a></li>
      <li><a href="#!" data-filter=".adv">Apartment</a></li>
      <li><a href="#!" data-filter=".str">Villa House</a></li>
      <li><a href="#!" data-filter=".rac">Penthouse</a></li>
    </ul>
    <div class="row properties-box">
      <?php while ($chambre = mysqli_fetch_assoc($result)):
        $imgRel = basename($chambre['image']);
        $imgPath = 'assets/images/' . $imgRel;
      ?>
      <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items">
        <div class="item">
          <a href="property-details.php?id_chambres=<?= htmlspecialchars($chambre['id_chambres']) ?>">
            <img src="<?= htmlspecialchars($imgPath) ?>" alt="Chambre <?= htmlspecialchars($chambre['numero']) ?>">
          </a>
          <span class="category"><?= htmlspecialchars($chambre['type']) ?></span>
          <h6>$<?= htmlspecialchars($chambre['prix']) ?></h6>
          <h4>
            <a href="property-details.php?id_chambres=<?= htmlspecialchars($chambre['id_chambres']) ?>">
              Chambre Nº <?= htmlspecialchars($chambre['numero']) ?>
            </a>
          </h4>
          <ul>
            <li>Description: <span><?= htmlspecialchars($chambre['description']) ?></span></li>
            <li>Type: <span><?= htmlspecialchars($chambre['type']) ?></span></li>
            <li>Prix: <span>$<?= htmlspecialchars($chambre['prix']) ?></span></li>
            <li>Date dispo: <span><?= htmlspecialchars($chambre['date_dispo']) ?></span></li>
            <li>Disponibilité: <span><?= htmlspecialchars($chambre['disponibilite'] ? "Disponible" : "Non disponible") ?></span></li>
            <li>Services: <span><?= htmlspecialchars($chambre['services']) ?></span></li>
          </ul>
          <div class="main-button">
            <a href="property-details.php?id_chambres=<?= htmlspecialchars($chambre['id_chambres']) ?>">Voir détails</a>
          </div>
          <div class="main-button">
            <a href="#" onclick="alert('La visite est programmée !')">Schedule a visit</a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

  <!-- Footer -->
  <footer class="footer">
    <style>
      .footer {
        background-color: #111;
        color: #ccc;
        padding: 40px 0 20px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
      }
  
      .footer-logo {
        font-size: 20px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 15px;
      }
  
      .footer-logo span {
        color: #f15a24; /* orange vif du mot Contact */
      }
  
      .footer h5 {
        color: #f15a24;
        font-size: 16px;
        margin-bottom: 15px;
        font-weight: 600;
      }
  
      .footer p {
        margin-bottom: 8px;
        line-height: 1.6;
      }
  
      .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
      }
  
      .footer-links li {
        margin-bottom: 6px;
      }
  
      .footer-links a {
        color: #ccc;
        text-decoration: none;
        transition: color 0.3s;
      }
  
      .footer-links a:hover {
        color: #f15a24;
      }
  
      .newsletter {
        display: flex;
        margin-top: 10px;
      }
  
      .newsletter input {
        flex: 1;
        padding: 8px;
        border: none;
        border-radius: 4px 0 0 4px;
        outline: none;
      }
  
      .newsletter button {
        background-color: #f15a24;
        border: none;
        color: #fff;
        padding: 8px 12px;
        border-radius: 0 4px 4px 0;
        cursor: pointer;
        transition: background-color 0.3s;
      }
  
      .newsletter button:hover {
        background-color: #d94f20;
      }
  
      .footer hr {
        border: none;
        border-top: 1px solid #333;
        margin: 20px 0;
      }
  
      .footer-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #888;
        font-size: 13px;
        flex-wrap: wrap;
      }
  
      .social-links a {
        color: #ccc;
        margin-left: 10px;
        font-size: 16px;
        transition: color 0.3s;
      }
  
      .social-links a:hover {
        color: #f15a24;
      }
  
      @media (max-width: 768px) {
        .footer-bottom {
          flex-direction: column;
          text-align: center;
        }
        .social-links {
          margin-top: 10px;
        }
      }
    </style>
  
    <div class="container">
      <div class="row gy-4">
        <!-- Logo et description -->
        <div class="col-lg-3 col-md-6">
          <h4 class="footer-logo">Réservation<span>Hôtel</span></h4>
          <p>Réservez facilement votre prochain séjour dans les meilleurs hôtels au Canada et à l’international. Confort, qualité et service garantis.</p>
        </div>
  
        <!-- Liens utiles -->
        <div class="col-lg-3 col-md-6">
          <h5>Liens utiles</h5>
          <ul class="footer-links">
            <li><a href="index.html">Accueil</a></li>
            <li><a href="hotels.html">Nos hôtels</a></li>
            <li><a href="hotel-details.html">Détails</a></li>
            <li><a href="contact.html">Contact</a></li>
          </ul>
        </div>
  
        <!-- Support -->
        <div class="col-lg-3 col-md-6">
          <h5>Support</h5>
          <ul class="footer-links">
            <li><a href="#">FAQ</a></li>
            <li><a href="#">Conditions générales</a></li>
            <li><a href="#">Confidentialité</a></li>
            <li><a href="#">Service client</a></li>
          </ul>
        </div>
  
        <!-- Contact et newsletter -->
        <div class="col-lg-3 col-md-6">
          <h5>Contact</h5>
          <p>📍 123 Rue Principale, Gatineau, Canada</p>
          <p>📞 +1 234 567 890</p>
          <p>📧 contact@hotelbooking.com</p>
          <div class="newsletter">
            <input type="email" placeholder="Votre e-mail" />
            <button>S’inscrire</button>
          </div>
        </div>
      </div>
  
      <hr>
  
      <!-- Bas du footer -->
      <div class="footer-bottom">
        <p>© 2025 RéservationHôtel. Tous droits réservés.</p>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/counter.js"></script>
  <script src="assets/js/custom.js"></script>

  </body>
</html>
<?php mysqli_close($conn); ?>
