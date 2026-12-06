<?php
/*
 * clients.php : liste des comptes clients (réservée à l'administrateur).
 * Chaque client a un lien "Modifier" (admin-modifier-client.php)
 * et un bouton "Supprimer" avec la case "Je confirme" (supprimer-client.php).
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

// On lit tous les clients, rangés par nom de famille
$requete = $pdo->query("SELECT * FROM clients ORDER BY nom");
$clients = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : gestion des clients</title>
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
        <h1><li><a class="lien-actif" href="connexion.php">Espace salariés</a></li></h1>
        <h1><li><a class="lien-menu" href="client.php">Espace clients</a></li></h1>
      </ul>
    </nav>

    <h1>Gestion des clients</h1>
    <!-- count() compte le nombre de clients -->
    <p>Nombre de clients : <?php echo count($clients); ?></p>

    <!-- ===== Tableau des clients ===== -->
    <table>
      <tr>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Entreprise</th>
        <th>E-mail</th>
        <th>Téléphone</th>
        <th>Actions</th>
      </tr>
      <!-- Une ligne du tableau par client ($c) -->
      <?php foreach ($clients as $c) { ?>
        <tr>
          <td><?php echo $c["prenom"]; ?></td>
          <td><?php echo $c["nom"]; ?></td>
          <td><?php echo $c["entreprise"]; ?></td>
          <td><?php echo $c["email"]; ?></td>
          <td><?php echo $c["telephone"]; ?></td>
          <td>
            <!-- Le numéro du client est passé dans l'adresse du lien (?id=...) -->
            <a class="lien-cadre" href="admin-modifier-client.php?id=<?php echo $c["id"]; ?>">Modifier</a>

            <!-- Formulaire de suppression : envoie le numéro (id) du client à supprimer-client.php
                 La case "Je confirme" est obligatoire (required) pour éviter les erreurs de clic -->
            <form action="supprimer-client.php" method="post">
              <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
              <label>
                <input type="checkbox" name="confirmation" value="1" required>
                Je confirme
              </label>
              <button type="submit" class="bouton-supprimer">Supprimer</button>
            </form>
          </td>
        </tr>
      <?php } ?>
    </table>

    <p><a class="lien-cadre" href="espace.php">Retour à mon espace</a></p>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
