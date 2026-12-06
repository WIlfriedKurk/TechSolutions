<?php
/*
 * modifier-client.php : le client connecté modifie ses informations (et, s'il le veut, son mot de passe).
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
$message = "";

// ===== Quand le formulaire est envoyé =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Récupérer ce que le client a tapé dans le formulaire
    $prenom     = $_POST["prenom"];
    $nom        = $_POST["nom"];
    $entreprise = $_POST["entreprise"];
    $email      = $_POST["email"];
    $telephone  = $_POST["telephone"];
    $adresse    = $_POST["adresse"];
    $motdepasse = $_POST["motdepasse"];

    // 2. On met à jour la ligne du client dans la base (WHERE id = son numéro)
    $requete = $pdo->prepare("UPDATE clients SET prenom = ?, nom = ?, entreprise = ?, email = ?, telephone = ?, adresse = ? WHERE id = ?");
    $requete->execute([$prenom, $nom, $entreprise, $email, $telephone, $adresse, $_SESSION["client_id"]]);

    // 3. Le mot de passe n'est changé que si le champ a été rempli
    if ($motdepasse != "") {
        $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
        $requete = $pdo->prepare("UPDATE clients SET mot_de_passe = ? WHERE id = ?");
        $requete->execute([$empreinte, $_SESSION["client_id"]]);
    }

    $message = "Vos informations ont bien été enregistrées.";
}

// Lire les informations à jour du client pour remplir le formulaire
$requete = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$requete->execute([$_SESSION["client_id"]]);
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

    <h1>Mes informations</h1>

    <!-- ===== Formulaire de modification (cadre bleu .connexionfond) ===== -->
    <div class="connexionfond">
      <h3 style="text-align: center;">Modifier mes informations</h3>

      <!-- Message de confirmation, affiché seulement après un enregistrement -->
      <?php if ($message != "") { ?>
        <p><?php echo $message; ?></p>
      <?php } ?>

      <!-- Les champs sont déjà remplis avec les informations actuelles du client (value="...") -->
      <form action="modifier-client.php" method="post" class="formulaire">
        <p>
          <label for="prenom">Prénom</label><br>
          <input type="text" id="prenom" name="prenom" required value="<?php echo $client["prenom"]; ?>">
        </p>
        <p>
          <label for="nom">Nom</label><br>
          <input type="text" id="nom" name="nom" required value="<?php echo $client["nom"]; ?>">
        </p>
        <p>
          <label for="entreprise">Entreprise</label><br>
          <input type="text" id="entreprise" name="entreprise" required value="<?php echo $client["entreprise"]; ?>">
        </p>
        <p>
          <label for="email">E-mail</label><br>
          <input type="email" id="email" name="email" required value="<?php echo $client["email"]; ?>">
        </p>
        <p>
          <label for="telephone">Téléphone</label><br>
          <input type="text" id="telephone" name="telephone" value="<?php echo $client["telephone"]; ?>">
        </p>
        <p>
          <label for="adresse">Adresse</label><br>
          <input type="text" id="adresse" name="adresse" value="<?php echo $client["adresse"]; ?>">
        </p>
        <p>
          <label for="motdepasse">Nouveau mot de passe (laisser vide pour ne pas le changer)</label><br>
          <input type="password" id="motdepasse" name="motdepasse">
        </p>
        <p>
          <button type="submit">Enregistrer</button>
        </p>
      </form>
    </div>
    <p style="text-align: center;"><a class="lien-cadre" href="espace-client.php">Retour à mon espace</a></p>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
