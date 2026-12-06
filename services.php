<?php
/*
 * services.php : page "Nos services".
 * Elle affiche les formules avec leur prix hors taxes (HT) et toutes taxes comprises (TTC).
 */

// On charge les informations de l'entreprise (nom, ville, téléphone...)
include "inc/infos.php";

// Les tarifs hors taxes et le taux de TVA, écrits une seule fois
// (si un prix change, on ne le modifie qu'ici)
$essentiel = 60;   // prix de l'heure
$serenite = 150;   // prix par mois
$premium = 290;    // prix par mois
$tva = 20;         // taux de TVA en %
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <!-- Encodage des caractères (accents) et titre de l'onglet -->
    <meta charset="utf-8">
    <title>Texte de l'onglet</title>
    <link rel="stylesheet" href="css/Style.css"
  </head>
  <body>
    <!-- Fond de la page (dégradé bleu défini dans .servicesfond) -->
    <div class="servicesfond">

      <!-- ===== Menu de navigation : "Nos services" est la page active ===== -->
      <nav>
        <ul class="menu">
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

      <!-- ===== Tableau des tarifs =====
           Le prix TTC est calculé : prix HT x (100 + TVA) / 100
           Exemple : 60 x 120 / 100 = 72 euros -->
      <table border="1">
        <!-- Ligne d'en-tête -->
        <tr class="gris">
          <th width="200px" valign=top>Formule</th>
          <th width="200px" valign=top>Ce qui est compris</th>
          <th width="200px" valign=top>Tarif HT</th>
          <th width="200px" valign=top>Tarif TTC</th>
        </tr>
        <!-- Formule Essentiel -->
        <tr>
          <td>Essentiel</td>
          <td>Intervention à la demande, prix de l'heure</td>
          <td><?php echo $essentiel; ?> euros</td>
          <td><?php echo $essentiel * (100 + $tva) / 100; ?> euros</td>
        </tr>
        <!-- Formule Sérénité -->
        <tr>
          <td>Sérénité</td>
          <td>Maintenance et sauvegarde</td>
          <td><?php echo $serenite; ?> euros</td>
          <td><?php echo $serenite * (100 + $tva) / 100; ?> euros</td>
        </tr>
        <!-- Formule Premium -->
        <tr>
          <td>Premium</td>
          <td>Tout compris, assistance illimitée</td>
          <td><?php echo $premium; ?> euros</td>
          <td><?php echo $premium * (100 + $tva) / 100; ?> euros</td>
        </tr>
      </table>

      <!-- Phrase d'explication de la TVA : les chiffres viennent des variables du haut -->
      <p>Nos tarifs sont indiqués hors taxes (HT) et toutes taxes comprises (TTC) : le prix TTC correspond au prix HT auquel on ajoute la TVA au taux de <?php echo $tva; ?> %, ce qui signifie par exemple que la formule Essentiel à <?php echo $essentiel; ?> euros HT vous revient à <?php echo $essentiel * (100 + $tva) / 100; ?> euros TTC.</p>

      <!-- Pied de page commun à tout le site -->
      <?php include "inc/pied.php"; ?>
    </div>
  </body>
</html>
