<?php

namespace EWallet\Repository;

/*==========================================
=            DONNEES DE L'APPLICATION       =
==========================================*/

$wallets = [];

$transactions = [];


/*==========================================
=            FONCTIONS WALLET              =
==========================================*/

/**
 * Ajouter un wallet
 */
function ajouterWallet(array $wallet): void
{
    global $wallets;

    $wallets[] = $wallet;
}

/**
 * Retourner tous les wallets
 */
function getWallets(): array
{
    global $wallets;

    return $wallets;
}

/**
 * Retourner un wallet
 */
function getWallet(int $index): array
{
    global $wallets;

    return $wallets[$index];
}

/**
 * Modifier le solde d'un wallet
 */
function modifierSolde(int $index, int $nouveauSolde): void
{
    global $wallets;

    $wallets[$index][3] = $nouveauSolde;
}

/**
 * Rechercher un wallet par téléphone
 * Retourne l'index ou -1
 * (version Partie B : array_search au lieu d'une boucle foreach)
 */
function rechercherWallet(string $telephone): int
{
    global $wallets;

    // On extrait uniquement la colonne "téléphone" (index 1) de chaque wallet
    $telephones = array_column($wallets, 1);

    $index = array_search($telephone, $telephones);

    // array_search retourne false si non trouvé
    if ($index === false) {
        return -1;
    }

    return $index;
}


/*==========================================
=            FONCTIONS TRANSACTION         =
==========================================*/

/**
 * Ajouter une transaction
 */
function ajouterTransaction(array $transaction): void
{
    global $transactions;

    $transactions[] = $transaction;
}

/**
 * Retourner toutes les transactions
 */
function getTransactions(): array
{
    global $transactions;

    return $transactions;
}

/**
 * Retourner les transactions d'un téléphone précis
 * (version Partie B : array_filter au lieu d'une boucle foreach)
 */
function getTransactionsParTelephone(string $telephone): array
{
    global $transactions;

    $resultat = array_filter(
        $transactions,
        function ($transaction) use ($telephone) {
            return $transaction[1] == $telephone;
        }
    );

    // On réindexe le tableau (0,1,2...) car array_filter garde les clés d'origine
    return array_values($resultat);
}