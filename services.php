<?php

namespace EWallet\Services;

use function EWallet\Repository\ajouterWallet;
use function EWallet\Repository\rechercherWallet;
use function EWallet\Repository\getWallet;
use function EWallet\Repository\modifierSolde;
use function EWallet\Repository\ajouterTransaction;

/*==========================================
=            CREER UN WALLET              =
==========================================*/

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


/*==========================================
=            CALCUL FRAIS                 =
==========================================*/

function calculerFrais(int $montant): int
{
    if ($montant <= 10000) {
        return 200;
    }

    if ($montant <= 100000) {
        return 500;
    }

    $frais = $montant * 0.01;

    if ($frais > 5000) {
        $frais = 5000;
    }

    return (int) $frais;
}


/*==========================================
=            DEPOT                        =
==========================================*/

function faireDepot(string $telephone, int $montant): void
{
    $position = rechercherWallet($telephone);

    $wallet = getWallet($position);

    $nouveauSolde = $wallet[3] + $montant;

    modifierSolde($position, $nouveauSolde);

    $transaction = ["DEPOT", $telephone, $montant, 0];

    ajouterTransaction($transaction);
}


/*==========================================
=            RETRAIT                      =
==========================================*/

function faireRetrait(string $telephone, int $montant): void
{
    $position = rechercherWallet($telephone);

    $wallet = getWallet($position);

    $frais = calculerFrais($montant);

    $nouveauSolde = $wallet[3] - ($montant + $frais);

    modifierSolde($position, $nouveauSolde);

    $transaction = ["RETRAIT", $telephone, $montant, $frais];

    ajouterTransaction($transaction);
}