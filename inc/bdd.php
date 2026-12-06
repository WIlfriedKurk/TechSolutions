<?php
/*
 * inc/bdd.php : connexion à la base de données.
 * Ce fichier est inclus (require) par toutes les pages qui lisent ou écrivent dans la base.
 * Après l'avoir inclus, la variable $pdo permet de faire des requêtes SQL.
 */

// Connexion à la base de données techsolutions
// XAMPP (Windows, Linux) : utilisateur root, mot de passe vide
// charset=utf8mb4 : pour que les accents soient bien enregistrés et relus
$pdo = new PDO("mysql:host=localhost;dbname=techsolutions;charset=utf8mb4", "root", "");

// Les lignes lues dans la base seront rangées avec le nom des colonnes
// (on écrit $ligne["nom"] au lieu de $ligne[0])
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
