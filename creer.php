<?php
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
?>
<?php
include "inc/infos.php";
require "inc/bdd.php";
?>
<?php
$requete = $pdo->query("SELECT id, prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$utilisateurs = $requete->fetchAll();
?>
<?php
// Cet identifiant est-il déjà pris ?
$requete = $pdo->prepare("SELECT id FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$existant = $requete->fetch();

// S'il est libre : on range le compte, avec l'empreinte du mot de passe, et on revient à la liste
if (!$existant) {
    $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
    $requete = $pdo->prepare("INSERT INTO utilisateurs (identifiant, mot_de_passe, prenom, nom, service, role) VALUES (?, ?, ?, ?, ?, ?)");
    $requete->execute([$identifiant, $empreinte, $prenom, $nom, $service, $role]);
    header("Location: utilisateurs.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>« TechSolutions : Ajouter un compte »</title>
     <link rel="stylesheet" href="css/style.css">
   </head>
   <body>
    <?php include "inc/menu.php"; ?>
    <h1>Ajouter un compte</h1>
    <p class="erreur">Cet identifiant est déjà utilisé.</p>
    <a href="ajouter.php">Recommencer</a>
    <?php include "inc/pied.php"; ?>
