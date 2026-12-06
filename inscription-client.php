<?php
/*
 * inscription-client.php : création d'un compte client.
 * Le compte est enregistré dans la table "clients" et le client est directement connecté.
 */

session_start();

// Un client déjà connecté va directement dans son espace
if (isset($_SESSION["client_id"])) {
    header("Location: espace-client.php");
    exit;
}
// Un salarié connecté ne peut pas créer de compte client : client.php lui explique pourquoi
if (isset($_SESSION["id"])) {
    header("Location: client.php");
    exit;
}

// Informations de l'entreprise et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";

// Message d'erreur à afficher (vide au départ)
$erreur = "";

// ===== Quand le formulaire est envoyé =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Récupérer ce que la personne a tapé dans le formulaire
    $identifiant  = $_POST["identifiant"];
    $motdepasse   = $_POST["motdepasse"];
    $confirmation = $_POST["confirmation"];
    $prenom       = $_POST["prenom"];
    $nom          = $_POST["nom"];
    $entreprise   = $_POST["entreprise"];
    $email        = $_POST["email"];
    $telephone    = $_POST["telephone"];
    $adresse      = $_POST["adresse"];

    // 2. Cet identifiant est-il déjà pris ?
    $requete = $pdo->prepare("SELECT id FROM clients WHERE identifiant = ?");
    $requete->execute([$identifiant]);
    $existant = $requete->fetch();

    // 3. On vérifie, puis on crée le compte
    if ($motdepasse != $confirmation) {
        $erreur = "Les deux mots de passe ne sont pas identiques.";
    } elseif ($existant) {
        $erreur = "Cet identifiant est déjà utilisé.";
    } else {
        // On range le compte, avec l'empreinte du mot de passe
        $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
        $requete = $pdo->prepare("INSERT INTO clients (identifiant, mot_de_passe, prenom, nom, entreprise, email, telephone, adresse) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $requete->execute([$identifiant, $empreinte, $prenom, $nom, $entreprise, $email, $telephone, $adresse]);

        // On connecte directement le client : lastInsertId() donne le numéro du compte créé
        $_SESSION["client_id"] = $pdo->lastInsertId();
        header("Location: espace-client.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : créer un compte client</title>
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

    <h1>Créer un compte client</h1>

    <!-- ===== Formulaire d'inscription (cadre bleu .connexionfond) ===== -->
    <div class="connexionfond">
      <h3 style="text-align: center;">Vos informations</h3>

      <!-- Message d'erreur, affiché seulement s'il y en a un -->
      <?php if ($erreur != "") { ?>
        <p class="erreur"><?php echo $erreur; ?></p>
      <?php } ?>

      <!-- Le formulaire se renvoie à lui-même (action="inscription-client.php") -->
      <form action="inscription-client.php" method="post" class="formulaire">
        <p>
          <label for="identifiant">Identifiant</label><br>
          <input type="text" id="identifiant" name="identifiant" required>
        </p>
        <p>
          <label for="motdepasse">Mot de passe</label><br>
          <input type="password" id="motdepasse" name="motdepasse" required>
        </p>
        <p>
          <label for="confirmation">Confirmer le mot de passe</label><br>
          <input type="password" id="confirmation" name="confirmation" required>
        </p>
        <p>
          <label for="prenom">Prénom</label><br>
          <input type="text" id="prenom" name="prenom" required>
        </p>
        <p>
          <label for="nom">Nom</label><br>
          <input type="text" id="nom" name="nom" required>
        </p>
        <p>
          <label for="entreprise">Entreprise</label><br>
          <input type="text" id="entreprise" name="entreprise" required>
        </p>
        <p>
          <label for="email">E-mail</label><br>
          <input type="email" id="email" name="email" required>
        </p>
        <p>
          <label for="telephone">Téléphone</label><br>
          <input type="text" id="telephone" name="telephone">
        </p>
        <p>
          <label for="adresse">Adresse</label><br>
          <input type="text" id="adresse" name="adresse">
        </p>
        <p>
          <button type="submit">Créer mon compte</button>
        </p>
      </form>
    </div>
    <p style="text-align: center;">Déjà client ? <a class="lien-cadre" href="client.php">Se connecter</a></p>

    <!-- Pied de page commun à tout le site -->
    <?php include "inc/pied.php"; ?>
  </body>
</html>
