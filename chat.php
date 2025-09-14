<?php 
// démarrer la session
session_start();
if(!isset($_SESSION['user'])){
    // si l'utilisateur n'est pas connecté
    header("location: index.php");
    die();
}
$user = $_SESSION['user']; // ici "user" doit contenir le nom ou l'email selon ta connexion
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($user) ?> | CHAT</title>
    <link rel="stylesheet" href="style.css">
    <style>
       body {
         background-color:#fff;
         font-family: Arial, sans-serif;
       }
       .chat {
         width: 600px;
         margin: 20px auto;
         background: #f9f9f9;
         border: 1px solid #ddd;
         border-radius: 10px;
         padding: 15px;
       }
       .button_email {
         display: flex;
         justify-content: space-between;
         margin-bottom: 10px;
       }
       .message_box {
         height: 300px;
         overflow-y: auto;
         border: 1px solid #ccc;
         padding: 10px;
         background: #fff;
         margin-bottom: 10px;
       }
       textarea {
         width: 100%;
         resize: none;
       }
       input[type=submit] {
         background: #007BFF;
         color: #fff;
         border: none;
         padding: 8px 15px;
         border-radius: 5px;
         cursor: pointer;
         margin-top: 5px;
       }
       input[type=submit]:hover {
         background: #0056b3;
       }
    </style>
</head>
<body>
    <div class="chat">
        <div class="button_email">
            <span><?= htmlspecialchars($user) ?></span>
            <a href="deconnexion.php" class="deconnexion_btn">Déconnexion</a>
        </div>

        <!-- Zone des messages -->
        <div class="message_box">Chargement ...</div>

        <!-- Formulaire d'envoi de message -->
        <?php
            if(isset($_POST['send'])){
                include "connexion_bd.php";
                
                $message = mysqli_real_escape_string($con, htmlspecialchars($_POST['message']));
                
                if(!empty($message)){
                    // on insère dans les bonnes colonnes
                    $sql = "INSERT INTO messages (nom, email, msg, date) 
                            VALUES ('$user', '', '$message', NOW())";
                    
                    $req = mysqli_query($con, $sql);
                    
                    if($req){
                        header("Location: chat.php");
                        exit();
                    } else {
                        echo "<p class='error'>⚠️ Erreur SQL : ".mysqli_error($con)."</p>";
                    }
                } else {
                    echo "<p class='error'>⚠️ Veuillez écrire un message</p>";
                }
            }
        ?>

        <form action="" method="POST" class="send_message">
            <textarea name="message" cols="30" rows="2" placeholder="Votre message"></textarea>
            <input type="submit" value="Envoyer" name="send">
        </form>
    </div>
</body>
<script>
    // Actualisation auto avec AJAX
    var message_box = document.querySelector('.message_box');
    setInterval(function(){
        var xhttp = new XMLHttpRequest(); 
        xhttp.onreadystatechange = function(){
            if(this.readyState == 4 && this.status == 200){
                message_box.innerHTML = this.responseText;
            }
        };
        xhttp.open("GET", "messages.php", true);
        xhttp.send();
    }, 1000); // toutes les secondes
</script>
</html>
