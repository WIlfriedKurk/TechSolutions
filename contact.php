<?php
/*
 * contact.php : page "Contact".
 * Elle affiche les coordonnées et les horaires, puis un formulaire pour écrire à l'entreprise.
 * Les messages envoyés sont enregistrés dans la table "messages" de la base de données.
 */

// Informations de l'entreprise ($telephone, $adresse...) et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";

// Valeurs de départ, avant tout envoi du formulaire
$erreurs = [];      // liste des messages d'erreur à afficher
$succes = false;    // passe à true quand le message est bien enregistré
$nom = $email = $sujet = $message = "";   // champs vides au départ

// ===== Traitement du formulaire (seulement quand il vient d'être envoyé) =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // On récupère les champs ; trim() enlève les espaces au début et à la fin
    // ?? "" : si le champ n'existe pas, on prend un texte vide
    $nom     = trim($_POST["nom"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $sujet   = trim($_POST["sujet"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Champ piège pour les robots (caché en CSS)
    // Un humain ne le voit pas et le laisse vide : s'il est rempli, c'est un robot, on arrête tout
    if (!empty($_POST["site_web"])) {
        exit;
    }

    // Vérifications : chaque problème ajoute un message dans $erreurs
    if ($nom === "" || mb_strlen($nom) > 100) {
        $erreurs[] = "Veuillez saisir votre nom (100 caractères maximum).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($sujet === "" || mb_strlen($sujet) > 150) {
        $erreurs[] = "Veuillez saisir un sujet (150 caractères maximum).";
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 3000) {
        $erreurs[] = "Le message doit contenir entre 10 et 3000 caractères.";
    }

    // Aucune erreur : on enregistre le message dans la base
    // (requête préparée : les ? sont remplacés par les valeurs, sans risque d'injection SQL)
    if (empty($erreurs)) {
        $insertion = $pdo->prepare(
            "INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)"
        );
        $insertion->execute([$nom, $email, $sujet, $message]);
        $succes = true;
        // On vide les champs pour que le formulaire réapparaisse vide
        $nom = $email = $sujet = $message = "";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : contact</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Cache le champ piège anti-robots -->
    <style>.piege { display: none; }</style>
  </head>
  <body>
    <!-- Fond de la page (dégradé bleu défini dans .contactfond) -->
    <div class="contactfond">

      <!-- ===== Menu de navigation : "Contact" est la page active ===== -->
      <nav>
        <ul class="menu">
          <h1><li><img src="images/logo.png"></li></h1>
          <h1><li><a class="lien-menu" href="index.php">Accueil</a></li></h1>
          <h1><li><a class="lien-menu" href="services.php">Nos services</a></li></h1>
          <h1><li><a class="lien-menu" href="entreprise.php">L'entreprise</a></li></h1>
          <h1><li><a class="lien-actif" href="contact.php">Contact</a></li></h1>
          <h1><li><a class="lien-menu" href="actualite.php">Actualités</a></li></h1>
          <h1><li><a class="lien-menu" href="connexion.php">Espace salariés</a></li></h1>
          <h1><li><a class="lien-menu" href="client.php">Espace clients</a></li></h1>
        </ul>
      </nav>

      <!-- ===== Coordonnées (viennent de inc/infos.php) ===== -->
      <h1>Une question ? Appelez-nous</h1>
      <p>Nos coordonnées</p>
      <p><strong>Téléphone :</strong> <?php echo $telephone; ?></p>
      <p><strong>Adresse :</strong> <?php echo $adresse; ?></p>

      <!-- ===== Horaires d'ouverture ===== -->
      <p>Nos horaires</p>
      <table border="1">
        <tr>
          <th width="200px" valign="top">Jours</th>
          <th width="200px" valign="top">Horaires</th>
        </tr>
        <tr>
          <td valign="top">Du Lundi au Vendredi</td>
          <td valign="top">8h30 - 18h00</td>
        </tr>
        <tr>
          <td valign="top">Samedi</td>
          <td valign="top">9h00 - 12h00</td>
        </tr>
      </table>
      <p>
      </p>

      <!-- ===== Formulaire de contact (dans le cadre bleu .connexionfond) ===== -->
      <div class="connexionfond">
        <h2>Une question ? Ecrivez-nous !</h2>

        <!-- Message de confirmation, affiché seulement si l'envoi a réussi -->
        <?php if ($succes) { ?>
          <p><strong>Merci ! Votre message a bien été envoyé.</strong></p>
        <?php } ?>

        <!-- Une ligne rouge par erreur trouvée -->
        <?php foreach ($erreurs as $erreur) { ?>
          <p style="color:red;"><?php echo htmlspecialchars($erreur); ?></p>
        <?php } ?>

        <!-- Le formulaire se renvoie à lui-même (action="contact.php") en méthode POST.
             En cas d'erreur, value="..." remet ce que la personne avait déjà tapé. -->
        <form action="contact.php" method="post">
          <p>
            <label>Nom<br>
              <input type="text" name="nom" maxlength="100" required
                     value="<?php echo htmlspecialchars($nom); ?>">
            </label>
          </p>
          <p>
            <label>E-mail<br>
              <input type="email" name="email" maxlength="150" required
                     value="<?php echo htmlspecialchars($email); ?>">
            </label>
          </p>
          <p>
            <label>Sujet<br>
              <input type="text" name="sujet" maxlength="150" required
                     value="<?php echo htmlspecialchars($sujet); ?>">
            </label>
          </p>
          <p>
            <label>Message<br>
              <textarea name="message" rows="6" cols="40" maxlength="3000" required><?php echo htmlspecialchars($message); ?></textarea>
            </label>
          </p>
          <!-- Champ piège anti-robots, invisible pour les humains -->
          <div class="piege">
            <input type="text" name="site_web" tabindex="-1" autocomplete="off">
          </div>
          <button type="submit">Envoyer</button>
        </form>
      </div>

      <!-- Pied de page commun, en dehors du cadre du formulaire -->
      <?php include "inc/pied.php"; ?>
    </div>
  </body>
</html>
