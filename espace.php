<?php
/*
 * espace.php : page "Mon espace" d'un salarié connecté.
 * Elle affiche ses informations et les liens vers les outils (gestion des comptes, messages).
 */

session_start();

// Page réservée aux personnes connectées
// Si personne n'est connecté, on renvoie vers la page de connexion
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}

// Informations de l'entreprise (pour le pied de page)
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : mon espace</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <!-- Fond de la page (dégradé bleu défini dans .espacesfond) -->
    <div class="espacesfond">

      <!-- ===== Menu de navigation : "Espace salariés" est la page active ===== -->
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

      <!-- ===== Informations du salarié, lues dans la session (remplie par verifier.php) ===== -->
      <h1>Mon espace</h1>
      <p class="slogan">Bonjour <?php echo $_SESSION["prenom"] . " " . $_SESSION["nom"]; ?> !</p>

      <p>Service : <?php echo $_SESSION["service"]; ?></p>
      <p>Rôle : <?php echo $_SESSION["role"]; ?></p>

      <!-- ===== Liens (affichés comme des boutons grâce au CSS .espacesfond > p > a) ===== -->
      <!-- Les liens "Gérer les utilisateurs" et "Gérer les clients" n'apparaissent que pour l'administrateur -->
      <?php if ($_SESSION["role"] == "admin") { ?>
        <p><a href="utilisateurs.php">Gérer les utilisateurs</a></p>
        <p><a href="clients.php">Gérer les clients</a></p>
      <?php } ?>
      <a href="messages.php">Voir les messages reçus</a>
      <p><a href="deconnexion.php">Se déconnecter</a></p>

      <!-- Pied de page commun à tout le site -->
      <?php include "inc/pied.php"; ?>
    </div>
  </body>
</html>
