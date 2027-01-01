<?php

class ConnexionBDD{
    private string $serveur = "localhost"; 
    private string $base = "basket_team_management"; 
    private string $utilisateur = "root"; 
    private string $motDePasse = "4321lol_"; 
    private int $port = 3306; //port

    public function connexion(): PDO {
        $pdo = new PDO("mysql:host={$this->serveur};port={$this->port};dbname={$this->base};charset=utf8", $this->utilisateur, $this->motDePasse);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
    }
}
>


<?php
// PDO : connexion à notre BDD Basket sur Beekeeper 
class ConnexionBDD
{
    private string $serveur = "localhost"; //host
    private string $base = "basket_team_management";//default database 
    private string $utilisateur = "root";//user
    private string $motDePasse = "TON_MOT_D4321lol_E_PASSE";
    private int $port = 3306;

    public function connexion(): PDO
    {
        $pdo = new PDO(
            "mysql:host={$this->serveur};port={$this->port};dbname={$this->base};charset=utf8mb4",
            $this->utilisateur,
            $this->motDePasse
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo;
    }
}