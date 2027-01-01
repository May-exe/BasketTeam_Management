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

    public function getDateHeure
    (): string
    {
        return $this->date;
    }

    public function getLieu(): string
    {
        return $this->lieu;
    }

    public function getEquipe1(): string
    {
        return $this->equipe1;
    }

    public function getEquipe2(): string
    {
        return $this->equipe2;
    }

    public function getScore1(): int
    {
        return $this->score1;
    }

    public function getScore2(): int
    {
        return $this->score2;
    }

