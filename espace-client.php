<?php
session_start();

// Page réservée aux clients connectés
if (!isset($_SESSION["client_id"])) {
    header("Location: client.php");
    exit;
}

include "inc/infos.php";
require "inc/bdd.php";

// Lire les informations du client dans la base
$requete = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$requete->execute([$_SESSION["client_id"]]);
$client = $requete->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : mon espace client</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <div class="espacecfond">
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

    <h1>Mon espace client</h1>
    <p>Bonjour <?php echo htmlspecialchars($client["prenom"] . " " . $client["nom"]); ?> !</p>

    <p>Entreprise : <?php echo htmlspecialchars($client["entreprise"]); ?></p>
    <p>E-mail : <?php echo htmlspecialchars($client["email"]); ?></p>
    <p>Téléphone : <?php echo htmlspecialchars($client["telephone"]); ?></p>
    <p>Adresse : <?php echo htmlspecialchars($client["adresse"]); ?></p>

    <div class="liens-espace">
      <a href="modifier-client.php">Modifier mes informations</a>
      <a href="contact-client.php">Contacter TechSolutions</a>
      <a href="deconnexion.php">Se déconnecter</a>
    </div>

    <?php include "inc/pied.php"; ?>
    </div>
  </body>
</html>
