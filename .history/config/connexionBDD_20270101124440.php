<?php
class ConnexionBDD{
    private string $serveur = "localhost";
    private string $base = "Basket";
    private string $utilisateur = "root";
    private string $motDePasse = "4321lol_";

    public function connexion(): PDO {
        try {
            $connexion = new PDO("mysql:host={$this->serveur};dbname={$this->base};charset=utf8", $this->utilisateur, $this->motDePasse);
            $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $connexion;
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }
}
>