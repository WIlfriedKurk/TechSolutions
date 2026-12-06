<?php
/*
 * index.php : page d'accueil du site TechSolutions.
 * Elle présente l'entreprise, ses points forts et ses formules.
 */

// On charge les informations de l'entreprise ($creation, $telephone...), écrites une seule fois dans inc/infos.php
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <!-- Encodage des caractères : permet d'afficher correctement les accents -->
    <meta charset="utf-8">
    <!-- Texte affiché dans l'onglet du navigateur -->
    <title>Texte de l'onglet</title>
    <!-- Feuille de style commune à tout le site -->
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <!-- Fond de la page d'accueil (dégradé bleu défini dans .indexfond) -->
    <div class="indexfond">

      <!-- ===== Menu de navigation (le même sur toutes les pages) =====
           lien-actif = la page sur laquelle on se trouve (fond vert)
           lien-menu  = les autres pages -->
      <nav>
        <ul class="menu">
          <h1><li><img src="images/logo.png"></li></h1>
          <h1><li><a class="lien-actif" href="index.php">Accueil</a></li></h1>
          <h1><li><a class="lien-menu" href="services.php">Nos services</a></li></h1>
          <h1><li><a class="lien-menu" href="entreprise.php">L'entreprise</a></li></h1>
          <h1><li><a class="lien-menu" href="contact.php">Contact</a></li></h1>
          <h1><li><a class="lien-menu" href="actualite.php">Actualités</a></li></h1>
          <h1><li><a class="lien-menu" href="connexion.php">Espace salariés</a></li></h1>
          <h1><li><a class="lien-menu" href="client.php">Espace clients</a></li></h1>
        </ul>
      </nav>

      <!-- Slogan : l'année de création vient de la variable $creation -->
      <H1 style="text-align: center">Une équipe à votre service depuis <?php echo $creation; ?>.</H1>
      <H1>Bienvenue sur notre site</H1>

      <!-- Le nombre d'années d'expérience est calculé : année actuelle moins année de création -->
      <p>TechSolutions accompagne depuis <?php echo date("Y") - $creation; ?> ans les petites entreprises de la région de Brive dans la gestion de leur informatique : <strong>installation, maintenance, sauvegarde</strong> et <strong>assistance</strong>.</p>

      <H2>Pourquoi nous choisir ?</H2>
      <p>Une équipe locale, qui se déplace chez vous. Une réponse rapide en cas de panne. Des tarifs clairs, sans surprise.</p>

      <H2>Nos offres</H2>
      <p>La maintenance des postes de travail. L'installation et le suivi des réseaux. La sauvegarde des données. L'assistance aux utilisateurs par téléphone. Tout ce dont votre entreprise a besoin</p>

      <!-- ===== Tableau des formules ===== -->
      <H2>Nos formules</H2>
      <table border="1">
        <!-- Ligne d'en-tête : les titres des colonnes -->
        <tr class="gris">
          <th width=25px valign=top>Formule</th>
          <th valign=top>Ce qui est compris</th>
          <th valign=top>Tarif</th>
        </tr>
        <!-- Une ligne (tr) par formule, une case (td) par colonne -->
        <tr>
          <td valign=top>Essentiel</td>
          <td valign=top>Intervention a la demande</td>
          <td valign=top>60 euros de l'heure</td>
        </tr>
        <tr>
          <td valign=top>Sérénité</td>
          <td valign=top>Maintenance et sauvegarde</td>
          <td valign=top>150 euros par mois</td>
        </tr>
        <tr>
          <td valign=top>Premium</td>
          <td valign=top>Tout compris, assistance illimitée</td>
          <td valign=top>290 euros par mois</td>
        </tr>
      </table>

      <!-- Pied de page commun à tout le site (inc/pied.php) -->
      <?php include "inc/pied.php"; ?>
    </div>
  </body>
</html>
