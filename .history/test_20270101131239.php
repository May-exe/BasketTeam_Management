<?php

require_once __DIR__ . '/config/connexionBDD.php';

try {

    $bdd = new ConnexionBDD();

    $connexion = $bdd->connexion();

    echo "Connexion réussie !";

} catch (PDOException $e) {

    echo "Erreur de connexion : " . htmlspecialchars($e->getMessage());

}