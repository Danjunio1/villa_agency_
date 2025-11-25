<?php
// --- Connexion DB ---
$conn = mysqli_connect('localhost','root','root','projet_hotel');
if (!$conn) die("Erreur DB : ".mysqli_connect_error());

// --- Vérifier si id_chambres est dans l’URL ---
if (!isset($_GET['id_chambres'])) {
  die("<h2 style='text-align:center;margin-top:50px;'>Aucune chambre sélectionnée.</h2>");
}

$id = intval($_GET['id_chambres']);

// --- Charger la chambre ---
$sql = "SELECT * FROM chambres WHERE id_chambres = $id";
$res = mysqli_query($conn, $sql);
$chambre = mysqli_fetch_assoc($res);

if (!$chambre) {
  die("<h2 style='text-align:center;margin-top:50px;'>Chambre introuvable.</h2>");
}

$imgPath = "assets/images/" . basename($chambre['image']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <title>Réservation Hôtel - Détails de la chambre</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

</head>

<body>

  <!-- ***** Préchargeur ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Fin Préchargeur ***** -->

  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8">
          <ul class="info">
            <li><i class="fa fa-envelope"></i> contact@hotelbooking.com</li>
            <li><i class="fa fa-map"></i> 123 Rue Principale, Gatineau, Canada</li>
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

  <!-- ***** Header ***** -->
  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">

            <!-- Logo -->
            <a href="index.pho" class="logo">
              <h1>Villa</h1>
            </a>

            <!-- Menu -->
            <ul class="nav">
        <li><a href="index.php" >Accueil</a></li>
                      <li><a href="properties.php"class="active">Nos Chambres</a></li>
                      <li><a href="services.php">Nos services</a></li>
                      <li><a href="contact.php">Contactez-nous</a></li>
            </ul>

            <!-- Menu mobile -->
            <a class='menu-trigger'>
              <span>Menu</span>
            </a>

          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Fin Header ***** -->

  <!-- ***** Bandeau haut de page ***** -->
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <h3>DÉTAILS DE LA CHAMBRE</h3>
        </div>
      </div>
    </div>
  </div>

<!-- ***** Section Détails Chambre ***** -->
<div class="single-property section">
  <div class="container">
    <div class="row">

      <!-- COLONNE GAUCHE -->
      <div class="col-lg-8">

        <!-- Image principale -->
        <div class="main-image mb-4">
          <img src="<?= htmlspecialchars($imgPath) ?>" 
               alt="Chambre <?= htmlspecialchars($chambre['numero']) ?>" 
               style="width:100%; border-radius:14px; object-fit:cover; max-height:450px;">
        </div>

        <!-- Infos chambre -->
        <div class="main-content">
          <span class="category" 
                style="background:#ff6f3c;color:#fff;padding:6px 14px;border-radius:20px;font-weight:600;">
            <?= htmlspecialchars($chambre['type']) ?>
          </span>

          <h2 class="mt-3 mb-2" style="font-weight:700;">
            Chambre Nº <?= htmlspecialchars($chambre['numero']) ?>
          </h2>

          <h5 class="text-muted mb-4">
            Prix : <strong style="color:#ff6f3c;">$<?= htmlspecialchars($chambre['prix']) ?></strong> / nuit
          </h5>

          <p style="font-size:16px; line-height:1.7;">
            <?= nl2br(htmlspecialchars($chambre['description'])) ?>
          </p>
<br>
          <!-- BOUTON DE RÉSERVATION -->
      <a href="reservation.php?id_chambres=<?= $chambre['id_chambres'] ?>" 
   class="btn-reserver btn-large">
   <i class="fa fa-calendar-check"></i> Réserver maintenant
</a>

<?php if ($chambre['disponibilite'] == 0): ?>
  <style>
    .btn-reserver {
      pointer-events: none !important;
      opacity: .5 !important;
      cursor: not-allowed !important;
    }
  </style>
<?php endif; ?>

<style>
.btn-reserver{
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 28px;
  background: linear-gradient(90deg, #ff6f3c, #ff914d);
  color: #fff;
  border-radius: 50px;
  font-size: 18px;
  font-weight: 600;
  text-decoration: none;
  box-shadow: 0 6px 18px rgba(255,111,60,0.35);
  transition: all .25s ease;
  letter-spacing: .5px;
}

.btn-reserver i{
  font-size: 20px;
}

.btn-reserver:hover{
  filter: brightness(1.08);
  transform: translateY(-3px);
  box-shadow: 0 10px 26px rgba(255,111,60,0.45);
}

.btn-reserver:active{
  transform: scale(.98);
  box-shadow: 0 4px 12px rgba(255,111,60,0.30);
}
.btn-large{
  width: 100%;
  justify-content: center;
  max-width: 420px;
}


</style>

          <hr class="my-4">

          <h4 class="mb-3">Informations générales</h4>

          <ul style="list-style:none; padding:0; font-size:16px;">
            <li><strong>Disponibilité :</strong>
              <?= $chambre['disponibilite'] ? '<span style="color:green;">Disponible</span>' : '<span style="color:red;">Non disponible</span>' ?>
            </li>

            <li><strong>Date disponible :</strong>
              <?= htmlspecialchars($chambre['date_dispo']) ?>
            </li>

            <li><strong>Services inclus :</strong>
              <?= htmlspecialchars($chambre['services']) ?>
            </li>
          </ul>

        </div>

        <!-- Accordéon -->
        <div class="accordion mt-5" id="accordionExample">

          <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                Informations supplémentaires
              </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show">
              <div class="accordion-body">
                Retrouvez les services : stationnement, spa, restaurants, attractions, transports, etc.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
              <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                Comment réserver ?
              </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse">
              <div class="accordion-body">
                Choisissez vos dates, confirmez votre séjour, et recevez immédiatement une confirmation sécurisée.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
              <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                Pourquoi nous choisir ?
              </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse">
              <div class="accordion-body">
                Service client 24/7, propreté garantie, prix compétitifs et satisfaction assurée.
              </div>
            </div>
          </div>

        </div>

      </div> <!-- FIN COLONNE GAUCHE -->



      <!-- COLONNE DROITE : INFO RAPIDE -->
      <div class="col-lg-4">

        <div class="info-table" style="border-radius:14px; box-shadow:0 4px 18px rgba(0,0,0,0.1);">
          <ul>

            <li>
              <img src="assets/images/info-icon-01.png" alt="" style="max-width:52px;">
              <h4><?= htmlspecialchars($chambre['prix']) ?> $<br><span>Prix par nuit</span></h4>
            </li>

            <li>
              <img src="assets/images/info-icon-02.png" alt="" style="max-width:52px;">
              <h4><?= htmlspecialchars($chambre['type']) ?><br><span>Type de chambre</span></h4>
            </li>

            <li>
              <img src="assets/images/info-icon-03.png" alt="" style="max-width:52px;">
              <h4><?= $chambre['disponibilite'] ? "Disponible" : "Non disponible" ?><br>
                <span>Statut</span></h4>
            </li>

            <li>
              <img src="assets/images/info-icon-04.png" alt="" style="max-width:52px;">
              <h4><?= htmlspecialchars($chambre['date_dispo']) ?><br><span>Date de disponibilité</span></h4>
            </li>

          </ul>
        </div>

      </div> <!-- FIN COLONNE DROITE -->

    </div>
  </div>
</div>

</div>

  <!-- ***** Fin Section Détails Chambre ***** -->

  <!-- ***** Section Meilleures Offres (onglets) ***** -->
  <?php
// Charger 3 offres (autres chambres disponibles)
$sqlDeals = "SELECT * FROM chambres WHERE id_chambres != $id ORDER BY RAND() LIMIT 3";
$deals = mysqli_query($conn, $sqlDeals);
?>

<div class="section best-deal">
  <div class="container">

    <!-- TITRE -->
    <div class="row mb-4">
      <div class="col-lg-4">
        <div class="section-heading">
          <h6>| Offres recommandées</h6>
          <h2>Découvrez nos meilleures options pour votre séjour</h2>
        </div>
      </div>
    </div>

    <!-- CONTENU -->
    <div class="row g-4">

      <?php while($deal = mysqli_fetch_assoc($deals)): ?>
      <?php $imgDeal = "assets/images/" . basename($deal['image']); ?>

      <div class="col-lg-4">
        <div class="deal-card">

          <!-- IMAGE -->
          <div class="deal-image">
            <img src="<?= $imgDeal ?>" alt="Offre chambre <?= htmlspecialchars($deal['numero']) ?>">
            <span class="deal-tag"><?= htmlspecialchars($deal['type']) ?></span>
          </div>

          <!-- TEXTE -->
          <div class="deal-body">
            <h4>Chambre Nº <?= htmlspecialchars($deal['numero']) ?></h4>
            <p>
              Prix : <strong>$<?= htmlspecialchars($deal['prix']) ?></strong><br>
              Disponibilité :
              <span class="<?= $deal['disponibilite'] ? 'text-success' : 'text-danger' ?>">
                <?= $deal['disponibilite'] ? 'Disponible' : 'Non disponible' ?>
              </span>
            </p>

            <a href="property-details.php?id_chambres=<?= htmlspecialchars($deal['id_chambres']) ?>"
               class="deal-btn">
               Voir cette offre
            </a>
          </div>

        </div>
      </div>

      <?php endwhile; ?>

    </div>

  </div>
</div>

<style>
  
/* CARD */
.deal-card{
  background:#fff;
  border-radius:14px;
  overflow:hidden;
  box-shadow:0 8px 28px rgba(0,0,0,.08);
  transition:all .25s ease;
}
.deal-card:hover{
  transform:translateY(-6px);
  box-shadow:0 14px 40px rgba(0,0,0,.12);
}

/* IMAGE */
.deal-image{
  position:relative;
  width:100%;
  height:220px;
  overflow:hidden;
}
.deal-image img{
  width:100%; height:100%;
  object-fit:cover;
  transition:transform .3s ease;
}
.deal-card:hover .deal-image img{
  transform:scale(1.06);
}

/* TAG */
.deal-tag{
  position:absolute;
  bottom:12px; right:12px;
  background:#f15a24;
  color:#fff;
  padding:6px 12px;
  border-radius:8px;
  font-size:.85rem;
  font-weight:600;
}

/* BODY */
.deal-body{
  padding:18px 20px;
}

/* TITRE */
.deal-body h4{
  font-size:1.2rem;
  font-weight:700;
  margin-bottom:8px;
}

/* BOUTON */
.deal-btn{
  display:inline-block;
  margin-top:10px;
  padding:10px 16px;
  background:#f15a24;
  color:#fff;
  font-weight:600;
  border-radius:8px;
  text-decoration:none;
  transition:background .25s;
}
.deal-btn:hover{
  background:#d94f20;
}
</style>

  <!-- ***** Fin Section Meilleures Offres ***** -->


  <!-- ***** Footer ***** -->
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
        color: #f15a24;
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
           <li><a href="index.php" >Accueil</a></li>
                      <li><a href="properties.php" class="active">Nos Chambres</a></li>
                      <li><a href="services.php">Nos services</a></li>
                      <li><a href="contact.php">Contactez-nous</a></li>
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

        <!-- Contact + Newsletter -->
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
  <!-- ***** Fin Footer ***** -->

  <!-- Scripts -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/counter.js"></script>
  <script src="assets/js/custom.js"></script>

</body>
</html>
