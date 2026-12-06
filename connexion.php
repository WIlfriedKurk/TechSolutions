<?php
/*
 * connexion.php : page de connexion de l'espace salariés.
 * Le formulaire envoie l'identifiant et le mot de passe à verifier.php.
 */

// session_start() permet de retrouver les informations de la personne connectée ($_SESSION)
session_start();

// Un salarié déjà connecté n'a pas besoin de se reconnecter : on l'envoie dans son espace
if (isset($_SESSION["id"])) {
    header("Location: espace.php");
    exit;
}

// Un client connecté ne peut pas être salarié en même temps
// (true si un client est connecté, false sinon)
$clientConnecte = isset($_SESSION["client_id"]);

// Informations de l'entreprise et connexion à la base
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

    <h1>Espace salariés</h1>

    <?php if ($clientConnecte) { ?>
      <!-- Cas 1 : un client est connecté → on lui demande de se déconnecter d'abord -->
      <div class="connexionfond">
        <h3 style="text-align: center;">Vous êtes connecté à l'espace clients.</h3>
        <p style="text-align: center;">Déconnectez-vous pour accéder à l'espace salariés.</p>
        <p style="text-align: center;"><a href="deconnexion.php">Se déconnecter</a></p>
      </div>
    <?php } else { ?>
      <!-- Cas 2 : personne n'est connecté → formulaire de connexion (cadre bleu .connexionfond) -->
      <div class="connexionfond">
        <h3 style="text-align: center;">Se connecter à son compte</h3>
        <!-- Les champs sont envoyés à verifier.php en méthode POST (invisible dans l'adresse) -->
        <form action="verifier.php" method="post" class="formulaire" >
          <label for="identifiant">Identifiant</label><br>
          <input type="text" id="identifiant" name="identifiant" required>
          </p>
          <p>
            <label for="motdepasse">Mot de passe</label><br>
            <!-- type="password" : le texte tapé est caché par des points -->
            <input type="password" id="motdepasse" name="motdepasse" required>
          </p>
          <p>
            <button type="submit">Se connecter</button>
          </p>
        </form>
      </div>
    <?php } ?>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
