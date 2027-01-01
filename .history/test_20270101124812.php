<?php 

require_once __DIR__ . '/config/connexionBDD.php';
$bdd = new ConnexionBDD();
$connexion = $bdd->connexion();
echo "Connexion réussie à la base de données !";