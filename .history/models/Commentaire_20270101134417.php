<?php

class Commentaire {

private string $idRencontre; 
private string $dateCommentaire;
private string $texte;
private string $numLicence;

public function __construct(string $idRencontre, string $dateCommentaire, string $texte, string $numLicence) {
    $this->idRencontre = $idRencontre;
    $this->dateCommentaire = $dateCommentaire;
    $this->texte = $texte;
    $this->numLicence = $numLicence;
}

public function getIdRencontre(): string {
    return $this->idRencontre;
}

public function getDateCommentaire(): string {
    return $this->dateCommentaire;
}

public function getTexte(): string {
    return $this->texte;
}

public function getNumLicence(): string {
    return $this->numLicence;
}

}
?> 

/**
Instanciation d'un joeur 

*/