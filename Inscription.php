<?php 
// démarrer la session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php 
if(isset($_POST['button_Inscription'])){
    // se connecter à la base de donnée
    include "connexion_bd.php";
    // extraire les données du formulaire
    extract($_POST);

    // vérifions si les champs sont vides
    if(!empty($nom) && !empty($email) && !empty($mdp1) && !empty($mdp2)){
        if($mdp1 == $mdp2){
            // vérifions si l'email existe déjà
            $req = mysqli_query($con, "SELECT * FROM utilisateur WHERE email = '$email'");
            if(mysqli_num_rows($req) == 0){
                // si ça n'existe pas, créons le compte
                $req = mysqli_query($con, "INSERT INTO utilisateur VALUES (NULL, '$nom', '$email', '$mdp1')");
                if($req){
                    // compte créé avec succès
                    $_SESSION['nom'] = $nom ;
                    $_SESSION['message'] = "<p class='message_inscription'>Votre compte a été créé avec succès !</p>";
                    header("Location:index.php");
                    exit();
                } else {
                    $error = "⚠️ Inscription échouée !";
                }
            } else {
                $error = "⚠️ Cet email existe déjà !";
            }
        } else {
            $error = " ⚠️ Les mots de passe sont différents";
        }
    } else {
        $error = "⚠️ Veuillez remplir tous les champs !";
    }
}  
?>

<form action="" method="POST" class="form_connection_inscription">
    <h1>INSCRIPTION</h1>
    <label>Nom</label>
    <input type="text" name="nom">
    <label>Adresse Mail</label>
    <input type="email" name="email">

    <label>Mot de passe</label>
    <div class="password-container">
        <input type="password" id="mdp1" name="mdp1">
        <span class="toggle-password" onclick="togglePassword('mdp1', this)">👁️</span>
    </div>

    <label>Confirmer le mot de passe</label>
    <div class="password-container">
        <input type="password" id="mdp2" name="mdp2">
        <span class="toggle-password" onclick="togglePassword('mdp2', this)">👁️</span>
    </div>

    <p class="message_error">
        <?php
            if (isset($error)){
                echo $error;
            }
        ?>
    </p>

    <input type="submit" value="Inscription" name="button_Inscription">
    <p class="link">Vous avez un compte ? <a href="index.php">Connectez-vous</a></p>
</form>

<script src="script.js"></script>
</body>
</html>
