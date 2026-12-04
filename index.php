<?php include "inc/infos.php"; ?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>Texte de l'onglet</title>
     <link rel="stylesheet" href="css/style.css">
   </head>
   <body>
    <div class="indexfond">
      <nav>
      <ul class="menu";>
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
        <H2 style="text-align: center">Une équipe à votre service depuis <?php echo $creation; ?>.</H2>
  <H1>Bienvenue sur notre site</H1>

  <p>TechSolutions accompagne les petites entreprises de la région de Brive dans la gestion de leur informatique : <strong>installation, maintenance, sauvegarde</strong> et <strong>assistance</strong>.</p>
  <p> Soit <?php echo date("Y") - $creation; ?> ans d'expérience au service des entreprises de la région.</p>
  <H2>Pourquoi nous choisir ?</H2>
  <p>Une équipe locale, qui se déplace chez vous. Une réponse rapide en cas de panne. Des tarifs clairs, sans surprise.</p>
  <H2>Nos services</H2>
  <p>Tout ce dont votre entreprise a besoin</p>
  <H2>Ce que nous faisons</H2>
  <p>La maintenance des postes de travail. L'installation et le suivi des réseaux. La sauvegarde des données. L'assistance aux utilisateurs par téléphone.</p>
  <H2>Nos formules</H2>
  <table border="1">
          <tr class="gris"> <th width=25px valign=top>Formule</th>
          <th  valign=top>Ce qui est compris</th>
          <th  valign=top>Tarif</th>
      </tr>
      <tr><td  valign=top>Essentiel</td>
          <td valign=top>Intervention a la demande</td>
          <td  valign=top>60 euros de l'heure</td>
          </tr>
          <tr><td valign=top>Sérénité</td>
          <td valign=top>Maintenance et sauvegarde</td>
          <td valign=top>150 eurospar mois</td>
          </tr>
          <tr>
            <td valign=top>Premium</td>
          <td valign=top>Tout compris,assistance illimitée</td>
          <td valign=top>290 euros par mois</td>
          </tr> 
  </table>
  <?php include "inc/pied.php"; ?>
</div>
</body>
</html>
