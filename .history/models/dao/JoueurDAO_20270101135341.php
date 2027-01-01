// chaque méthode correspond à une requête SQL 

<?php

require_once __DIR__ . '/../Joueur.php';

class JoueurDAO
{
    //connexion à notre BDD
    private PDO $connexion;

    public function __construct(PDO $connexion)
    {
        $this->connexion = $connexion;
    }

    public function rechercherTous(): array
    {
        $sql = "SELECT * FROM joueur";

        $requete = $this->connexion->query($sql);

        $joueurs = [];

        while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {

            $joueur = new Joueur(
                $ligne['num_licence'],
                $ligne['nom'],
                $ligne['prenom'],
                $ligne['date_naissance'],
                $ligne['statut'],
                $ligne['taille'],
                $ligne['poids']
            );

            $joueurs[] = $joueur;
        }

        return $joueurs;
    }
}

?>