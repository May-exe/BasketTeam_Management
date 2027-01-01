<?php

class Joueur
{
    private string $numLicence;
    private string $nom;
    private string $prenom;
    private string $dateNaissance;
    private string $statut;
    private int $taille;
    private float $poids;

    public function __construct(
        string $numLicence,
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $statut,
        int $taille,
        float $poids
    ) {
        $this->numLicence = $numLicence;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->statut = $statut;
        $this->taille = $taille;
        $this->poids = $poids;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getNumLicence(): string
    {
        return $this->numLicence;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
}
?> 


/**

Instanciation d'un joueur 

$joueur = new Joueur(
    "J001",
    "Martin",
    "Lucas",
    "2003-05-12",
    "Actif",
    185,
    78.5
);

echo $joueur->getNom();

Puis via DAO > enregistrement dans notre BDD */