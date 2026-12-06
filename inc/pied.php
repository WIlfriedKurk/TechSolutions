<?php
/*
 * inc/pied.php : pied de page commun à tout le site.
 * Il affiche : nom de l'entreprise - ville - téléphone - année en cours.
 * date("Y") donne l'année actuelle : elle se met à jour toute seule.
 */
?>
<p id="pied"><?php echo $entreprise . " - " . $ville . " - " . $telephone; echo " - " . date("Y"); ?></p>
