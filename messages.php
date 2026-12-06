<?php
/*
 * messages.php : liste des messages reçus par le formulaire de contact (réservée à l'administrateur).
 * L'administrateur peut supprimer un message.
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

// ===== Action : supprimer un message (en POST uniquement) =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // (int) transforme l'id en nombre entier ; ?? 0 : si l'id manque, on prend 0
    $id = (int) ($_POST["id"] ?? 0);

    // Suppression, seulement si la case "Je confirme" est cochée
    if (isset($_POST["confirmation"])) {
        $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
    }
    // On recharge la page pour afficher la liste à jour
    header("Location: messages.php");
    exit;
}

// ===== Lecture des messages, du plus récent au plus ancien (date_envoi DESC) =====
$requete = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC");
$messages = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : messages reçus</title>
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

    <h1>Messages reçus</h1>
    <!-- Nombre total de messages -->
    <p>Total : <?php echo count($messages); ?></p>

    <?php if (empty($messages)) { ?>
      <p>Aucun message pour le moment.</p>
    <?php } ?>

    <!-- ===== Un cadre par message ($m) ===== -->
    <?php foreach ($messages as $m) { ?>
      <div style="border:1px solid #999; padding:10px; margin-bottom:10px;">
        <!-- Sujet du message -->
        <p>
          <strong><?php echo htmlspecialchars($m["sujet"]); ?></strong>
        </p>
        <!-- Expéditeur, e-mail cliquable (mailto:) et date au format jour/mois/année -->
        <p>
          De : <?php echo htmlspecialchars($m["nom"]); ?>
          (<a href="mailto:<?php echo htmlspecialchars($m["email"]); ?>"><?php echo htmlspecialchars($m["email"]); ?></a>)
          — le <?php echo date("d/m/Y à H:i", strtotime($m["date_envoi"])); ?>
        </p>
        <!-- Texte du message ; nl2br() garde les retours à la ligne -->
        <p><?php echo nl2br(htmlspecialchars($m["message"])); ?></p>

        <!-- Bouton "Supprimer", avec case de confirmation obligatoire -->
        <form action="messages.php" method="post" style="display:inline;">
          <input type="hidden" name="id" value="<?php echo (int) $m["id"]; ?>">
          <label>
            <input type="checkbox" name="confirmation" value="1" required> Je confirme
          </label>
          <button type="submit" class="bouton-supprimer">Supprimer</button>
        </form>
      </div>
    <?php } ?>

    <a class="lien-cadre" href="utilisateurs.php">Gestion des utilisateurs</a> |
    <a class="lien-cadre" href="espace.php">Retour à mon espace</a>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>

    </div>
  </body>
</html>
