<?php
/*
 * contact-client.php : le client connecté envoie un message à TechSolutions.
 * Son nom et son e-mail sont pris dans son compte : il n'a qu'à écrire le sujet et le message.
 * Le message arrive dans "Voir les messages reçus" côté salariés (table "messages").
 */

session_start();

// Page réservée aux clients connectés
if (!isset($_SESSION["client_id"])) {
    header("Location: client.php");
    exit;
}

// Informations de l'entreprise et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";

// Message de confirmation à afficher (vide au départ)
$confirmation = "";

// ===== Quand le formulaire est envoyé =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Récupérer ce que le client a tapé dans le formulaire
    $sujet   = $_POST["sujet"];
    $message = $_POST["message"];

    // 2. Lire le compte du client pour avoir son nom et son e-mail
    $requete = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $requete->execute([$_SESSION["client_id"]]);
    $client = $requete->fetch();

    // 3. Enregistrer le message ; "[Client]" devant le nom permet de reconnaître les messages des clients
    $nom = "[Client] " . $client["prenom"] . " " . $client["nom"] . " - " . $client["entreprise"];
    $requete = $pdo->prepare("INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)");
    $requete->execute([$nom, $client["email"], $sujet, $message]);

    $confirmation = "Merci ! Votre message a bien été envoyé.";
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

    <h1>Contacter TechSolutions</h1>

    <!-- ===== Formulaire de message (cadre bleu .connexionfond) ===== -->
    <div class="connexionfond">
      <h3 style="text-align: center;">Envoyer un message</h3>

      <!-- Message de confirmation, affiché seulement après l'envoi -->
      <?php if ($confirmation != "") { ?>
        <p><?php echo $confirmation; ?></p>
      <?php } ?>

      <form action="contact-client.php" method="post" class="formulaire">
        <p>
          <label for="sujet">Sujet</label><br>
          <input type="text" id="sujet" name="sujet" required>
        </p>
        <p>
          <label for="message">Message</label><br>
          <textarea id="message" name="message" rows="6" cols="35" required></textarea>
        </p>
        <p>
          <button type="submit">Envoyer</button>
        </p>
      </form>
    </div>
    <p style="text-align: center;"><a class="lien-cadre" href="espace-client.php">Retour à mon espace</a></p>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
