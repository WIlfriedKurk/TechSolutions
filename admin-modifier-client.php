<?php
/*
 * admin-modifier-client.php : l'administrateur modifie le compte d'un client.
 * Le numéro du client arrive dans l'adresse de la page (ex. admin-modifier-client.php?id=3).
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

// Le numéro du client à modifier, lu dans l'adresse de la page ($_GET)
$id = $_GET["id"];

// Message de confirmation à afficher (vide au départ)
$message = "";

// ===== Quand le formulaire est envoyé =====
// Double sécurité : la case "Je confirme" est obligatoire dans le formulaire (required)
// et on revérifie ici qu'elle a bien été cochée avant de modifier quoi que ce soit
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["confirmation"])) {
    // 1. Récupérer ce que l'administrateur a tapé dans le formulaire
    $prenom     = $_POST["prenom"];
    $nom        = $_POST["nom"];
    $entreprise = $_POST["entreprise"];
    $email      = $_POST["email"];
    $telephone  = $_POST["telephone"];
    $adresse    = $_POST["adresse"];
    $motdepasse = $_POST["motdepasse"];

    // 2. On met à jour la ligne de ce client dans la base
    $requete = $pdo->prepare("UPDATE clients SET prenom = ?, nom = ?, entreprise = ?, email = ?, telephone = ?, adresse = ? WHERE id = ?");
    $requete->execute([$prenom, $nom, $entreprise, $email, $telephone, $adresse, $id]);

    // 3. Le mot de passe n'est changé que si le champ a été rempli
    if ($motdepasse != "") {
        $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
        $requete = $pdo->prepare("UPDATE clients SET mot_de_passe = ? WHERE id = ?");
        $requete->execute([$empreinte, $id]);
    }

    $message = "Le compte client a bien été modifié.";
}

// Lire les informations à jour du client pour remplir le formulaire
$requete = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$requete->execute([$id]);
$client = $requete->fetch();

// Si aucun client n'a ce numéro, on revient à la liste
if (!$client) {
    header("Location: clients.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : modifier un client</title>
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

    <h1>Modifier un client</h1>

    <!-- ===== Formulaire de modification (cadre bleu .connexionfond) ===== -->
    <div class="connexionfond">
      <h3 style="text-align: center;">Compte de <?php echo $client["prenom"] . " " . $client["nom"]; ?></h3>

      <!-- Message de confirmation, affiché seulement après un enregistrement -->
      <?php if ($message != "") { ?>
        <p><?php echo $message; ?></p>
      <?php } ?>

      <!-- Le formulaire se renvoie à la même page, avec le même numéro de client dans l'adresse -->
      <form action="admin-modifier-client.php?id=<?php echo $client["id"]; ?>" method="post" class="formulaire">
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
          <!-- Case à cocher obligatoire avant d'enregistrer -->
          <label>
            <input type="checkbox" name="confirmation" value="1" required>
            Je confirme
          </label>
        </p>
        <p>
          <button type="submit">Enregistrer</button>
        </p>
      </form>
    </div>
    <p style="text-align: center;"><a class="lien-cadre" href="clients.php">Retour à la liste des clients</a></p>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
