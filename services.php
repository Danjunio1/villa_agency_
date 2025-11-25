<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nos Services – Hôtel Premium</title>

  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/service.css">
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
</head>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #fafafa;
    }
    .hero {
      background: url('assets/images/enter1.jpg') center/cover no-repeat;
      padding: 120px 20px;
      text-align: center;
      color: white;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,.45);
    }
    /* Texte du HERO en blanc */
.hero-content h1,
.hero-content p {
  color: #ffffff !important;
}

    .hero-content {
      position: relative;
      z-index: 5;
    }
    .hero h1 {
      font-size: 48px;
      font-weight: 800;
    }
    .hero p {
      font-size: 20px;
      opacity: .9;
      margin-top: 12px;
    }

    /* Section */
    .section {
      padding: 80px 20px;
    }
    .section-title {
      text-align: center;
      margin-bottom: 50px;
    }
    .section-title h2 {
      font-weight: 700;
      color: #f15a24;
      font-size: 36px;
    }
    .service-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,.08);
      overflow: hidden;
      transition: .3s;
    }
    .service-card img {
      width: 100%;
      height: 230px;
      object-fit: cover;
    }
    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,.15);
    }
    .service-card .content {
      padding: 25px;
    }
    .service-card h4 {
      font-weight: 700;
      margin-bottom: 12px;
      color: #f15a24;
      font-size: 22px;
    }
    .service-card p {
      opacity: .8;
      font-size: 15px;
      line-height: 1.6;
    }

    footer {
      background: #111;
      color: #eee;
      padding: 40px 20px;
      text-align: center;
      margin-top: 60px;
    }
  </style>
</head>

<body>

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
         <li><a href="index.php" >Accueil</a></li>
                      <li><a href="properties.php">Nos Chambres</a></li>
                      <li><a href="services.php"class="active">Nos services</a></li>
                      <li><a href="contact.php">Contactez-nous</a></li>
          </ul>
          <a class='menu-trigger'><span>Menu</span></a>
        </nav>
      </div>
    </div>
  </div>
</header>
<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <h1 color="white">NOS SERVICES</h1>
  </div>
</section>

<!-- SECTION 1 : Hébergement -->
<section class="section">
  <div class="section-title">
    <h2>Chambres</h2>
  </div>

  <div class="container">
    <div class="row g-4">

      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <img src="assets/images/room2.jpg" alt="">
          <div class="content">
            <h4>Chambres Standards</h4>
            <p>Idéales pour un séjour simple et confortable, équipées de tout le nécessaire moderne.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <img src="assets/images/room8.jpg" alt="">
          <div class="content">
            <h4>Suites Familiales</h4>
            <p>Parfaites pour les groupes et familles, avec salon privé, 2 lits et vue panoramique.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <img src="assets/images/room7.jpg" alt="">
          <div class="content">
            <h4>Chambres Deluxe</h4>
            <p>Confort absolu, literie premium, espace de travail, minibar et services supplémentaires.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- SECTION 2 : Restauration -->

<!-- SECTION : Activités Extérieures -->
<section class="section">
  <div class="section-title">
    <h2>Espace Extérieur & Activités</h2>
  </div>

  <div class="container">
    <div class="row g-4">

      <!-- ACTIVITÉ 1 : Escalade -->
      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <img src="assets/images/escalade.jpg" alt="">
          <div class="content">
            <h4>Mur d'Escalade Extérieur</h4>
            <p>
              Pour les amateurs de sensations fortes, bénéficiez d’un espace d’escalade moderne et sécurisé.
              Adapté aussi bien aux débutants qu’aux grimpeurs confirmés. 
              Nos moniteurs certifiés vous accompagnent pour une expérience unique en plein air.
            </p>
          </div>
        </div>
      </div>

      <!-- ACTIVITÉ 2 : Aire de Jeux Enfants -->
      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <img src="assets/images/jeu.jpg" alt="">
          <div class="content">
            <h4>Aire de Jeux pour Enfants</h4>
            <p>
              Un espace sécurisé conçu spécialement pour les plus jeunes : toboggans, balançoires, mini-parcours et
              modules d’aventure. Les enfants peuvent s’amuser, dépenser leur énergie et vivre des moments de joie en plein air.
            </p>
          </div>
        </div>
      </div>

      <!-- ACTIVITÉ 3 : Vélos & Exploration -->
      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <img src="assets/images/velo.webp" alt="">
          <div class="content">
            <h4>Location de Vélos & Exploration</h4>
            <p>
              Explorez les quartiers environnants et les plus beaux panoramas de la ville grâce à notre service de location de vélos.
              Idéal pour les sorties en famille, les randonnées urbaines ou simplement profiter d’une balade au grand air.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ===== SECTION SERVICES COMPLETEMENT RECONSTRUITE ===== -->
<section id="services-full">

  <!-- 1 — Hébergement -->
<section class="section">
  <div class="section-title">
    <h2>Espace Kids & Activités Enfants</h2>
  </div>

  <div class="container">

    <!-- Bloc 1 -->
    <div class="service-block">
      <img src="assets/images/kids4.webp" alt="Salle de jeux enfants">
      <div class="text">
        <h3>Salle de Jeux Intérieure</h3>
        <p>
          Notre salle de jeux intérieure est un espace coloré, sécurisé et entièrement équipé pour les enfants de 3 à 12 ans.  
          On y retrouve : toboggans, piscine à balles, parcours souples, coins lecture, blocs de construction et tableaux créatifs.
          <br><br>
          Toutes les installations sont conçues en matériaux antichocs et inspectées quotidiennement.  
          Une équipe d’animateurs professionnels est présente pour proposer des activités encadrées : ateliers de dessin, mini-jeux de groupe et
          séances de contes interactifs.
        </p>
      </div>
    </div>

    <!-- Bloc 2 -->
    <div class="service-block">
      <img src="assets/images/kids1.jpg" alt="Aire de jeux extérieure">
      <div class="text">
        <h3>Aire de Jeux Extérieure</h3>
        <p>
          Pour profiter du grand air, nous avons une grande aire extérieure avec balançoires, cabanes en bois, murs d’escalade pour petits, toboggans et zones d’exploration.
          Cet espace est entouré de clôtures sécurisées et d’un sol amortissant pour prévenir les blessures.
          <br><br>
          Des activités de plein air sont organisées chaque jour : mini parcours sportif, jeux d’eau en été, chasse au trésor,
          ateliers nature et mini tournois amusants adaptés à tous les âges.
        </p>
      </div>
    </div>

    <!-- Bloc 3 -->
    <div class="service-block">
      <img src="assets/images/kids2.jpg" alt="Cinéma enfants">
      <div class="text">
        <h3>Mini Cinéma & Coin Multimédia</h3>
        <p>
          Le mini cinéma propose chaque soir une projection dédiée aux enfants : dessins animés, films éducatifs, aventures familiales.
          Les sièges sont adaptés aux tout-petits et l’ambiance est douce, rassurante et encadrée.
          <br><br>
          À côté, un coin multimédia surveillé met à disposition tablettes éducatives, jeux interactifs et activités d’apprentissage
          (puzzles numériques, jeux logiques, coloriages interactifs).
        </p>
      </div>
    </div>

    <!-- Bloc 4 -->
    <div class="service-block">
      <img src="assets/images/kids3.jpg" alt="Kids Club">
      <div class="text">
        <h3>Kids Club — Encadrement Professionnel</h3>
        <p>
          Le Kids Club est un espace réservé où les enfants peuvent jouer et apprendre sous la supervision d’animateurs qualifiés.
          Les activités proposées incluent :
        </p>
        <ul>
          <li>Ateliers créatifs (peinture, pâte à modeler, bricolage)</li>
          <li>Mini-cours de danse et sessions de musique</li>
          <li>Jeux éducatifs adaptés à l’âge</li>
          <li>Lecture animée et théâtre de marionnettes</li>
        </ul>
        <p>
          C’est l’endroit parfait pour laisser les enfants s’amuser pendant que les parents profitent d’un moment de détente.
        </p>
      </div>
    </div>

  </div>
</section>


<!-- SECTION 4 : Services Supplémentaires -->
<section class="section" style="background:#fff;">
  <div class="section-title">
    <h2>Services Supplémentaires</h2>
  </div>

  <div class="container">
    <div class="row g-4">

      <!-- Navette Aéroport -->
      <div class="col-lg-3 col-md-6">
        <div class="service-card">
          <img src="assets/images/airport.png" alt="">
          <div class="content">
            <h4>Navette Aéroport</h4>
            <p>Nous venons vous récupérer directement à l’aéroport, 24h/24. Service rapide, fiable et confortable.</p>
          </div>
        </div>
      </div>

      <!-- Piscine -->
      <div class="col-lg-3 col-md-6">
        <div class="service-card">
          <img src="assets/images/pool2.jpg" alt="">
          <div class="content">
            <h4>Piscine Premium</h4>
            <p>Piscine chauffée, zone relax, transats et serviettes inclus. Idéale pour se détendre après une longue journée.</p>
          </div>
        </div>
      </div>


      <!-- Boutique / Shop -->
      <div class="col-lg-3 col-md-6">
        <div class="service-card">
          <img src="assets/images/shop2.jpg" alt="">
          <div class="content">
            <h4>Boutique & Souvenirs</h4>
            <p>Articles essentiels, snacks, boissons, souvenirs et cadeaux disponibles directement à l’hôtel.</p>
          </div>
        </div>
      </div>

      <!-- Massage -->
      <div class="col-lg-3 col-md-6">
        <div class="service-card">
          <img src="assets/images/massage.jpg" alt="">
          <div class="content">
            <h4>Massages & Bien-être</h4>
            <p>Massages relaxants, soins aromathérapie et traitements bien-être réalisés par des spécialistes certifiés.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- 4 — Services Pratiques (remplace premium) -->
<section class="section" style="background:#fff;">
  <div class="section-title">
    <h2>Food & Coffee</h2>
  </div>

  <div class="container">

    <!-- Bloc 1 -->
    <div class="service-block">
      <img src="assets/images/food1.jpg" alt="Restaurant gastronomique">
      <div class="text">
        <h3>Restaurant Gourmand</h3>
        <p>
          Notre restaurant principal propose une cuisine raffinée mêlant inspirations locales et internationales.
          Chaque plat est préparé avec des ingrédients frais, sélectionnés auprès de producteurs régionaux.
          Que ce soit pour un dîner romantique, un repas d’affaires ou un moment en famille,
          notre équipe vous offre une expérience culinaire unique et mémorable.
        </p>
      </div>
    </div>

    <!-- Bloc 2 -->
    <div class="service-block">
      <img src="assets/images/food3.jpg" alt="Petit-déjeuner buffet">
      <div class="text">
        <h3>Petit-Déjeuner Buffet</h3>
        <p>
          Commencez votre journée avec un buffet généreux composé de viennoiseries croustillantes,
          de pains artisanaux, de fruits frais, de boissons chaudes, et d’options chaudes préparées minute.
          Que vous soyez sucré ou salé, notre buffet saura combler vos envies matinales.
        </p>
      </div>
    </div>

    <!-- Bloc 3 -->
    <div class="service-block">
      <img src="assets/images/food5.jpg" alt="Café Lounge">
      <div class="text">
        <h3>Café Lounge</h3>
        <p>
          Besoin d’un moment de détente ? notre café lounge vous accueille dans une ambiance cosy,
          parfaite pour savourer un cappuccino, un latte maison ou une pâtisserie fraîche.
          Idéal pour lire, travailler tranquillement ou simplement se relaxer.
        </p>
      </div>
    </div>

    <!-- Bloc 4 -->
    <div class="service-block">
      <img src="assets/images/food2.jpg" alt="Service en chambre">
      <div class="text">
        <h3>Service en Chambre 24/7</h3>
        <p>
          Profitez de plats soigneusement sélectionnés sans quitter le confort de votre chambre.
          Disponible jour et nuit, ce service vous permet de savourer un repas chaud,
          un dessert ou une boisson à toute heure, pour un séjour encore plus agréable.
        </p>
      </div>
    </div>

  </div>
</section>
<!-- SECTION FINALE : PRÉPAREZ VOTRE SÉJOUR -->
<section class="section final-section">
  <div class="container">

    <div class="final-content">
      <h2>Prêt à vivre une expérience inoubliable ?</h2>
      <p>
        Notre établissement vous accueille 24h/24 pour un séjour placé sous le signe du confort,
        du bien-être et de la tranquillité. Que vous voyagiez seul, en couple, en famille ou pour affaires,
        nous mettons tout en œuvre pour rendre chaque instant mémorable.
      </p>
    </div>
  </div>
</section>


</section>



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
   <li><a href="index.php" >Accueil</a></li>
                      <li><a href="properties.php">Nos Chambres</a></li>
                      <li><a href="services.php" class="active">Nos services</a></li>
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

</body>
</html>
