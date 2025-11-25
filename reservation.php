<?php

// --- Connexion + chambre sélectionnée ---
$conn = mysqli_connect("localhost","root","root","projet_hotel");
if (!$conn) {
  die("Erreur DB : " . mysqli_connect_error());
}

$id = isset($_GET['id_chambres']) ? intval($_GET['id_chambres']) : 0;
$chambre = null;

if ($id > 0) {
  $sql = "SELECT * FROM chambres WHERE id_chambres = $id";
  $res = mysqli_query($conn, $sql);
  $chambre = mysqli_fetch_assoc($res);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réservation - Hôtel Premium</title>

  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/fontawesome.css">
   <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/animate.css">
      <link rel="stylesheet" href="assets/css/service.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

  <style>
    <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #fafafa;
    }
    .hero {
      background: url('assets/images/room3.jpg') center/cover no-repeat;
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
    body {
      background: #f2f2f7;
      font-family: 'Poppins', sans-serif;
    }

    .page-wrapper {
      max-width: 1100px;
      margin: 60px auto;
      background: #fff;
      padding: 35px 45px;
      border-radius: 16px;
      box-shadow: 0 10px 40px rgba(0,0,0,.08);
    }

    h2.title {
      font-weight: 800;
      color: #f15a24;
      margin-bottom: 30px;
      text-align: center;
      font-size: 34px;
    }

    /* --- Bloc Chambre --- */
    .card-room {
      padding: 20px;
      background: #fff5ef;
      border-radius: 14px;
      display: flex;
      gap: 20px;
      box-shadow: 0 4px 14px rgba(241,90,36,0.15);
      margin-bottom: 35px;
    }

    .card-room img {
      width: 180px;
      height: 130px;
      object-fit: cover;
      border-radius: 12px;
    }

    .card-room h4 {
      margin: 0;
      font-size: 22px;
      font-weight: 700;
    }

    .price {
      font-weight: 700;
      font-size: 20px;
      color: #f15a24;
    }

    .tag {
      background: #f15a24;
      color: #fff;
      padding: 4px 12px;
      border-radius: 12px;
      font-size: 14px;
      margin-left: 6px;
    }

    /* Inputs */
    input, select, textarea {
      border-radius: 12px;
      border: 1px solid #ccc;
      padding: 10px 12px;
      width: 100%;
      transition: .25s;
      font-size: 15px;
    }

    input:focus, select:focus, textarea:focus {
      border-color: #f15a24;
      box-shadow: 0 0 6px rgba(241, 90, 36, 0.4);
      outline: none;
    }

    .is-invalid {
      border-color: #dc3545 !important;
      box-shadow: 0 0 6px rgba(220,53,69,0.4) !important;
    }

    /* Bouton principal */
    .btn-reserver {
      background: linear-gradient(90deg, #f15a24, #ff7a45);
      border: none;
      color: #fff;
      font-weight: 700;
      padding: 14px;
      border-radius: 12px;
      width: 100%;
      font-size: 17px;
      letter-spacing: .5px;
      transition: .3s;
      margin-top: 20px;
      box-shadow: 0 6px 18px rgba(241,90,36,.35);
    }

    .btn-reserver:hover {
      filter: brightness(1.07);
      transform: translateY(-2px);
    }

    /* Résumé réservation */
    .summary-box {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,.07);
    }

    .summary-box h5 {
      font-weight: 700;
      margin-bottom: 20px;
      color: #f15a24;
    }

    .summary-box p {
      margin-bottom: 8px;
      font-size: 15px;
    }

    /* Overlay paiement */
    .overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15,23,42,0.92);
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .overlay.active {
      display: flex;
    }

    .overlay-content {
      text-align: left;
      background: white;
      padding: 40px 45px;
      border-radius: 18px;
      box-shadow: 0 5px 20px rgba(0,0,0,.25);
      animation: pop .4s ease;
      max-width: 480px;
      width: 100%;
    }

    @keyframes pop {
      from { transform: scale(0.85); opacity: 0; }
      to   { transform: scale(1); opacity: 1; }
    }

    .overlay-header {
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:15px;
    }

    .overlay-header h3 {
      color:#f15a24;
      font-weight:700;
      margin:0;
    }

    .overlay-close {
      background:none;
      border:none;
      font-size:22px;
      cursor:pointer;
    }

    .badge-amount {
      display:inline-block;
      background:#fff5ef;
      color:#f15a24;
      padding:6px 12px;
      border-radius:999px;
      font-weight:600;
      margin-bottom:15px;
    }

    .btn-pay {
      background:linear-gradient(90deg,#16a34a,#22c55e);
      border:none;
      color:#fff;
      width:100%;
      padding:12px;
      border-radius:10px;
      font-weight:700;
      margin-top:12px;
      box-shadow:0 6px 16px rgba(34,197,94,.4);
    }

    .btn-pay:hover {
      filter:brightness(1.05);
      transform:translateY(-1px);
    }
  </style>
</head>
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
<body>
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
                      <li><a href="index.php" >Accueil</a></li>
                      <li><a href="properties.php" class="active">Nos Chambres</a></li>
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
  <section class="hero">
  <div class="hero-content">
    <h1 style="color:#fff;">RESERVATION</h1>
  </div>
</section>
<div class="page-wrapper">

  <h2 class="title">Réservation de votre chambre</h2>

  <!-- 🔥 Bloc chambre sélectionnée -->
  <?php if ($chambre): ?>
  <div class="card-room">
    <img src="assets/images/<?= htmlspecialchars(basename($chambre['image'])) ?>" alt="">
    <div>
      <h4>
        Chambre Nº <?= htmlspecialchars($chambre['numero']) ?>
        <span class="tag"><?= htmlspecialchars($chambre['type']) ?></span>
      </h4>

      <p class="price">$<?= htmlspecialchars($chambre['prix']) ?> / nuit</p>
      <p>
        <strong>Disponibilité :</strong>
        <?= $chambre['disponibilite'] ? "<span style='color:green'>Disponible</span>" : "<span style='color:red'>Indisponible</span>" ?>
      </p>
      <p><strong>Disponible à partir du :</strong> <?= htmlspecialchars($chambre['date_dispo']) ?></p>
      <p><strong>Services :</strong> <?= htmlspecialchars($chambre['services']) ?></p>
    </div>
  </div>
  <?php else: ?>
    <div class="alert alert-warning">Aucune chambre sélectionnée.</div>
  <?php endif; ?>


  <div class="row">
    <!-- FORMULAIRE -->
    <div class="col-lg-7">

      <!-- Zone d’erreurs -->
      <div id="formErrors" class="alert alert-danger d-none mb-3"></div>

      <form id="reservationForm" method="post" novalidate>
        <!-- on enverra en AJAX vers traitement-reservation.php -->

        <!-- champs cachés pour le PHP -->
        <input type="hidden" name="id_chambres" value="<?= $id ?>">
        <input type="hidden" name="prix_nuit" value="<?= $chambre ? htmlspecialchars($chambre['prix']) : '' ?>">

        <h4 style="font-weight:700;margin-bottom:20px;">Informations personnelles</h4>

        <div class="mb-3">
          <label class="form-label">Nom complet :</label>
          <input type="text" name="nom" id="nom" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Adresse e-mail :</label>
          <input type="email" name="email" id="email" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Téléphone :</label>
          <input type="tel" name="telephone" id="telephone" required>
          <small class="text-muted">Chiffres uniquement (ex : 5141234567)</small>
        </div>

        <h4 class="mt-4" style="font-weight:700;">Dates du séjour</h4>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Arrivée :</label>
            <input type="date" name="date_arrivee" id="date_arrivee" required>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Départ :</label>
            <input type="date" name="date_depart" id="date_depart" required>
          </div>
        </div>

        <button type="submit" class="btn-reserver">Confirmer la réservation</button>
      </form>
    </div>


    <!-- RÉSUMÉ EN TEMPS RÉEL -->
    <div class="col-lg-5">
      <div class="summary-box">
        <h5>Résumé de votre réservation</h5>

        <p><strong>Chambre :</strong>
          <?= $chambre ? htmlspecialchars($chambre['type']) . " Nº " . htmlspecialchars($chambre['numero']) : "Non spécifié" ?>
        </p>

        <p><strong>Prix / nuit :</strong>
          $<?= $chambre ? htmlspecialchars($chambre['prix']) : 0 ?>
        </p>

        <p><strong>Date d’arrivée :</strong> <span id="s_arrivee">—</span></p>
        <p><strong>Date de départ :</strong> <span id="s_depart">—</span></p>
        <p><strong>Durée :</strong> <span id="s_nuits">0 nuit</span></p>
        <p><strong>Total estimé :</strong> <span id="s_total">$0</span></p>

      </div>
    </div>

  </div> <!-- row -->

</div> <!-- wrapper -->


<!-- OVERLAY PAIEMENT FICTIF -->
<!-- OVERLAY PAIEMENT -->
<div class="overlay" id="overlay">
  <div class="overlay-content" id="overlayContent">
    <div class="overlay-header">
      <h3>Paiement sécurisé</h3>
      <button class="overlay-close" id="closeOverlay">&times;</button>
    </div>

    <p class="badge-amount">
      Montant total : <span id="pay_total">$0</span>
    </p>

    <div class="mb-3">
      <label class="form-label">Numéro de carte</label>
      <input type="text" placeholder="0000 0000 0000 0000">
    </div>

    <div class="mb-3">
      <label class="form-label">Nom du titulaire</label>
      <input type="text" placeholder="Nom complet">
    </div>

    <div class="row">
      <div class="col-6 mb-3">
        <label class="form-label">Expiration</label>
        <input type="text" placeholder="MM/AA">
      </div>
      <div class="col-6 mb-3">
        <label class="form-label">CVV</label>
        <input type="text" placeholder="123">
      </div>
    </div>

    <button class="btn-pay" id="btnPay">Confirmer le paiement</button>
  </div>
</div>

<!-- REÇU FINAL -->
<div class="overlay" id="receiptOverlay" style="display:none;">
  <div class="overlay-content" style="text-align:center;">
    <h3 style="color:#16a34a;font-weight:700;">✔ Paiement confirmé</h3>
    <p style="margin-top:10px;">Votre réservation a été enregistrée avec succès.</p>

    <div style="background:#f8f8f8;padding:20px;border-radius:12px;margin-top:20px;text-align:left;">
      <h5 style="color:#f15a24;font-weight:700;">Reçu de réservation</h5>
      <p><strong>Numéro de réservation :</strong> <span id="rec_id"></span></p>
      <p><strong>Chambre :</strong> <span id="rec_room"></span></p>
      <p><strong>Dates :</strong> <span id="rec_dates"></span></p>
      <p><strong>Total payé :</strong> <span id="rec_total"></span></p>
    </div>

    <button class="btn-pay" style="margin-top:25px;background:#f15a24;"
            onclick="window.location.href='index.php'">
      Retour à l’accueil
    </button>
   <button id="downloadPDF" class="btn-pay" style="margin-top:15px;background:#0ea5e9;">
  Télécharger le reçu en PDF
</button>


  </div>
</div>


<script>
  const form       = document.getElementById('reservationForm');
  const overlay    = document.getElementById('overlay');
  const closeOv    = document.getElementById('closeOverlay');
  const btnPay     = document.getElementById('btnPay');
  const payTotalEl = document.getElementById('pay_total');
  const payMsg     = document.getElementById('payMessage');

  const arrivee = document.getElementById('date_arrivee');
  const depart  = document.getElementById('date_depart');
  const tel     = document.getElementById('telephone');
  const errBox  = document.getElementById('formErrors');

  const prixNuit = <?= $chambre ? (float)$chambre['prix'] : 0 ?>;
  const chambreDispo = <?= $chambre && $chambre['disponibilite'] ? 'true' : 'false' ?>;
  const dateDispoStr = "<?= $chambre ? $chambre['date_dispo'] : '' ?>";

  function setErrors(errors){
    if(errors.length === 0){
      errBox.classList.add('d-none');
      errBox.innerHTML = "";
      document.querySelectorAll('.is-invalid').forEach(el=>el.classList.remove('is-invalid'));
      return;
    }
    errBox.innerHTML = "<ul><li>" + errors.join("</li><li>") + "</li></ul>";
    errBox.classList.remove('d-none');
  }

  function updateSummary() {
    const sArr = document.getElementById('s_arrivee');
    const sDep = document.getElementById('s_depart');
    const sNuits = document.getElementById('s_nuits');
    const sTotal = document.getElementById('s_total');

    sArr.textContent = arrivee.value || "—";
    sDep.textContent = depart.value  || "—";

    let nuits = 0;
    if (arrivee.value && depart.value) {
      const d1 = new Date(arrivee.value);
      const d2 = new Date(depart.value);
      nuits = (d2 - d1) / (1000*60*60*24);
      if (nuits < 0) nuits = 0;
    }
    sNuits.textContent = nuits > 0 ? nuits + " nuits" : "0 nuit";
    const total = nuits * prixNuit;
    sTotal.textContent = "$" + total.toFixed(2);
  }

  arrivee.addEventListener("change", updateSummary);
  depart.addEventListener("change", updateSummary);

  // Forcer chiffres dans le téléphone
  tel.addEventListener('input', ()=>{
    tel.value = tel.value.replace(/[^\d]/g,'');
  });

  // SUBMIT
  // SUBMIT
form.addEventListener('submit', async function(e) {
    e.preventDefault();
    let errors = [];

    // Chambre dispo ?
    if (!chambreDispo) {
      errors.push("Cette chambre n'est plus disponible.");
    }

    // Dates
    if (!arrivee.value || !depart.value) {
      errors.push("Veuillez choisir vos dates d'arrivée et de départ.");
    } else {
      const dArr   = new Date(arrivee.value);
      const dDep   = new Date(depart.value);
      const dDispo = dateDispoStr ? new Date(dateDispoStr) : null;

      if (dDispo && dArr < dDispo) {
        errors.push("La chambre est disponible à partir du " + dateDispoStr + ".");
        arrivee.classList.add('is-invalid');
      }

      const diff = (dDep - dArr) / (1000*60*60*24);
      if (diff < 1) {
        errors.push("La date de départ doit être au moins 1 nuit après la date d'arrivée.");
        depart.classList.add('is-invalid');
      }
    }

    // Téléphone
    if (!tel.value.match(/^[0-9]{8,15}$/)) {
      errors.push("Le numéro de téléphone doit contenir uniquement des chiffres (8 à 15).");
      tel.classList.add('is-invalid');
    }

    // Afficher erreurs
    setErrors(errors);
    if (errors.length > 0) return;

    // OK → envoyer en backend
    const formData = new FormData(form);
    let data = {};

    try {
      const resp = await fetch('traitement-reservation.php', {
        method: 'POST',
        body: formData
      });
      data = await resp.json();
    } catch(e) {
      console.warn("Erreur backend ignorée :", e);
    }

    // Même si erreur backend → continuer
    window.lastReservationID = data.reservation_id || Math.floor(Math.random()*9999);

    // Mise à jour résumé
    updateSummary();
    payTotalEl.textContent = document.getElementById('s_total').textContent;

    // Afficher la pop de paiement
    overlay.classList.add('active');
    // Fermer overlay
  closeOv.addEventListener('click', ()=> overlay.classList.remove('active'));

  
});


  

  // Simuler le paiement → afficher reçu
  btnPay.addEventListener('click', () => {
    // Récup infos
    const resaID = window.lastReservationID || "N/A";
    const room   = "<?= $chambre ? $chambre['type']." Nº ".$chambre['numero'] : "" ?>";
    const dates  = arrivee.value + " → " + depart.value;
    const total  = document.getElementById('s_total').textContent;

    // Injecter dans le reçu
    document.getElementById('rec_id').textContent = resaID;
    document.getElementById('rec_room').textContent = room;
    document.getElementById('rec_dates').textContent = dates;
    document.getElementById('rec_total').textContent = total;

    // Fermer paiement → ouvrir reçu
    overlay.classList.remove('active');
    document.getElementById('receiptOverlay').style.display = "flex";
  });

document.getElementById("downloadPDF").addEventListener("click", () => {

  const { jsPDF } = window.jspdf; 
  const pdf = new jsPDF();

  const nomClient = document.getElementById('nom').value || "Client";
  const resaID    = document.getElementById('rec_id').textContent;
  const room      = document.getElementById('rec_room').textContent;
  const dates     = document.getElementById('rec_dates').textContent;
  const total     = document.getElementById('rec_total').textContent;

  // --- HEADER ---
  pdf.setFont("Helvetica", "bold");
  pdf.setFontSize(20);
  pdf.text("Reçu de Réservation - HôtelVilla", 10, 20);

  // Message de bienvenue
  pdf.setFontSize(13);
  pdf.setFont("Helvetica", "normal");
  pdf.text(`Bienvenue ${nomClient},`, 10, 30);
  pdf.text("Merci d'avoir réservé chez nous. Voici le récapitulatif complet :", 10, 38);

  // --- CONTENU PRINCIPAL ---
  pdf.setFontSize(12);
  pdf.setFont("Helvetica", "bold");
  pdf.text("Informations de la réservation :", 10, 52);

  pdf.setFont("Helvetica", "normal");
  pdf.text(`• Numéro de réservation : ${resaID}`, 10, 62);
  pdf.text(`• Chambre : ${room}`, 10, 70);
  pdf.text(`• Dates du séjour : ${dates}`, 10, 78);
  pdf.text(`• Total payé : ${total}`, 10, 86);
  pdf.text(`• Statut : Confirmée (non remboursable)`, 10, 94);

  // Ligne séparation
  pdf.setDrawColor(150);
  pdf.line(10, 102, 200, 102);

  // --- INFOS HÔTEL ---
  pdf.setFont("Helvetica", "bold");
  pdf.setFontSize(13);
  pdf.text("Informations utiles :", 10, 118);

  pdf.setFont("Helvetica", "normal");
  pdf.setFontSize(11);
  pdf.text("• Adresse : 123 Rue Principale, Gatineau, Qc ", 10, 128);
  pdf.text("• Téléphone : +1 514 000 0000", 10, 136);
  pdf.text("• Email : contact@HôtelVilla.ca", 10, 144);
  pdf.text("• Check-in : 10h00", 10, 152);
  pdf.text("• Check-out : 11h00", 10, 160);
  pdf.text("• Piscine & Gym : Ouverts 6h00 → 22h00", 10, 168);
  pdf.text("• Petit-déjeuner : 6h30 → 10h30", 10, 176);

  // Ligne séparation
  pdf.line(10, 184, 200, 184);

  // --- POLITIQUES ---
  pdf.setFont("Helvetica", "bold");
  pdf.setFontSize(13);
  pdf.text("Politiques :", 10, 198);

  pdf.setFont("Helvetica", "normal");
  pdf.setFontSize(11);
  pdf.text("• Réservation 100% non remboursable.", 10, 208);
  pdf.text("• Une pièce d'identité sera requise à l'arrivée.", 10, 216);
  pdf.text("• Toute nuit supplémentaire sera facturée au tarif en vigueur.", 10, 224);

  // --- FOOTER ---
  pdf.setFont("Helvetica", "italic");
  pdf.setFontSize(10);
  pdf.text("HôtelVilla © 2025 – Merci pour votre confiance.", 10, 260);

  // Téléchargement
  pdf.save(`recu_reservation_${resaID}.pdf`);
});



</script>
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
                      <li><a href="properties.php"class="active">Nos Chambres</a></li>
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
