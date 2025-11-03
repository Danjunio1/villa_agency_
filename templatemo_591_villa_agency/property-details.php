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
            <a href="index.html" class="logo">
              <h1>RÉSERVATIONHÔTEL</h1>
            </a>

            <!-- Menu -->
            <ul class="nav">
              <li><a href="index.html">Accueil</a></li>
              <li><a href="properties.html">Nos chambres</a></li>
              <li><a href="property-details.html" class="active">Chambre</a></li>
              <li><a href="contact.html">Contact</a></li>
              <li><a href="#"><i class="fa fa-calendar"></i> Programmer une visite</a></li>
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
          <span class="breadcrumb"><a href="index.html">Accueil</a> / Détails de la chambre</span>
          <h3>Détails de la chambre</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- ***** Section Détails Chambre ***** -->
  <div class="single-property section">
    <div class="container">
      <div class="row">
        <!-- Colonne gauche : image + description -->
        <div class="col-lg-8">
          <div class="main-image">
            <img src="assets/images/single-property.jpg" alt="Photo de la chambre">
          </div>

          <div class="main-content">
            <span class="category">Appartement</span>
            <h4>123 Rue Principale, Gatineau, Canada</h4>
            <p>
              Découvrez notre espace moderne et confortable, idéal pour un séjour reposant.
              Chaque chambre est pensée pour offrir détente, intimité et confort, avec un style chaleureux et un service professionnel.
              <br><br>
              Profitez d’un lit haut de gamme, d’une salle de bain privée entièrement équipée, du Wi-Fi gratuit et d’un service à la clientèle disponible 24h/24.
            </p>
          </div>

          <!-- Accordéon d'infos -->
          <div class="accordion" id="accordionExample">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  Liens utiles
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Retrouvez ici les liens pratiques : services à proximité, restaurants partenaires, spa, stationnement, conditions d’annulation, etc.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  Comment ça fonctionne ?
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Choisissez votre type de chambre, vos dates d'arrivée et de départ, puis confirmez la réservation. Le paiement est sécurisé et la confirmation est instantanée.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  Pourquoi réserver chez nous ?
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Service client 24h/24, propreté garantie, emplacement idéal, prix compétitifs et ambiance chaleureuse pour un séjour sans stress.
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Colonne droite : infos rapides -->
        <div class="col-lg-4">
          <div class="info-table">
            <ul>
              <li>
                <img src="assets/images/info-icon-01.png" alt="Icône superficie" style="max-width: 52px;">
                <h4>450 m²<br><span>Superficie totale</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-02.png" alt="Icône contrat" style="max-width: 52px;">
                <h4>Contrat<br><span>Prêt à être signé</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-03.png" alt="Icône paiement" style="max-width: 52px;">
                <h4>Paiement<br><span>Procédure sécurisée</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-04.png" alt="Icône sécurité" style="max-width: 52px;">
                <h4>Sécurité<br><span>Surveillance 24h/24</span></h4>
              </li>
            </ul>
          </div>
        </div>

      </div> <!-- .row -->
    </div> <!-- .container -->
  </div>
  <!-- ***** Fin Section Détails Chambre ***** -->

  <!-- ***** Section Meilleures Offres (onglets) ***** -->
  <div class="section best-deal">
    <div class="container">
      <div class="row">

        <div class="col-lg-4">
          <div class="section-heading">
            <h6>| Meilleures offres</h6>
            <h2>Trouvez votre meilleure offre dès maintenant !</h2>
          </div>
        </div>

        <div class="col-lg-12">
          <div class="tabs-content">
            <div class="row">

              <!-- Onglets -->
              <div class="nav-wrapper">
                <ul class="nav nav-tabs" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="standard-tab" data-bs-toggle="tab" data-bs-target="#standard" type="button" role="tab" aria-controls="standard" aria-selected="true">
                      Chambre Standard
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="deluxe-tab" data-bs-toggle="tab" data-bs-target="#deluxe" type="button" role="tab" aria-controls="deluxe" aria-selected="false">
                      Chambre Deluxe
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="familiale-tab" data-bs-toggle="tab" data-bs-target="#familiale" type="button" role="tab" aria-controls="familiale" aria-selected="false">
                      Chambre Familiale
                    </button>
                  </li>
                </ul>
              </div>

              <!-- Contenu des onglets -->
              <div class="tab-content" id="myTabContent">

                <!-- Onglet : Chambre Standard -->
                <div class="tab-pane fade show active" id="standard" role="tabpanel" aria-labelledby="standard-tab">
                  <div class="row">

                    <div class="col-lg-3">
                      <div class="info-table">
                        <ul>
                          <li>Superficie <span>25 m²</span></li>
                          <li>Étage <span>3</span></li>
                          <li>Capacité <span>2 personnes</span></li>
                          <li>Stationnement <span>Oui</span></li>
                          <li>Mode de paiement <span>Carte / Virement</span></li>
                        </ul>
                      </div>
                    </div>

                    <div class="col-lg-6">
                      <img src="assets/images/deal-01.jpg" alt="Photo de la chambre standard">
                    </div>

                    <div class="col-lg-3">
                      <h4>Informations sur la Chambre Standard</h4>
                      <p>
                        Chambre moderne et abordable, idéale pour un court séjour.
                        Lit confortable, salle de bain privée, Wi-Fi inclus et ambiance calme.
                      </p>
                      <div class="icon-button">
                        <a href="#"><i class="fa fa-calendar"></i> Réserver une visite</a>
                      </div>
                    </div>

                  </div>
                </div>

                <!-- Onglet : Chambre Deluxe -->
                <div class="tab-pane fade" id="deluxe" role="tabpanel" aria-labelledby="deluxe-tab">
                  <div class="row">

                    <div class="col-lg-3">
                      <div class="info-table">
                        <ul>
                          <li>Superficie <span>35 m²</span></li>
                          <li>Étage <span>2</span></li>
                          <li>Capacité <span>2 adultes</span></li>
                          <li>Stationnement <span>Oui</span></li>
                          <li>Mode de paiement <span>Carte / Virement</span></li>
                        </ul>
                      </div>
                    </div>

                    <div class="col-lg-6">
                      <img src="assets/images/deal-02.jpg" alt="Photo de la chambre Deluxe">
                    </div>

                    <div class="col-lg-3">
                      <h4>Détails sur la Chambre Deluxe</h4>
                      <p>
                        Spacieuse et élégante, équipée d’un grand lit,
                        d’un coin salon et d’une vue sur la ville.
                        Parfaite pour un séjour haut de gamme.
                      </p>
                      <div class="icon-button">
                        <a href="#"><i class="fa fa-calendar"></i> Réserver une visite</a>
                      </div>
                    </div>

                  </div>
                </div>

                <!-- Onglet : Chambre Familiale -->
                <div class="tab-pane fade" id="familiale" role="tabpanel" aria-labelledby="familiale-tab">
                  <div class="row">

                    <div class="col-lg-3">
                      <div class="info-table">
                        <ul>
                          <li>Superficie <span>45 m²</span></li>
                          <li>Étage <span>1</span></li>
                          <li>Capacité <span>4 personnes</span></li>
                          <li>Stationnement <span>Oui</span></li>
                          <li>Mode de paiement <span>Carte / Virement</span></li>
                        </ul>
                      </div>
                    </div>

                    <div class="col-lg-6">
                      <img src="assets/images/deal-03.jpg" alt="Photo de la chambre familiale">
                    </div>

                    <div class="col-lg-3">
                      <h4>Informations sur la Chambre Familiale</h4>
                      <p>
                        Parfaite pour les familles.
                        Deux lits, espace salon lumineux et atmosphère conviviale
                        pour se sentir comme à la maison.
                      </p>
                      <div class="icon-button">
                        <a href="#"><i class="fa fa-calendar"></i> Réserver une visite</a>
                      </div>
                    </div>

                  </div>
                </div>

              </div> <!-- .tab-content -->

            </div> <!-- .row -->
          </div> <!-- .tabs-content -->
        </div>

      </div>
    </div>
  </div>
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
