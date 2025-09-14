<?php
session_start();
if(isset($_SESSION['user'])){
    // si l'utilisateur est connecté
    include "connexion_bd.php";

    // requête pour récupérer les messages
    $req = mysqli_query($con, "SELECT * FROM messages ORDER BY id_message DESC");

    if(mysqli_num_rows($req) > 0){
        while($row = mysqli_fetch_assoc($req)){
            if($row['nom'] == $_SESSION['user']){
                // message de l'utilisateur connecté
                ?>
                <div class="message your_message">
                    <span>Vous</span>
                    <p><?= htmlspecialchars($row['msg']) ?></p>
                    <p class="date"><?= $row['date'] ?></p>
                </div>
                <?php
            } else {
                // message des autres utilisateurs
                ?>
                <div class="message other_message">
                    <span><?= htmlspecialchars($row['nom']) ?></span>
                    <p><?= htmlspecialchars($row['msg']) ?></p>
                    <p class="date"><?= $row['date'] ?></p>
                </div>
                <?php
            }
        }
    } else {
        echo "<p class='no_message'>Aucun message pour le moment</p>";
    }
}
?>
