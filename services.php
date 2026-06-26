<?php

require_once "repository.php";


function creerWallet(
    string $nom,
    string $telephone,
    int $code,
    int $solde
): void
{

    $wallet = [
        $nom,
        $telephone,
        $code,
        $solde
    ];

    ajouterWallet($wallet);

}



function calculerFrais(int $montant): int
{

    if($montant<=10000){

        return 200;

    }

    if($montant<=100000){

        return 500;

    }

    $frais = $montant * 0.01;

    if($frais>5000){

        $frais = 5000;

    }

    return (int)$frais;

}



function faireDepot(
    string $telephone,
    int $montant
): void
{

    $position = rechercherWallet($telephone);

    $wallet = getWallet($position);

    $nouveauSolde = $wallet[3] + $montant;

    modifierSolde(
        $position,
        $nouveauSolde
    );

    $transaction = [

        "DEPOT",

        $telephone,

        $montant,

        0

    ];

    ajouterTransaction($transaction);

}


function faireRetrait(
    string $telephone,
    int $montant
): void
{

    $position = rechercherWallet($telephone);

    $wallet = getWallet($position);

    $frais = calculerFrais($montant);

    $nouveauSolde = $wallet[3] - ($montant + $frais);

    modifierSolde(
        $position,
        $nouveauSolde
    );

    $transaction = [

        "RETRAIT",

        $telephone,

        $montant,

        $frais

    ];

    ajouterTransaction($transaction);

}