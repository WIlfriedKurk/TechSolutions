<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}
if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}

include "inc/infos.php";
require "inc/bdd.php";

// Actions : marquer comme lu / supprimer (en POST uniquement)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
    $action = $_POST["action"] ?? "";

    if ($action === "lu") {
        $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ?")->execute([$id]);
    } elseif ($action === "supprimer" && isset($_POST["confirmation"])) {
        $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
    }
    header("Location: messages.php");
    exit;
}

$requete = $pdo->query("SELECT * FROM messages ORDER BY lu ASC, date_envoi DESC");
$messages = $requete->fetchAll();
$nonLus = count(array_filter($messages, function ($m) { return !$m["lu"]; }));
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : messages reçus</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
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
    <p>Total : <?php echo count($messages); ?> (dont <?php echo $nonLus; ?> non lu<?php echo $nonLus > 1 ? "s" : ""; ?>)</p>

    <?php if (empty($messages)) { ?>
      <p>Aucun message pour le moment.</p>
    <?php } ?>

    <?php foreach ($messages as $m) { ?>
      <div style="border:1px solid #999; padding:10px; margin-bottom:10px;">
        <p>
          <?php if (!$m["lu"]) { ?><strong>[NOUVEAU]</strong><?php } ?>
          <strong><?php echo htmlspecialchars($m["sujet"]); ?></strong>
        </p>
        <p>
          De : <?php echo htmlspecialchars($m["nom"]); ?>
          (<a href="mailto:<?php echo htmlspecialchars($m["email"]); ?>"><?php echo htmlspecialchars($m["email"]); ?></a>)
          — le <?php echo date("d/m/Y à H:i", strtotime($m["date_envoi"])); ?>
        </p>
        <p><?php echo nl2br(htmlspecialchars($m["message"])); ?></p>

        <?php if (!$m["lu"]) { ?>
          <form action="messages.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo (int) $m["id"]; ?>">
            <input type="hidden" name="action" value="lu">
            <button type="submit">Marquer comme lu</button>
          </form>
        <?php } ?>

        <form action="messages.php" method="post" style="display:inline;">
          <input type="hidden" name="id" value="<?php echo (int) $m["id"]; ?>">
          <input type="hidden" name="action" value="supprimer">
          <label>
            <input type="checkbox" name="confirmation" value="1" required> Je confirme
          </label>
          <button type="submit" class="bouton-supprimer">Supprimer</button>
        </form>
      </div>
    <?php } ?>

    <a href="utilisateurs.php">Gestion des utilisateurs</a> |
    <a href="espace.php">Retour à mon espace</a>
<?php include "inc/pied.php"; ?>

  </div>
  </body>
</html>