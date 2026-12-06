<?php
/*
 * client.php : page de connexion de l'espace clients.
 * Le formulaire envoie l'identifiant et le mot de passe à verifier-client.php.
 */

// session_start() permet de retrouver les informations de la personne connectée ($_SESSION)
session_start();

// Un client déjà connecté n'a pas besoin de se reconnecter : on l'envoie dans son espace
if (isset($_SESSION["client_id"])) {
    header("Location: espace-client.php");
    exit;
}

// Un salarié (ou admin) connecté ne peut pas être client en même temps
// (true si un salarié est connecté, false sinon)
$salarieConnecte = isset($_SESSION["id"]);

// Informations de l'entreprise et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title> TechSolutions : espace clients </title>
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

    <h1>Espace clients</h1>

    <?php if ($salarieConnecte) { ?>
      <!-- Cas 1 : un salarié est connecté → on lui demande de se déconnecter d'abord -->
      <div class="connexionfond">
        <h3 style="text-align: center;">Vous êtes connecté à l'espace salariés.</h3>
        <p style="text-align: center;">Déconnectez-vous pour accéder à l'espace clients.</p>
        <p style="text-align: center;"><a href="deconnexion.php">Se déconnecter</a></p>
      </div>
    <?php } else { ?>
      <!-- Cas 2 : personne n'est connecté → formulaire de connexion (cadre bleu .connexionfond) -->
      <div class="connexionfond">
        <h3 style="text-align: center;">Se connecter à son compte</h3>
        <!-- Les champs sont envoyés à verifier-client.php en méthode POST -->
        <form action="verifier-client.php" method="post" class="formulaire" >
          <label for="identifiant">Identifiant</label><br>
          <input type="text" id="identifiant" name="identifiant" required>
          </p>
          <p>
            <label for="motdepasse">Mot de passe</label><br>
            <input type="password" id="motdepasse" name="motdepasse" required>
          </p>
          <p>
            <button type="submit">Se connecter</button>
          </p>
        </form>
      </div>
      <!-- Lien vers la création d'un compte client -->
      <p style="text-align: center;">Pas encore de compte ? <a href="inscription-client.php">Créer un compte</a></p>
    <?php } ?>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
