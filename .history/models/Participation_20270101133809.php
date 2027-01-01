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
        $this->dateHeure = $dateHeure;
        $this->adversaire = $adversaire;
        $this->domicile = $domicile;
        $this->pointsEquipe = $pointsEquipe;
        $this->pointsAdversaires = $pointsAdversaires;
    }

    public function getIdRencontre(): string 
    {
        return $this->idRencontre;
    }

    public function getDateHeure(): string 
    {
        return $this->dateHeure;
    }

    public function getAdversaire(): string 
    {
        return $this->adversaire;
    }

    public function getDomicile(): string 
    {
        return $this->domicile;
    }

    public function getPointsEquipe(): int 
    {
        return $this->pointsEquipe;
    }

    public function getPointsAdversaires(): int 
    {
        return $this->pointsAdversaires;
    }
}

?> 