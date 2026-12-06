<?php
/*
 * creer.php : enregistre le nouveau compte envoyé par le formulaire de ajouter.php.
 * - Si l'identifiant est libre : le compte est créé et on revient à la liste des comptes.
 * - Sinon : la page affiche "Cet identifiant est déjà utilisé".
 */

session_start();

// Page réservée aux personnes connectées...
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}
// ... et, parmi elles, à l'administrateur
if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}

// Informations de l'entreprise et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";

// Liste des comptes existants
$requete = $pdo->query("SELECT id, prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$utilisateurs = $requete->fetchAll();

// Récupérer ce que l'administrateur a tapé dans le formulaire de ajouter.php
$prenom      = $_POST["prenom"];
$nom         = $_POST["nom"];
$service     = $_POST["service"];
$identifiant = $_POST["identifiant"];
$motdepasse  = $_POST["motdepasse"];
$role        = $_POST["role"];

// Cet identifiant est-il déjà pris ?
$requete = $pdo->prepare("SELECT id FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$existant = $requete->fetch();   // false si personne n'a cet identifiant

// S'il est libre : on range le compte, avec l'empreinte du mot de passe, et on revient à la liste
// password_hash() chiffre le mot de passe : on ne l'enregistre jamais en clair dans la base
if (!$existant) {
    $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
    $requete = $pdo->prepare("INSERT INTO utilisateurs (identifiant, mot_de_passe, prenom, nom, service, role) VALUES (?, ?, ?, ?, ?, ?)");
    $requete->execute([$identifiant, $empreinte, $prenom, $nom, $service, $role]);
    header("Location: utilisateurs.php");
    exit;
}

// Si on arrive ici, l'identifiant existe déjà : on affiche la page d'erreur
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : ajouter un compte</title>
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

    <h1>Ajouter un compte</h1>
    <p class="erreur">Cet identifiant est déjà utilisé.</p>
    <a class="lien-cadre" href="ajouter.php">Recommencer</a>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
