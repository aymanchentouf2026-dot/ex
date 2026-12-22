<?php
// Exercice 1 ----

function statutStock(int $quantite, int $seuilAlerte = 5): string{
    if( $quantite <= 0 ) return "Rupture" ;
    elseif($quantite <= $seuilAlerte && $quantite > 0) return "Critique" ;
    return "Disponible";
};

// Exercice 2 ----

 function masquerEmail(string $email): string{
    $parts = explode('@', $email);
    if(strlen($parts[0]) > 2) return substr( $parts[0], 0, 2)."***@".$parts[1];
    return substr( $parts[0], 0, 1)."***@".$parts[1];
 };

 // Exercice 3 ----

 function creerExtrait(string $texte, int $limite = 50): string{
    if(strlen($texte)>$limite) {
        $extrait = substr($texte, 0, $limite);
        $extrait = substr($extrait, 0, strrpos($extrait, " "));
        return $extrait . " ...";
    }
    return $texte;
 };

 // Exercice 4 ----

