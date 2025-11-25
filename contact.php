<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <title>Réservation Hôtel - Contact</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
</head>

<body>

  <!-- Sous-header -->
  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8">
          <ul class="info">
            <li><i class="fa fa-envelope"></i> info@hotelbooking.com</li>
            <li><i class="fa fa-map"></i> 123 Rue Principale, Gatineau, Canada</li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <ul class="social-links">
            <li><a href="#"><i class="fab fa-facebook"></i></a></li>
            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
            <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Header -->
  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <a href="index.php
            " class="logo">
              <h1>Villa</h1>
            </a>
            <ul class="nav">
           <li><a href="index.php" >Accueil</a></li>
                      <li><a href="properties.php">Nos Chambres</a></li>
                      <li><a href="services.php">Nos services</a></li>
                      <li><a href="contact.php" class="active">Contactez-nous</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </header>

  <!-- Page Heading -->
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="index.php">Accueil</a> / Contact</span>
          <h3>Contactez-nous</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Section Contact -->
  <div class="contact-page section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="section-heading">
            <h6>| Contactez-nous</h6>
            <h2>Entrez en contact avec notre équipe</h2>
          </div>
          <p>Pour toute question, réservation ou information, notre équipe est à votre disposition. N'hésitez pas à nous contacter par téléphone, email ou via le formulaire ci-contre.</p>
          <div class="row">
            <div class="col-lg-12">
              <div class="item phone">
                <img src="assets/images/phone-icon.png" alt="" style="max-width: 52px;">
                <h6>+1 234 567 890<br><span>Téléphone</span></h6>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="item email">
                <img src="assets/images/email-icon.png" alt="" style="max-width: 52px;">
                <h6>contact@hotelbooking.com<br><span>Email professionnel</span></h6>
              </div>
            </div>
          </div>
        </div>

        <!-- Formulaire -->
        <div class="col-lg-6">
          <form id="contact-form" action="" method="post">
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <label for="name">Nom complet</label>
                  <input type="text" name="name" id="name" placeholder="Votre nom..." autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="email">Adresse Email</label>
                  <input type="email" name="email" id="email" placeholder="Votre email..." required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="subject">Objet</label>
                  <input type="text" name="subject" id="subject" placeholder="Objet..." autocomplete="on">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="message">Message</label>
                  <textarea name="message" id="message" placeholder="Votre message"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">Envoyer</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>

        <!-- Carte Google Maps -->
        <div class="col-lg-12 mt-4">
          <div id="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth" width="100%" height="500px" frameborder="0" style="border:0; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.15);" allowfullscreen=""></iframe>
          </div>
        </div>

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
          <li><a href="index.php">Home</a></li>
          <li><a href="properties.php">properties</a></li>
          <li><a href="hotel-details.php">properties Details</a></li>
          <li><a href="contact.php" class="active">Contact</a></li>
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

<!-- Font Awesome pour les icônes -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>


  <!-- Scripts -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/counter.js"></script>
  <script src="assets/js/custom.js"></script>

</body>
</html>
