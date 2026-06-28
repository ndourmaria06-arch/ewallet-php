<?php

namespace EWallet\Validator;

use function EWallet\Repository\getWallets;
use function EWallet\Repository\rechercherWallet;
use function EWallet\Repository\getWallet;

/*==========================================
=            NON VIDE                     =
==========================================*/

function verifierNonVide(string $valeur): int
{
    if (trim($valeur) == "") {
        return 0;
    }

    return 1;
}


/*==========================================
=            LONGUEUR                     =
==========================================*/

function verifierLongueur(string $valeur, int $taille = 9): int
{
    if (strlen($valeur) == $taille) {
        return 1;
    }

    return 0;
}


/*==========================================
=            PREFIXE                      =
==========================================*/

function verifierPrefixe(string $telephone): int
{
    $prefixesValides = ["70", "75", "76", "77", "78"];

    $prefixe = substr($telephone, 0, 2);

    // in_array remplace les multiples comparaisons ||
    if (in_array($prefixe, $prefixesValides)) {
        return 1;
    }

    return 0;
}


/*==========================================
=            UNICITE                      =
==========================================*/

/*
    position 1 => téléphone
    position 2 => code
*/
function verifierUnicite($valeur, int $position): int
{
    $wallets = getWallets();

    // On récupère uniquement la colonne demandée (téléphone ou code)
    $colonne = array_column($wallets, $position);

    if (in_array($valeur, $colonne)) {
        return 0;
    }

    return 1;
}


/*==========================================
=            WALLET EXISTE                =
==========================================*/

function verifierWalletExiste(string $telephone): int
{
    if (rechercherWallet($telephone) == -1) {
        return 0;
    }

    return 1;
}


/*==========================================
=            MONTANT                      =
==========================================*/

function verifierMontant(int $montant): int
{
    if ($montant > 0) {
        return 1;
    }

    return 0;
}


/*==========================================
=            SOLDE INITIAL                =
==========================================*/

function verifierSoldeInitial(int $solde): int
{
    if ($solde >= 0) {
        return 1;
    }

    return 0;
}


/*==========================================
=            SOLDE DISPONIBLE             =
==========================================*/

function verifierSoldeDisponible(string $telephone, int $montant, int $frais): int
{
    $position = rechercherWallet($telephone);

    $wallet = getWallet($position);

    if ($wallet[3] >= ($montant + $frais)) {
        return 1;
    }

    return 0;
}