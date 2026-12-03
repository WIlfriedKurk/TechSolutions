<?php include "inc/infos.php"; ?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>Texte de l'onglet</title>
     <link rel="stylesheet" href="css/style.css">
   </head>
   <body>
    <div class="lineaire-simple">
      <nav>
      <ul class="menu";>
      <h1><li><img src="images/logo.png"></li></h1>
      <h1><li><a class="lien-actif" href="index.php">Accueil</a></li></h1>
      <h1><li><a class="lien-menu" href="services.php">Nos services</a></li></h1>
      <h1><li><a class="lien-menu" href="entreprise.php">L'entreprise</a></li></h1>
      <h1><li><a class="lien-menu" href="contact.php">Contact</a></li></h1>
      <h1><li><a class="lien-menu" href="actualite.php">Actualités</a></li></h1>
      <h1><li><a class="lien-menu" href="connexion.php">Espace salariés</a></li></h1>
    </ul>
  </nav>

<div id="toto">
        <H2 style="text-align: center">Une équipe à votre service depuis <?php echo $creation; ?>.</H2>
  <H1>Bienvenue sur notre site</H1>

  <p>TechSolutions accompagne les petites entreprises de la région de Brive dans la gestion de leur informatique : <strong>installation, maintenance, sauvegarde</strong> et <strong>assistance</strong>.</p>
  <p> Soit <?php echo date("Y") - $creation; ?> ans d'expérience au service des entreprises de la région.</p>
  <H3>Pourquoi nous choisir ?</H3>
  <p>Une équipe locale, qui se déplace chez vous. Une réponse rapide en cas de panne. Des tarifs clairs, sans surprise.</p>
  <H3>Nos services</H3>
  <p>Tout ce dont votre entreprise a besoin</p>
  <H3>Ce que nous faisons</H3>
  <p>La maintenance des postes de travail. L'installation et le suivi des réseaux. La sauvegarde des données. L'assistance aux utilisateurs par téléphone.</p>
  <H3>Nos formules</H3>
  <table border="1">
          <tr class="gris"> <th width=200px valign=top>Formule</th>
          <th width=200px valign=top>Ce qui est compris</th>
          <th width=200px valign=top>Tarif</th>
      </tr>
      <tr><td width="200px" valign=top>Essentiel</td>
          <td width="200px" valign=top>Intervention a la demande</td>
          <td width="200px" valign=top>60 euros de l'heure</td>
          </tr>
          <tr><td width="200px" valign=top>Sérénité</td>
          <td width="200px" valign=top>Maintenance et sauvegarde</td>
          <td width="200px" valign=top>150 euros par mois</td>
          </tr>
          <tr><td width="200px" valign=top>Premium</td>
          <td width="200px" valign=top>Tout compris,assistance illimitée</td>
          <td width="200px" valign=top>290 euros par mois</td>
          </tr> 
  </table>
  <?php include "inc/pied.php"; ?>
</div>
</body>
</html>
