<?php

require_once __DIR__ . '/../models/Joueur.php';

class JoueurController {

    public function ajouter() {

        $nom = $_POST['nom'];
        $numero = (int) $_POST['numero'];

        $joueur = new Joueur($nom, $numero);

        // Enregistrer le joueur en base de données
    }
}