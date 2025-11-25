<?php
$conn = mysqli_connect("localhost","root","root","projet_hotel");

$id_res = intval($_POST['id_reservation']);

mysqli_query($conn, "
UPDATE reservations SET statut = 'confirmee'
WHERE id_reservation = $id_res
");

echo "
<style>
body { font-family:Poppins; background:#fefefe; text-align:center; padding-top:90px; }
.card {
  background:white; padding:60px; width:450px; margin:auto; border-radius:16px;
  box-shadow:0 8px 25px rgba(0,0,0,0.1);
}
.card h2 { color:#28a745; font-size:30px; margin-bottom:10px; }
</style>

<div class='card'>
<h2>✔ Paiement accepté</h2>
<p>Votre réservation est maintenant confirmée.</p>
<br>
<a href='index.php' style='color:#f15a24;font-weight:700;'>Retour à l’accueil</a>
</div>
";
?>

