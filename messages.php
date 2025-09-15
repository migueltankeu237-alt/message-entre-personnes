<?php
session_start();
if(isset($_SESSION['user'])){
    include "connexion_bd.php";

    $req = mysqli_query($con, "SELECT * FROM messages ORDER BY id_message DESC");

    if(mysqli_num_rows($req) > 0){
        while($row = mysqli_fetch_assoc($req)){
            if($row['nom'] == $_SESSION['user']){
                ?>
                <div class="message your_message">
                    <span>Vous</span>
                    <p><?= htmlspecialchars_decode($row['msg'], ENT_QUOTES) ?></p>
                    <p class="date"><?= $row['date'] ?></p>
                </div>
                <?php
            } else {
                ?>
                <div class="message other_message">
                    <span><?= htmlspecialchars_decode($row['nom'], ENT_QUOTES) ?></span>
                    <p><?= htmlspecialchars_decode($row['msg'], ENT_QUOTES) ?></p>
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
