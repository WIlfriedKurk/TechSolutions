<?php
session_start();

if (isset($_SESSION["id"])) {
    header("Location: espace.php");
    exit;
}
?>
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
   <nav>
  <ul class="menu">
    <h1><li><img src="images/logo.png"></li></h1>
    <h1><li><a class="lien-menu" href="index.php">Accueil</a></li></h1>
    <h1><li><a class="lien-menu" href="services.php">Nos services</a></li></h1>
    <h1><li><a class="lien-menu" href="entreprise.php">L'entreprise</a></li></h1>
    <h1><li><a class="lien-menu" href="contact.php">Contact</a></li></h1>
    <h1><li><a class="lien-menu" href="actualite.php">Actualités</a></li></h1>
    <h1><li><a class="lien-actif" href="connexion.php">Espace salariés</a></li></h1>
    <h1><li><a class="lien-menu" href="client.php">Espace clients</a></li></h1>
  </ul>
</nav>

     <h1>Espace salariés</h1>
      <div class="connexionfond">
     <h3 style="text-align: center;">Se connecter à son compte</h3>
<form action="verifier.php" method="post" class="formulaire" >
        <label for="identifiant">Identifiant</label><br>
        <input type="text" id="identifiant" name="identifiant" required>
      </p>
      <p>
        <label for="motdepasse">Mot de passe</label><br>
        <input type="password" id="motdepasse" name="motdepasse" required>
      </p>
      <p>
        <button type="submit">Se connecter</button>
      </p>
    </form>
</div>
    <?php include "inc/pied.php"; ?>