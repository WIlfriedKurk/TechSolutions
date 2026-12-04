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

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>« TechSolutions : Ajouter un compte »</title>
     <link rel="stylesheet" href="css/style.css">
   </head>
   <body>
    <nav>
     <ul class="menu";>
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
    <form action="ajouter-traitement.php" method="post" class="formulaire">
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
            <label for="role">Rôle</label><br>
            <select id="role" name="role" required>
                <option value="">Sélectionner un rôle</option>
                <option value="salarié">Salarié</option>
                <option value="admin">Administrateur</option>
            </select>
        </p>
        <p>
            <button type="submit">Ajouter le compte</button>
        </p>
    </form>
    <button type="submit">Créer le compte</button>
    <p>
    </p>
    <a href="utilisateurs.php">Retour à la liste des comptes</a>
    <?php include "inc/pied.php"; ?>
  </body>
</html>