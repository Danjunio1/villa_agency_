<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réservation - Hôtel</title>

  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }

    .reservation-container {
      max-width: 700px;
      margin: 80px auto;
      background: #fff;
      padding: 40px 50px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    h2 {
      color: #f15a24;
      font-weight: 700;
      margin-bottom: 25px;
      text-align: center;
    }

    input, select {
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px 12px;
      width: 100%;
      transition: 0.3s;
    }

    input:focus, select:focus {
      border-color: #f15a24;
      box-shadow: 0 0 6px rgba(241, 90, 36, 0.3);
      outline: none;
    }

    .btn-reserver {
      background-color: #f15a24;
      border: none;
      color: #fff;
      font-weight: 600;
      padding: 12px;
      border-radius: 10px;
      width: 100%;
      transition: 0.3s;
    }

    .btn-reserver:hover {
      background-color: #d94f20;
    }

    /* ANIMATION DE CONFIRMATION */
    .overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(255, 255, 255, 0.97);
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .overlay.active {
      display: flex;
      animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }

    .overlay-content {
      text-align: center;
      background: white;
      padding: 50px 60px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .overlay-content h3 {
      color: #f15a24;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .overlay-content p {
      color: #333;
      font-size: 16px;
    }

    .checkmark {
      font-size: 40px;
      color: #f15a24;
      margin-bottom: 15px;
      animation: pop 0.6s ease;
    }

    @keyframes pop {
      0% { transform: scale(0); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }
  </style>
</head>

<body>

  <div class="reservation-container">
    <h2>Formulaire de Réservation</h2>

    <?php
      $type_chambre = isset($_GET['chambre']) ? htmlspecialchars($_GET['chambre']) : '';
    ?>

    <form action="traitement-reservation.php" method="POST" id="reservationForm">
      <div class="mb-3">
        <label for="nom" class="form-label">Nom complet :</label>
        <input type="text" name="nom" id="nom" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Adresse e-mail :</label>
        <input type="email" name="email" id="email" required>
      </div>

      <div class="mb-3">
        <label for="telephone" class="form-label">Téléphone :</label>
        <input type="tel" name="telephone" id="telephone" required>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_arrivee" class="form-label">Date d’arrivée :</label>
          <input type="date" name="date_arrivee" id="date_arrivee" required>
        </div>

        <div class="col-md-6 mb-3">
          <label for="date_depart" class="form-label">Date de départ :</label>
          <input type="date" name="date_depart" id="date_depart" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="type_chambre" class="form-label">Type de chambre :</label>
        <input type="text" name="type_chambre" id="type_chambre" value="<?php echo $type_chambre; ?>" readonly>
      </div>

      <button type="submit" class="btn-reserver">Envoyer la réservation</button>
    </form>
  </div>

  <!-- Fenêtre d'animation -->
  <div class="overlay" id="overlay">
    <div class="overlay-content">
      <div class="checkmark">✔</div>
      <h3>Réservation soumise</h3>
      <p>Nous vous contacterons pour la confirmation.</p>
    </div>
  </div>

  <script>
    const form = document.getElementById('reservationForm');
    const overlay = document.getElementById('overlay');

    form.addEventListener('submit', function(event) {
      event.preventDefault(); // Empêche le rechargement immédiat
      overlay.classList.add('active'); // Affiche l'animation

      // Effet d’attente avant de réinitialiser le formulaire
      setTimeout(() => {
        overlay.classList.remove('active');
        form.reset();
      }, 3000);
    });
  </script>

</body>
</html>

