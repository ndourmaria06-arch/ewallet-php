<?php

$wallets = [];

$transactions = [];


function ajouterWallet(array $wallet): void
{
    global $wallets;

    $wallets[] = $wallet;
}

function getWallets(): array
{
    global $wallets;

    return $wallets;
}


function getWallet(int $index): array
{
    global $wallets;

    return $wallets[$index];
}


function modifierSolde(int $index, int $nouveauSolde): void
{
    global $wallets;

    $wallets[$index][3] = $nouveauSolde;
}


function rechercherWallet(string $telephone): int
{
    global $wallets;

    foreach ($wallets as $index => $wallet) {

        if ($wallet[1] == $telephone) {

            return $index;

        }

    }

    return -1;
}


function ajouterTransaction(array $transaction): void
{
    global $transactions;

    $transactions[] = $transaction;
}


function getTransactions(): array
{
    global $transactions;

    return $transactions;
}


function getTransactionsParTelephone(string $telephone): array
{
    global $transactions;

    $resultat = [];

    foreach ($transactions as $transaction) {

        if ($transaction[1] == $telephone) {

            $resultat[] = $transaction;

        }

    }

    return $resultat;
}