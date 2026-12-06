<?php
/*
 * ajouter.php : formulaire pour créer le compte d'un nouveau salarié (réservé à l'administrateur).
 * Le formulaire envoie les informations à creer.php, qui enregistre le compte.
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
    <p style="color: orange; font-weight: bold;">Un nouveau salarié rejoint l'entreprise</p>

    <!-- ===== Formulaire de création (dans le cadre bleu .connexionfond) ===== -->
    <div class="connexionfond">
      <h2>Nouveau compte</h2>
      <!-- Les champs sont envoyés à creer.php ; "name" donne le nom utilisé dans $_POST -->
      <form action="creer.php" method="post" class="formulaire">
        <p>
          <label for="prenom">Prénom</label><br>
          <input type="text" id="prenom" name="prenom" required>
        </p>
        <p>
          <label for="nom">Nom</label><br>
          <input type="text" id="nom" name="nom" required>
        </p>
        <p>
          <label for="service">Service</label><br>
          <input type="text" id="service" name="service" required>
        </p>
        <p>
          <label for="identifiant">Identifiant</label><br>
          <input type="text" id="identifiant" name="identifiant" required>
        </p>
        <p>
          <label for="motdepasse">Mot de passe</label><br>
          <input type="password" id="motdepasse" name="motdepasse" required>
        </p>
        <p>
          <!-- Liste déroulante : "value" est ce qui est enregistré dans la base -->
          <label for="role">Rôle</label><br>
          <select id="role" name="role" required>
            <option value="">Sélectionner un rôle</option>
            <option value="salarie">Salarié</option>
            <option value="admin">Administrateur</option>
          </select>
        </p>
        <p>
          <button type="submit">Ajouter le compte</button>
        </p>
      </form>
    </div>

    <p style="text-align: center;"><a class="lien-cadre" href="utilisateurs.php">Retour à la liste des comptes</a></p>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
