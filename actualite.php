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
  <ul class="menu">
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
    <h1>Actualités du 4 décembre 2026</h1>
     <h2>La France investit 200 millions
    d'euros dans la cybersécurité</h2>
    <img src="images/actualite.png" alt="Image d'actualité" width="400px">
<p>Le 4 décembre 2026, le gouvernement français a annoncé un investissement de 200 millions d'euros pour renforcer la cybersécurité en France. Cette somme permettra notamment de développer de nouvelles technologies utilisant l'intelligence artificielle afin de mieux détecter et prévenir les cyberattaques.</p>
<p>Cette annonce montre à quel point la sécurité informatique est devenue essentielle, aussi bien pour les grandes entreprises que pour les petites structures.</p>
<p style="font-weight: bold;">Chez TechSolutions, nous rappelons l'importance de protéger ses données, de sécuriser ses équipements et de réaliser des sauvegardes régulières.</p>
    <a href="https://presse.economie.gouv.fr/cybersecurite-letat-mobilise-200-millions-deuros-pour-renforcer-la-protection-de-la-nation-et-preparer-les-defis-technologiques-de-demain/">
        Lire la source officielle
    </a>
</div>
    <?php include "inc/pied.php"; ?>
  </body>   
</html>