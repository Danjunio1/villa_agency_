<?php
$servername = "localhost";   // généralement localhost si la base est locale
$username = "root";          // nom d'utilisateur de la base (ex : root)
$password = "root";              // mot de passe (vide par défaut sur XAMPP)
$dbname = "projet_hotel"; // nom de la base de données

// Créer la connexion
$conn = mysqli_connect($servername, $username, $password, $dbname);



// Vérifier la connexion
if (!$conn) {
    die("Échec de la connexion à la base de données : " . mysqli_connect_error());
}
echo "Connexion établie avec succès";

// Fermer la connexion quand terminé
mysqli_close($conn);
?>
