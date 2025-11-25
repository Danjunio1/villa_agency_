<?php
ob_clean();
header('Content-Type: application/json');

$conn = mysqli_connect("localhost","root","root","projet_hotel");
if (!$conn) {
  echo json_encode(["success"=>false,"message"=>"Erreur DB"]); 
  exit;
}

$id_chambres   = intval($_POST['id_chambres'] ?? 0);
$nom           = trim($_POST['nom'] ?? '');
$email         = trim($_POST['email'] ?? '');
$telephone     = trim($_POST['telephone'] ?? '');
$date_arrivee  = $_POST['date_arrivee'] ?? '';
$date_depart   = $_POST['date_depart'] ?? '';

// Champs manquants
if (!$id_chambres || !$nom || !$email || !$telephone || !$date_arrivee || !$date_depart) {
  echo json_encode(["success"=>false,"message"=>"Champs manquants"]);
  exit;
}

// Charger chambre
$q = "SELECT * FROM chambres WHERE id_chambres = $id_chambres";
$res = mysqli_query($conn, $q);
$ch = mysqli_fetch_assoc($res);

if (!$ch) {
  echo json_encode(["success"=>false,"message"=>"Chambre introuvable"]);
  exit;
}

// Dispo
if (!$ch['disponibilite']) {
  echo json_encode(["success"=>false,"message"=>"Chambre non disponible"]);
  exit;
}

$dArr = strtotime($date_arrivee);
$dDep = strtotime($date_depart);
$dDispo = strtotime($ch['date_dispo']);

if ($dArr < $dDispo) {
  echo json_encode(["success"=>false,"message"=>"Disponible après ".$ch['date_dispo']]);
  exit;
}

if ($dDep <= $dArr) {
  echo json_encode(["success"=>false,"message"=>"Départ doit être après l'arrivée"]);
  exit;
}

// Insérer
$stmt = mysqli_prepare(
  $conn,
  "INSERT INTO reservations (id_user, id_chambres, date_debut, date_fin, statut, created_at)
   VALUES (1, ?, ?, ?, 'attente', NOW())"
);
mysqli_stmt_bind_param($stmt, "iss", $id_chambres, $date_arrivee, $date_depart);

if (!mysqli_stmt_execute($stmt)) {
  echo json_encode(["success"=>false,"message"=>"Erreur enregistrement reservation"]);
  exit;
}

$id_res = mysqli_insert_id($conn);

// Update dispo
mysqli_query($conn,
  "UPDATE chambres SET disponibilite = 0, date_dispo = '$date_depart' WHERE id_chambres = $id_chambres"
);

// Réponse OK
echo json_encode([
  "success" => true,
  "reservation_id" => $id_res
]);
exit;
