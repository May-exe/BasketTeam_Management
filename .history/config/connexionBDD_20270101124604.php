<?php
// Ce fichier contient la classe ConnexionBDD qui gère la connexion à la base de données
class ConnexionBDD{
    private string $serveur = "localhost";
    private string $base = "Basket";
    private string $utilisateur = "root";
    private string $motDePasse = "4321lol_";

    public function connexion(): PDO {
        $pdo = new PDO("mysql:host={$this->serveur};dbname={$this->base};charset=utf8", $this->utilisateur, $this->motDePasse);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
    }
}
>