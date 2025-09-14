<?php
// connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "chat_youtube");

// définir l'encodage en UTF-8
$req = mysqli_query($con, "SET NAMES UTF8");

if (!$con) {
    echo "Connexion échouée";
}
?>
