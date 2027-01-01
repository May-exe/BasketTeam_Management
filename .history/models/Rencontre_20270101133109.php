<?php

class Rencontre
{
    private string $id;
    private string $dateHeure;
    private string $adversaire;
    private string $domicile;
    private string $pointsEquipe;
    private int $pointsAdversaires;
    private int $score2;

    public function __construct(
        string $id,
        string $date,
        string $lieu,
        string $equipe1,
        string $equipe2,
        int $score1,
        int $score2
    ) {
        $this->id = $id;
        $this->date = $date;
        $this->lieu = $lieu;
        $this->equipe1 = $equipe1;
        $this->equipe2 = $equipe2;
        $this->score1 = $score1;
        $this->score2 = $score2;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getDate(): string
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

