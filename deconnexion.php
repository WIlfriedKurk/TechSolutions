<?php
session_start();
session_destroy();
header("Location: index.php");
exit;
?>
<DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
     <title>Déconnexion</title>
     <link rel="stylesheet" href="css/Style.css">
   </head>
   <body>
    <nav>
     <ul class="menu">
    <h1><li><img src="images/logo.png"></li></h1>
    <h1><li><a class="lien-menu" href="index.php">Accueil</a></li></h1>
    <h1><li><a class="lien-menu" href="services.php">Nos services</a></li></h1>
    <h1><li><a class="lien-menu" href="entreprise.php">L'entreprise</a></li></h1>
    <h1><li><a class="lien-menu" href="contact.php">Contact</a></li></h1>
    <h1><li><a class="lien-menu" href="actualite.php">Actualités</a></li></h1>
    <h1><li><a class="lien-menu" href="connexion.php">Espace salariés</a></li></h1>
  </ul>
  </nav>
  <p>Vous êtes maintenant déconnecté.</p>
  <a href="index.php">Retour à l'accueil</a>
  <?php include "inc/pied.php"; ?>
  </body>
</html>

