<?php
/*
 * supprimer-client.php : supprime un compte client (réservé à l'administrateur).
 * Cette page n'affiche rien : elle supprime puis renvoie vers la liste des clients.
 */

session_start();

// Seul l'administrateur peut supprimer un compte : la page se protège elle-même
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}
if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}
// Double sécurité : sans la case "Je confirme" cochée, on ne supprime rien
if (!isset($_POST["confirmation"])) {
    header("Location: clients.php");
    exit;
}

// Connexion à la base
require "inc/bdd.php";

// Le numéro (id) du client à supprimer arrive par le formulaire caché
$id = $_POST["id"];

// Suppression du client qui a ce numéro
$requete = $pdo->prepare("DELETE FROM clients WHERE id = ?");
$requete->execute([$id]);

// Retour à la liste, qui s'affiche sans le client supprimé
header("Location: clients.php");
exit;
?>
