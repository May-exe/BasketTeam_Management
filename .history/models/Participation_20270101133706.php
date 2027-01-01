<?php

class Participation 
{
    private string $idRencontre;
    private string $dateHeure;
    private string $adversaire;
    private string $domicile;
    private int $pointsEquipe;
    private int $pointsAdversaires;

    public function __construct(string $idRencontre, string $dateHeure, string $adversaire, string $domicile, int $pointsEquipe, int $pointsAdversaires) 
    {
        $this->idRencontre = $idRencontre;
        $this->numLicenceJoueur = $numLicenceJoueur;
        $this->role = $role;
    }

    public function getIdRencontre(): string 
    {
        return $this->idRencontre;
    }

    public function getNumLicenceJoueur(): string 
    {
        return $this->numLicenceJoueur;
    }

    public function getRole(): string 
    {
        return $this->role;
    }
}