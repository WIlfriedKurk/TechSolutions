<?php
/*
 * verifier.php : vérifie l'identifiant et le mot de passe d'un salarié.
 * - Si c'est bon : la personne est retenue dans la session et envoyée dans espace.php.
 * - Sinon : la page affiche un message d'erreur.
 */

session_start();

// Un client connecté ne peut pas se connecter en salarié en même temps
if (isset($_SESSION["client_id"])) {
    header("Location: connexion.php");
    exit;
}

// Informations de l'entreprise et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";

// 1. Récupérer ce que la personne a tapé dans le formulaire
$identifiant = $_POST["identifiant"];
$motdepasse = $_POST["motdepasse"];

// 2. Chercher dans la base le compte qui a cet identifiant
//    (requête préparée : le ? est remplacé par l'identifiant, sans risque d'injection SQL)
$requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$utilisateur = $requete->fetch();   // false si aucun compte ne correspond

// 3. Si le compte existe et que le mot de passe est le bon : on retient la personne et on l'envoie dans son espace
//    password_verify() compare le mot de passe tapé avec l'empreinte (chiffrée) enregistrée dans la base
if ($utilisateur && password_verify($motdepasse, $utilisateur["mot_de_passe"])) {
    // On range ses informations dans la session : elles restent disponibles sur toutes les pages
    $_SESSION["id"] = $utilisateur["id"];
    $_SESSION["prenom"] = $utilisateur["prenom"];
    $_SESSION["nom"] = $utilisateur["nom"];
    $_SESSION["service"] = $utilisateur["service"];
    $_SESSION["role"] = $utilisateur["role"];
    header("Location: espace.php");
    exit;
}

// Si on arrive ici, c'est que l'identifiant ou le mot de passe est faux : on affiche la page d'erreur
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : espace salariés</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>

    <!-- ===== Menu de navigation ===== -->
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

    <!-- Message d'erreur (en rouge grâce à la classe .erreur) -->
    <h1 class="erreur">Identifiant ou mot de passe incorrect.</h1>
    <p><a class="lien-cadre" href="connexion.php">Réessayer</a></p>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
