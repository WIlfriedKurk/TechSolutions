<?php
session_start();

// Page réservée aux clients connectés
if (!isset($_SESSION["client_id"])) {
    header("Location: client.php");
    exit;
}

include "inc/infos.php";
require "inc/bdd.php";

$id = $_SESSION["client_id"];
$erreurs = [];
$enregistre = false;

// Quand le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $prenom     = trim($_POST["prenom"]);
    $nom        = trim($_POST["nom"]);
    $entreprise = trim($_POST["entreprise"]);
    $email      = trim($_POST["email"]);
    $telephone  = trim($_POST["telephone"]);
    $adresse    = trim($_POST["adresse"]);
    $nouveauMdp = $_POST["nouveau_mdp"];

    if ($prenom === "" || $nom === "" || $entreprise === "") {
        $erreurs[] = "Le prénom, le nom et l'entreprise sont obligatoires.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($nouveauMdp !== "" && strlen($nouveauMdp) < 8) {
        $erreurs[] = "Le nouveau mot de passe doit faire au moins 8 caractères.";
    }

    if (empty($erreurs)) {
        $requete = $pdo->prepare("UPDATE clients SET prenom = ?, nom = ?, entreprise = ?, email = ?, telephone = ?, adresse = ? WHERE id = ?");
        $requete->execute([$prenom, $nom, $entreprise, $email, $telephone, $adresse, $id]);

        // Le mot de passe n'est changé que si le champ a été rempli
        if ($nouveauMdp !== "") {
            $requete = $pdo->prepare("UPDATE clients SET mot_de_passe = ? WHERE id = ?");
            $requete->execute([password_hash($nouveauMdp, PASSWORD_DEFAULT), $id]);
        }
        $enregistre = true;
    }
}

// Lire les informations à jour pour remplir le formulaire
$requete = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$requete->execute([$id]);
$client = $requete->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : mes informations</title>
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

    <h1>Mes informations</h1>
    <div class="connexionfond">
      <h3 style="text-align: center;">Modifier mes informations</h3>

      <?php if ($enregistre) { ?>
        <p>Vos informations ont bien été enregistrées.</p>
      <?php } ?>
      <?php foreach ($erreurs as $erreur) { ?>
        <p class="erreur"><?php echo htmlspecialchars($erreur); ?></p>
      <?php } ?>

      <form action="modifier-client.php" method="post" class="formulaire">
        <p>
          <label for="prenom">Prénom</label><br>
          <input type="text" id="prenom" name="prenom" maxlength="50" required value="<?php echo htmlspecialchars($client["prenom"]); ?>">
        </p>
        <p>
          <label for="nom">Nom</label><br>
          <input type="text" id="nom" name="nom" maxlength="50" required value="<?php echo htmlspecialchars($client["nom"]); ?>">
        </p>
        <p>
          <label for="entreprise">Entreprise</label><br>
          <input type="text" id="entreprise" name="entreprise" maxlength="100" required value="<?php echo htmlspecialchars($client["entreprise"]); ?>">
        </p>
        <p>
          <label for="email">E-mail</label><br>
          <input type="email" id="email" name="email" maxlength="150" required value="<?php echo htmlspecialchars($client["email"]); ?>">
        </p>
        <p>
          <label for="telephone">Téléphone</label><br>
          <input type="text" id="telephone" name="telephone" maxlength="20" value="<?php echo htmlspecialchars($client["telephone"]); ?>">
        </p>
        <p>
          <label for="adresse">Adresse</label><br>
          <input type="text" id="adresse" name="adresse" maxlength="255" value="<?php echo htmlspecialchars($client["adresse"]); ?>">
        </p>
        <p>
          <label for="nouveau_mdp">Nouveau mot de passe (laisser vide pour ne pas le changer)</label><br>
          <input type="password" id="nouveau_mdp" name="nouveau_mdp">
        </p>
        <p>
          <button type="submit">Enregistrer</button>
        </p>
      </form>
    </div>
    <p style="text-align: center;"><a href="espace-client.php">Retour à mon espace</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
