<?php

class Joueur {

    private string $nom;
    private int $numero;

    public function __construct(string $nom, int $numero) {
        $this->nom = $nom;
        $this->numero = $numero;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getNumero(): int {
        return $this->numero;
    }
}
?>