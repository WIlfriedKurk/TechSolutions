<?php
include "inc/infos.php";
require "inc/bdd.php";
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title> TechSolutions : espace salariés </title>
     <link rel="stylesheet" href="css/Style.css">
   </head>
   <body>
    <div class="actualitefond">
   <nav>
  <ul class="menu";>
    <h1><li><img src="images/logo.png"></li></h1>
    <h1><li><a class="lien-menu" href="index.php">Accueil</a></li></h1>
    <h1><li><a class="lien-menu" href="services.php">Nos services</a></li></h1>
    <h1><li><a class="lien-menu" href="entreprise.php">L'entreprise</a></li></h1>
    <h1><li><a class="lien-menu" href="contact.php">Contact</a></li></h1>
    <h1><li><a class="lien-actif" href="actualite.php">Actualités</a></li></h1>
    <h1><li><a class="lien-menu" href="connexion.php">Espace salariés</a></li></h1>
    <h1><li><a class="lien-menu" href="client.php">Espace clients</a></li></h1>
  </ul>
</nav>
    <h1>Actualités du JJ/MM/AAAA</h1>
    <img src="images/actualite.jpg" alt="Image d'actualité" width="400px">
    <p>Voici le texte de l'actualité du jour.</p>
</div>
    <?php include "inc/pied.php"; ?>
  </body>   
</html>