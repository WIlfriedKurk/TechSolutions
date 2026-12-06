<?php
session_start();

// Page réservée aux clients connectés
if (!isset($_SESSION["client_id"])) {
    header("Location: client.php");
    exit;
}

include "inc/infos.php";
require "inc/bdd.php";

$erreurs = [];
$envoye = false;

// Quand le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sujet   = trim($_POST["sujet"]);
    $message = trim($_POST["message"]);

    if ($sujet === "" || mb_strlen($sujet) > 150) {
        $erreurs[] = "Veuillez saisir un sujet (150 caractères maximum).";
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 3000) {
        $erreurs[] = "Le message doit contenir entre 10 et 3000 caractères.";
    }

    if (empty($erreurs)) {
        // Le nom et l'e-mail sont pris dans le compte du client
        $requete = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
        $requete->execute([$_SESSION["client_id"]]);
        $client = $requete->fetch();

        // Le message arrive dans "Voir les messages reçus" côté salariés
        $requete = $pdo->prepare("INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)");
        $requete->execute([
            "[Client] " . $client["prenom"] . " " . $client["nom"] . " - " . $client["entreprise"],
            $client["email"],
            $sujet,
            $message
        ]);
        $envoye = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : nous contacter</title>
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
    <h1><li><a class="lien-actif" href="client.php">Espace clients</a></li></h1>
  </ul>
</nav>

    <h1>Contacter TechSolutions</h1>
    <div class="connexionfond">
      <h3 style="text-align: center;">Envoyer un message</h3>

      <?php if ($envoye) { ?>
        <p>Merci ! Votre message a bien été envoyé.</p>
      <?php } ?>
      <?php foreach ($erreurs as $erreur) { ?>
        <p class="erreur"><?php echo htmlspecialchars($erreur); ?></p>
      <?php } ?>

      <form action="contact-client.php" method="post" class="formulaire">
        <p>
          <label for="sujet">Sujet</label><br>
          <input type="text" id="sujet" name="sujet" maxlength="150" required>
        </p>
        <p>
          <label for="message">Message</label><br>
          <textarea id="message" name="message" rows="6" cols="35" maxlength="3000" required></textarea>
        </p>
        <p>
          <button type="submit">Envoyer</button>
        </p>
      </form>
    </div>
    <p style="text-align: center;"><a href="espace-client.php">Retour à mon espace</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
