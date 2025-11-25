<?php
// 1. Connexion à la base
$conn = mysqli_connect('localhost', 'root', 'root', 'projet_hotel');
if (!$conn) {
  die("Erreur de connexion : " . mysqli_connect_error());
}

// 2. Requête SQL
$sql = "SELECT * FROM chambres LIMIT 6";
$result = mysqli_query($conn, $sql);

// 3. Génère le HTML ici, boucle sur $result
?>
<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>Villa Agency - Real Estate HTML5 Template</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
<!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->
  </head>

<body>

  <!-- ***** Preloader Start ***** -->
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

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="index.php" class="logo">
                        <h1>Villa</h1>
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                      <li><a href="index.php" class="active">Accueil</a></li>
                      <li><a href="properties.php">Nos Chambres</a></li>
                      <li><a href="services.php">Nos services</a></li>
                      <li><a href="contact.php">Contactez-nous</a></li>
                  </ul>   
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="main-banner">
    <div class="owl-carousel owl-banner">
      <div class="item item-1">
        <div class="header-text">
          <span class="category">Gatineau, <em>Canada</em></span>
          <h2 >Hurry!<br>Get the Best Villa for you</h2>
        </div>
      </div>
      <div class="item item-2">
        <div class="header-text">
          <span class="category">Gatineau, <em>Canada</em></span>
          <h2>Be Quick!<br>Get the best villa in town</h2>
        </div>
      </div>
      <div class="item item-3">
        <div class="header-text">
          <span class="category">Gatineau, <em>Canada</em></span>
          <h2>Act Now!<br>Get the highest level penthouse</h2>
        </div>
      </div>
    </div>
  </div>

  <div class="featured section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image">
            <img src="assets/images/featured.jpg" alt="">
            <a href="property-details.html"><img src="assets/images/featured-icon.png" alt="" style="max-width: 60px; padding: 0px;"></a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="section-heading">
            <h6>| Featured</h6>
            <h2>Best Appartment &amp; Sea view</h2>
          </div>
          <div class="accordion" id="accordionExample">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  Best useful links ?
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                Get <strong>the best villa</strong> website template in HTML CSS and Bootstrap for your business. TemplateMo provides you the <a href="https://www.google.com/search?q=best+free+css+templates" target="_blank">best free CSS templates</a> in the world. Please tell your friends about it.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  How does this work ?
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Dolor <strong>almesit amet</strong>, consectetur adipiscing elit, sed doesn't eiusmod tempor incididunt ut labore consectetur <code>adipiscing</code> elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  Why is Villa Agency the best ?
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Dolor <strong>almesit amet</strong>, consectetur adipiscing elit, sed doesn't eiusmod tempor incididunt ut labore consectetur <code>adipiscing</code> elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="info-table">
            <ul>
              <li>
                <img src="assets/images/info-icon-01.png" alt="" style="max-width: 52px;">
                <h4>250 m2<br><span>Total Flat Space</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-02.png" alt="" style="max-width: 52px;">
                <h4>Contract<br><span>Contract Ready</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-03.png" alt="" style="max-width: 52px;">
                <h4>Payment<br><span>Payment Process</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-04.png" alt="" style="max-width: 52px;">
                <h4>Safety<br><span>24/7 Under Control</span></h4>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="video section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Video View</h6>
            <h2 >Get Closer View & Different Feeling</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="video-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="video-frame">
            <img src="assets/images/shop2.jpg" alt="">
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="fun-facts">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="wrapper">
            <div class="row">
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="34" data-speed="1000"></h2>
                   <p class="count-text ">Buildings<br>Finished Now</p>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="12" data-speed="1000"></h2>
                  <p class="count-text ">Years<br>Experience</p>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="24" data-speed="1000"></h2>
                  <p class="count-text ">Awwards<br>Won 2023</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

 <!-- SECTION : MEILLEURES OFFRES -->
<div class="section best-deal">
  <div class="container">

    <div class="row mb-4">
      <div class="col-lg-4">
        <div class="section-heading">
          <h6>| Meilleures Offres</h6>
          <h2>Trouvez les meilleures offres disponibles</h2>
        </div>
      </div>
    </div>

    <div class="row g-4">

      <!-- OFFRE 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="deal-card">
          <div class="deal-image">
            <img src="assets/images/room2.jpg" alt="">
            <span class="deal-tag">Chambre Standard</span>
          </div>

          <div class="deal-body">
            <h4>Offre Spéciale Week-End</h4>
            <p>
              Profitez d’une chambre confortable à prix réduit pour un court séjour.
              Idéal pour découvrir la ville et se détendre.
            </p>
            <ul class="mb-3">
              <li>✔ Petit-déjeuner inclus</li>
              <li>✔ Wi-Fi gratuit</li>
              <li>✔ Annulation flexible</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- OFFRE 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="deal-card">
          <div class="deal-image">
            <img src="assets/images/room8.jpg" alt="">
            <span class="deal-tag">Suite Familiale</span>
          </div>

          <div class="deal-body">
            <h4>Pack Famille – 20% Off</h4>
            <p>
              Une suite spacieuse pour toute la famille, avec salon privé et 2 lits.
              Profitez d’un séjour confortable et relaxant.
            </p>
            <ul class="mb-3">
              <li>✔ Capacité : 4 personnes</li>
              <li>✔ Espace salon privé</li>
              <li>✔ Parking inclus</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- OFFRE 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="deal-card">
          <div class="deal-image">
            <img src="assets/images/room7.jpg" alt="">
            <span class="deal-tag">Chambre Deluxe</span>
          </div>

          <div class="deal-body">
            <h4>Offre Luxe & Relax</h4>
            <p>
              Vivez l’expérience Deluxe : vue panoramique, literie premium,
              minibar et ambiance raffinée.
            </p>
            <ul class="mb-3">
              <li>✔ Vue panoramique</li>
              <li>✔ Accès spa gratuit</li>
              <li>✔ Minibar offert</li>
            </ul>
          </div>
        </div>
      </div>

    </div>

  </div>
</div>


<div class="properties section">
  <div class="container">
    <div class="row">
      <?php while ($chambre = mysqli_fetch_assoc($result)) :
        $imgRel  = basename($chambre['image']);
        $imgPath = 'assets/images/' . $imgRel;

        // Couleurs disponibilité
        $isDisponible = $chambre['disponibilite'] ? "Disponible" : "Non disponible";
        $color        = $chambre['disponibilite'] ? "green" : "red";
      ?>

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="item property-card">

          <!-- Image -->
          <a href="property-details.php?id_chambres=<?= htmlspecialchars($chambre['id_chambres']) ?>">
            <img src="<?= htmlspecialchars($imgPath) ?>" class="property-img" alt="Chambre <?= htmlspecialchars($chambre['numero']) ?>">
          </a>

          <!-- Type -->
          <span class="category"><?= htmlspecialchars($chambre['type']) ?></span>

          <!-- Prix -->
          <h6 class="price">$<?= htmlspecialchars($chambre['prix']) ?></h6>

          <!-- Titre -->
          <h4>
            <a href="property-details.php?id_chambres=<?= htmlspecialchars($chambre['id_chambres']) ?>">
              Chambre Nº <?= htmlspecialchars($chambre['numero']) ?>
            </a>
          </h4>

          <ul class="property-infos">
            <li>Description: <span><?= htmlspecialchars($chambre['description']) ?></span></li>
            <li>Type: <span><?= htmlspecialchars($chambre['type']) ?></span></li>
            <li>Prix / nuit: <span>$<?= htmlspecialchars($chambre['prix']) ?></span></li>
            <li>Date disponible: <span><?= htmlspecialchars($chambre['date_dispo']) ?></span></li>

            <!-- DISPONIBILITÉ COLORÉE -->
            <li>Disponibilité: 
              <span style="color:<?= $color ?>; font-weight:600;">
                <?= $isDisponible ?>
              </span>
            </li>

            <li>Services: <span><?= htmlspecialchars($chambre['services']) ?></span></li>
          </ul>

          <div class="main-button mt-3">
            <a href="property-details.php?id_chambres=<?= htmlspecialchars($chambre['id_chambres']) ?>">
              Voir détails
            </a>
          </div>

        </div>
      </div>

      <?php endwhile; ?>

    </div>

  </div>
</div>


 <div class="contact section" style="color:#000;">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 offset-lg-4">
        <div class="section-heading text-center" style="color:#000;">
          <h6>| Contact Us</h6>
          <h2 style="color:#000;">Get In Touch With Our Agents</h2>
        </div>
      </div>
    </div>
  </div>
</div>


  <div class="contact-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-7">
          <div id="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="item phone">
                <img src="assets/images/phone-icon.png" alt="" style="max-width: 52px;">
                <h6>010-020-0340<br><span>Phone Number</span></h6>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="item email">
                <img src="assets/images/email-icon.png" alt="" style="max-width: 52px;">
                <h6>info@villa.co<br><span>Business Email</span></h6>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <form id="contact-form" action="" method="post">
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <label for="name">Full Name</label>
                  <input type="name" name="name" id="name" placeholder="Your Name..." autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="email">Email Address</label>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your E-mail..." required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="subject">Subject</label>
                  <input type="subject" name="subject" id="subject" placeholder="Subject..." autocomplete="on" >
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="message">Message</label>
                  <textarea name="message" id="message" placeholder="Your Message"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">Send Message</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

   <!-- Footer -->
<footer class="footer">
  <style>
    .deal-card {
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 8px 28px rgba(0,0,0,.08);
  transition: all .25s ease;
}

.deal-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 14px 40px rgba(0,0,0,.14);
}

/* Image */
.deal-image {
  position: relative;
  width: 100%;
  height: 230px;
  overflow: hidden;
}

.deal-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .3s ease;
}

.deal-card:hover .deal-image img {
  transform: scale(1.06);
}

/* Tag */
.deal-tag {
  position: absolute;
  bottom: 12px;
  right: 12px;
  background: #f15a24;
  color: #fff;
  padding: 6px 12px;
  border-radius: 8px;
  font-size: .85rem;
  font-weight: 600;
}

/* Content */
.deal-body {
  padding: 20px;
}

.deal-body h4 {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 10px;
}

.deal-body p {
  font-size: 15px;
  opacity: .85;
}

/* Button */
.deal-btn {
  display: inline-block;
  padding: 10px 16px;
  background: #f15a24;
  color: #fff;
  font-weight: 600;
  border-radius: 8px;
  text-decoration: none;
  transition: background .25s;
}

.deal-btn:hover {
  background: #d94f20;
}

    .property-card {
  background: #fff;
  border-radius: 14px;
  padding: 15px;
  box-shadow: 0 8px 24px rgba(0,0,0,.08);
  transition: .3s ease;
}

.property-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 14px 38px rgba(0,0,0,.15);
}

.property-img {
  width: 100%;
  height: 230px;
  object-fit: cover;
  border-radius: 12px;
}

.category {
  display: inline-block;
  background: #f15a24;
  color: #fff;
  padding: 5px 12px;
  border-radius: 8px;
  margin-top: 10px;
  font-size: 14px;
  font-weight: 600;
}

.price {
  font-size: 20px;
  font-weight: 700;
  color: #f15a24;
  margin-top: 8px;
}

.property-infos {
  list-style: none;
  padding: 0;
  margin-top: 10px;
}

.property-infos li {
  font-size: 14px;
  margin-bottom: 6px;
}

.property-infos span {
  font-weight: 500;
  color: #555;
}

.main-button a {
  background: #f15a24;
  color: #fff !important;
  padding: 10px 20px;
  border-radius: 10px;
  text-decoration: none;
  display: inline-block;
  transition: .3s ease;
}

.main-button a:hover {
  background: #d94f20;
}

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