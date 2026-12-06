<?php
session_start();
include "inc/infos.php";
require "inc/bdd.php";

// 1. Récupérer ce que le client a tapé dans le formulaire
$identifiant = $_POST["identifiant"];
$motdepasse = $_POST["motdepasse"];

// 2. Chercher dans la table clients le compte qui a cet identifiant
$requete = $pdo->prepare("SELECT * FROM clients WHERE identifiant = ?");
$requete->execute([$identifiant]);
$client = $requete->fetch();

// 3. Si le compte existe et que le mot de passe est le bon : on retient le client
if ($client && password_verify($motdepasse, $client["mot_de_passe"])) {
    $_SESSION["client_id"] = $client["id"];
    header("Location: espace-client.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : espace clients</title>
    <link rel="stylesheet" href="css/style.css">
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
    <h1><li><a class="lien-actif" href="client.php">Espace clients</a></li></h1>
  </ul>
</nav>
    <h1 class="erreur">Identifiant ou mot de passe incorrect.</h1>
    <p><a href="client.php">Réessayer</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
