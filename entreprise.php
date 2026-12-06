<?php
include "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$equipe = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>Texte de l'onglet</title>
     <link rel="stylesheet" href="css/Style.css"
   </head>
   <body>
    <div class="entreprisefond">
    <nav>
     <ul class="menu">
    <h1><li><img src="images/logo.png"></li></h1>
    <h1><li><a class="lien-menu" href="index.php">Accueil</a></li></h1>
    <h1><li><a class="lien-menu" href="services.php">Nos services</a></li></h1>
    <h1><li><a class="lien-actif" href="entreprise.php">L'entreprise</a></li></h1>
    <h1><li><a class="lien-menu" href="contact.php">Contact</a></li></h1>
    <h1><li><a class="lien-menu" href="actualite.php">Actualités</a></li></h1>
    <h1><li><a class="lien-menu" href="connexion.php">Espace salariés</a></li></h1>
    <h1><li><a class="lien-menu" href="client.php">Espace clients</a></li></h1>
  </ul>
</nav>
<h1 style="text-align: center;">Notre équipe</h1>
      <?php foreach ($equipe as $u) { ?>
      <ul class="equipe">
        <li><?php echo $u["prenom"]; ?> <?php echo $u["nom"]; ?> - <?php echo $u["service"]; ?></li>
      </ul>
      <?php } ?>
       <?php include "inc/pied.php"; ?>
</div>
   </body>
</html>