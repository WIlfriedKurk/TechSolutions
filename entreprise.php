<?php
/*
 * entreprise.php : page "L'entreprise".
 * Elle raconte l'histoire de TechSolutions et affiche la liste de l'équipe,
 * lue directement dans la base de données.
 */

// Informations de l'entreprise ($entreprise, $ville, $creation...) et connexion à la base
include "inc/infos.php";
require "inc/bdd.php";

// On lit tous les salariés dans la table "utilisateurs", rangés par nom de famille
$requete = $pdo->query("SELECT prenom, nom, service, role FROM utilisateurs ORDER BY nom");
// fetchAll() renvoie un tableau : une ligne par salarié
$equipe = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : l'entreprise</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <!-- Fond de la page (gris clair défini dans .entreprisefond) -->
    <div class="entreprisefond">

      <!-- ===== Menu de navigation : "L'entreprise" est la page active ===== -->
      <nav>
        <ul class="menu">
          <h1><li><img src="images/logo.png"></li></h1>
          <h1><li><a class="lien-menu" href="index.php">Accueil</a></li></h1>
          <h1><li><a class="lien-menu" href="services.php">Nos services</a></li></h1>
          <h1><li><a class="lien-actif" href="entreprise.php">L'entreprise</a></li></h1>
          <h1><li><a class="lien-menu" href="contact.php">Contact</a></li></h1>
          <h1><li><a class="lien-menu" href="actualite.php">Actualités</a></li></h1>
          <h1><li><a class="lien-menu" href="connexion.php">Espace salariés</a></li></h1>
          <h1><li><a class="lien-menu" href="client.php">Espace clients</a></li></h1>
        </ul>
      </nav>

      <!-- Contenu centré de la page (styles .page-entreprise dans style.css) -->
      <div class="page-entreprise">
        <h1>L'entreprise</h1>
        <p class="sous-titre">Une équipe à votre service depuis <?php echo $creation; ?></p>
        <!-- Années d'expérience = année actuelle - année de création -->
        <p>Soit <?php echo date("Y") - $creation; ?> ans d'expérience au service des entreprises de la région.</p>

        <h2>Notre histoire</h2>
        <p><?php echo $entreprise; ?> a été créée à <?php echo $ville; ?> par deux techniciens. Aujourd'hui, l'entreprise compte une trentaine de salariés et s'occupe de plus de cent clients.</p>

        <!-- ===== Liste de l'équipe =====
             La boucle foreach passe sur chaque salarié ($u) et affiche une ligne "Prénom Nom, Service". -->
        <h2>Notre équipe</h2>
        <ul class="equipe">
          <?php foreach ($equipe as $u) { ?>
            <li><?php echo $u["prenom"]; ?> <?php echo $u["nom"]; ?>, <?php echo $u["service"]; ?></li>
          <?php } ?>
        </ul>

        <!-- Pied de page commun à tout le site -->
        <?php include "inc/pied.php"; ?>
      </div>
    </div>
  </body>
</html>
