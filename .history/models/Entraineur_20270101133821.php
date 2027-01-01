<?php

class Entraineur
{
    private string $numLicence;
    private string $nom;
    private string $prenom;
    private string $dateNaissance;
    private string $statut;

    public function __construct(
        string $numLicence,
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $statut
    ) {
        $this->numLicence = $numLicence;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->statut = $statut;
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