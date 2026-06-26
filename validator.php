<?php

require_once "repository.php";

function verifierNonVide(string $valeur): int
{
    if (trim($valeur) == "") {

        return 0;

    }

    return 1;
}


function verifierLongueur(string $valeur, int $taille = 9): int
{
    if (strlen($valeur) == $taille) {
        return 1;
    }

    return 0;
}


function verifierPrefixe(string $telephone): int
{
    $prefixe = substr($telephone,0,2);

    if(
        $prefixe=="70" ||
        $prefixe=="75" ||
        $prefixe=="76" ||
        $prefixe=="77" ||
        $prefixe=="78"
    ){
        return 1;
    }

    return 0;
}



function verifierUnicite($valeur,int $position): int
{

    $wallets = getWallets();

    foreach($wallets as $wallet){

        if($wallet[$position]==$valeur){

            return 0;

        }

    }

    return 1;

}


function verifierWalletExiste(string $telephone): int
{

    if(rechercherWallet($telephone)==-1){

        return 0;

    }

    return 1;

}


function verifierMontant(int $montant): int
{

    if($montant>0){

        return 1;

    }

    return 0;

}



function verifierSoldeInitial(int $solde): int
{

    if($solde>=0){

        return 1;

    }

    return 0;

}



function verifierSoldeDisponible(string $telephone,int $montant,int $frais): int
{

    $position = rechercherWallet($telephone);

    $wallet = getWallet($position);

    if($wallet[3] >= ($montant+$frais)){

        return 1;

    }

    return 0;

}