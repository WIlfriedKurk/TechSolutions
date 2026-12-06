<?php
/*
 * utilisateurs.php : gestion des comptes du personnel (réservée à l'administrateur).
 * Elle affiche tous les comptes dans un tableau, avec un bouton pour en supprimer.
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

// On lit tous les comptes, rangés par nom de famille
$requete = $pdo->query("SELECT id, prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$utilisateurs = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : gestion des utilisateurs</title>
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

    <h1>Gestion des utilisateurs</h1>
    <p>« Les comptes du personnel »</p>
    <!-- count() compte le nombre de lignes du tableau $utilisateurs -->
    <p>nombres de comptes : <?php echo count($utilisateurs); ?> </p>
    <a class="lien-cadre" href="ajouter.php">Ajouter un compte</a>

    <!-- ===== Tableau des comptes ===== -->
    <table>
      <tr>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Service</th>
        <th>Rôle</th>
        <th>Actions</th>
      </tr>
      <!-- Une ligne du tableau par compte ($u) -->
      <?php foreach ($utilisateurs as $u) { ?>
        <tr>
          <td><?php echo $u["prenom"]; ?></td>
          <td><?php echo $u["nom"]; ?></td>
          <td><?php echo $u["service"]; ?></td>
          <td><?php echo $u["role"]; ?></td>
          <td>
            <?php if ($u["role"] === "admin") { ?>
              <!-- Un compte administrateur ne peut pas être supprimé -->
              <em>Protégé</em>
            <?php } else { ?>
              <!-- Formulaire de suppression : envoie le numéro (id) du compte à supprimer.php
                   La case "Je confirme" est obligatoire (required) pour éviter les erreurs de clic -->
              <form action="supprimer.php" method="post">
                <input type="hidden" name="id" value="<?php echo (int) $u["id"]; ?>">
                <label>
                  <input type="checkbox" name="confirmation" value="1" required>
                  Je confirme
                </label>
                <button type="submit" class="bouton-supprimer">Supprimer</button>
              </form>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
    </table>
    <a class="lien-cadre" href="espace.php">Retour à mon espace</a>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
    </div>
  </body>
</html>
