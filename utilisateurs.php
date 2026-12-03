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

$requete = $pdo->query("SELECT id, prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$utilisateurs = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>« TechSolutions : gestion des utilisateurs »</title>
     <link rel="stylesheet" href="css/style.css">
   </head>
   <body>
  <div class="lineaire-simple">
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
<h1>Gestion des utilisateurs</h1>
<p>« Les comptes du personnel »</p>
<p>nombres de comptes : <?php echo count($utilisateurs); ?> </p>
<a href="ajouter.php">Ajouter un compte</a>
<table>
      <tr>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Service</th>
        <th>Rôle</th>
        <th>Actions</th>
      </tr>
      <?php foreach ($utilisateurs as $u) { ?>
      <tr>
        <td><?php echo $u["prenom"]; ?></td>
        <td><?php echo $u["nom"]; ?></td>
        <td><?php echo $u["service"]; ?></td>
        <td><?php echo $u["role"]; ?></td>
        <td>
<?php if ($u["role"] === "admin") { ?>
            <em>Protégé</em>
          <?php } else { ?>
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
    <a href="espace.php">Retour à mon espace</a>
<?php include "inc/pied.php"; ?>
</div>
</body>
</html>