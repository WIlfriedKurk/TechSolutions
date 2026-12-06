<?php
/*
 * verifier-client.php : vérifie l'identifiant et le mot de passe d'un client.
 * - Si c'est bon : le client est retenu dans la session et envoyé dans espace-client.php.
 * - Sinon : la page affiche un message d'erreur.
 */

session_start();

// Un salarié connecté ne peut pas se connecter en client en même temps
if (isset($_SESSION["id"])) {
    header("Location: client.php");
    exit;
}

// Informations de l'entreprise et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";

// 1. Récupérer ce que le client a tapé dans le formulaire
$identifiant = $_POST["identifiant"];
$motdepasse = $_POST["motdepasse"];

// 2. Chercher dans la table clients le compte qui a cet identifiant
$requete = $pdo->prepare("SELECT * FROM clients WHERE identifiant = ?");
$requete->execute([$identifiant]);
$client = $requete->fetch();   // false si aucun client ne correspond

// 3. Si le compte existe et que le mot de passe est le bon : on retient le client
//    Seul son numéro (client_id) est gardé en session ; ses infos sont relues dans la base à chaque page
if ($client && password_verify($motdepasse, $client["mot_de_passe"])) {
    $_SESSION["client_id"] = $client["id"];
    header("Location: espace-client.php");
    exit;
}

// Si on arrive ici, l'identifiant ou le mot de passe est faux : on affiche la page d'erreur
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : espace clients</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>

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

    <!-- Message d'erreur (en rouge grâce à la classe .erreur) -->
    <h1 class="erreur">Identifiant ou mot de passe incorrect.</h1>
    <p><a class="lien-cadre" href="client.php">Réessayer</a></p>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
