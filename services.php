<?php
include "inc/infos.php";

// Les tarifs hors taxes et le taux de TVA, écrits une seule fois
$essentiel = 60;
$serenite = 150;
$premium = 290;
$tva = 20;
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>Texte de l'onglet</title>
     <link rel="stylesheet" href="css/Style.css"
   </head>
   <body>
    <div class="servicesfond">
    <nav>
     <ul class="menu";>
    <h1><li><img src="images/logo.png"></li></h1>
    <h1><li><a class="lien-menu" href="index.php">Accueil</a></li></h1>
    <h1><li><a class="lien-actif" href="services.php">Nos services</a></li></h1>
    <h1><li><a class="lien-menu" href="entreprise.php">L'entreprise</a></li></h1>
    <h1><li><a class="lien-menu" href="contact.php">Contact</a></li></h1>
    <h1><li><a class="lien-menu" href="actualite.php">Actualités</a></li></h1>
    <h1><li><a class="lien-menu" href="connexion.php">Espace salariés</a></li></h1>
    <h1><li><a class="lien-menu" href="client.php">Espace clients</a></li></h1>
  </ul>
</nav>
      <h1>Nos services</h1>
      <p>Tout ce dont votre entreprise a besoin</p>
      <table border="1">
        <tr class="gris"> <th width="200px" valign=top>Formule</th>
        <th width="200px" valign=top>Ce qui est compris</th>
        <th width="200px" valign=top>Tarif HT</th>
        <th width="200px" valign=top>Tarif TTC</th>
      </tr> 
      <tr>
        <td>Essentiel</td>
        <td>Intervention à la demande, prix de l'heure</td>
        <td><?php echo $essentiel; ?> euros</td>
        <td><?php echo $essentiel * (100 + $tva) / 100; ?> euros</td>
      </tr>
      <tr>
        <td>Sérénité</td>
        <td>Maintenance et sauvegarde</td>
        <td><?php echo $serenite; ?> euros</td>
        <td><?php echo $serenite * (100 + $tva) / 100; ?> euros</td>
      </tr>
      <tr>
        <td>Premium</td>
        <td>Tout compris, assistance illimitée</td>
        <td><?php echo $premium; ?> euros</td>
        <td><?php echo $premium * (100 + $tva) / 100; ?> euros</td>
      </tr>
    </table>
    <p> TVA au taux de 20%</p>

    <?php include "inc/pied.php"; ?>
    </div>
  </body>
</html>