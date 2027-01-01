<?php

class Rencontre
{
    private string $id;
    private string $dateHeure;
    private string $adversaire;
    private string $domicile;
    private string $pointsEquipe;
    private int $pointsAdversaires;

    public function __construct(
        string $id,
        string $dateHeure,
        string $adversaire,
        string $domicile,
        string $pointsEquipe,
        int $pointsAdversaires
    ) {
        $this->id = $id;
        $this->dateHeure = $dateHeure;
        $this->adversaire = $adversaire;
        $this->domicile = $domicile;
        $this->pointsEquipe = $pointsEquipe;
        $this->pointsAdversaires = $pointsAdversaires;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getDateHeure(): string
    {
        return $this->date;
    }

    public function getAdversaire(): string
    {
        return $this->adversaire;
    }

    public function getDomicile(): string
    {
        return $this->domicile;
    }

    public function getPointsEquipe(): string
    {
        return $this->pointsEquipe;
    }

    public function getPointsAdversaires(): int
    {
        return $this->pointsAdversaires;
    }


    
