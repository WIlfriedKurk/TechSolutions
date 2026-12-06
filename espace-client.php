<?php
/*
 * espace-client.php : page "Mon espace client" d'un client connecté.
 * Elle affiche ses informations et trois boutons : modifier ses infos, nous contacter, se déconnecter.
 */

session_start();

// Page réservée aux clients connectés
// Si aucun client n'est connecté, on renvoie vers la page de connexion client
if (!isset($_SESSION["client_id"])) {
    header("Location: client.php");
    exit;
}

// Informations de l'entreprise et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";

// Lire les informations du client dans la base
// (la session ne garde que son numéro : on relit le reste pour avoir les infos à jour)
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
    <!-- Fond de la page (dégradé bleu défini dans .espacecfond) -->
    <div class="espacecfond">

      <!-- ===== Menu de navigation : "Espace clients" est la page active ===== -->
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

      <!-- ===== Informations du client, lues dans la base ===== -->
      <h1>Mon espace client</h1>
      <p>Bonjour <?php echo $client["prenom"] . " " . $client["nom"]; ?> !</p>

      <p>Entreprise : <?php echo $client["entreprise"]; ?></p>
      <p>E-mail : <?php echo $client["email"]; ?></p>
      <p>Téléphone : <?php echo $client["telephone"]; ?></p>
      <p>Adresse : <?php echo $client["adresse"]; ?></p>

      <!-- ===== Boutons (style .liens-espace dans style.css) ===== -->
      <div class="liens-espace">
        <a href="modifier-client.php">Modifier mes informations</a>
        <a href="contact-client.php">Contacter TechSolutions</a>
        <a href="deconnexion.php">Se déconnecter</a>
      </div>

      <!-- Pied de page commun à tout le site -->
      <?php include "inc/pied.php"; ?>
    </div>
  </body>
</html>
