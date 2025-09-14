<?php 
// démarrer la session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
if(isset($_POST['button_con'])){
    // se connecter à la base de données
    include "connexion_bd.php";

    // sécuriser et extraire les données du formulaire
    $email = mysqli_real_escape_string($con, $_POST['email'] ?? '');
    $mdp1  = mysqli_real_escape_string($con, $_POST['mdp1'] ?? '');

    // vérifions si les champs sont vides
    if(!empty($email) && !empty($mdp1)){
        // Vérifier l'utilisateur dans la base
        $req = mysqli_query($con, "SELECT * FROM utilisateur WHERE email='$email' AND mdp='$mdp1'");
        if(mysqli_num_rows($req) == 1){
            $row = mysqli_fetch_assoc($req); // récupère les infos de l'utilisateur
            $_SESSION['user'] = $row['nom'];    // stocke le nom
            $_SESSION['email'] = $row['email']; // stocke l'email
            // supprimer le message de succès de l'inscription si présent
            unset($_SESSION['message']);
            header("Location: chat.php");
            exit();
        } else {
            $error = "⚠️ Email ou mot de passe invalide(s) !";
        }
    } else {
        $error = "⚠️ Veuillez remplir tous les champs";
    }
}
?>

<form action="" method="POST" class="form_connection_inscription">
    <h1>CONNEXION</h1>

    <?php 
    // affichons le message qui dit qu'un compte a été créé
    if(isset($_SESSION['message'])){
        echo $_SESSION['message'];
    }
    ?>

    <label>Adresse Mail</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>">

    <label>Mot de passe</label>
    <div class="password-container">
        <input type="password" id="mdp1" name="mdp1">
        <span class="toggle-password" onclick="togglePassword('mdp1', this)">👁️</span>
    </div>

    <p class="message_error">
        <?php
        if (isset($error)){
            echo $error;
        }
        ?>
    </p>

    <input type="submit" value="Connexion" name="button_con">
    <p class="link">Vous n'avez pas de compte ? <a href="Inscription.php">Créer un compte</a></p>
</form>

<script src="script.js"></script>
</body>
</html>
