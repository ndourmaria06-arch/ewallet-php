<?php

require_once "validator.php";
require_once "services.php";
require_once "repository.php";


function afficherMessage(string $message): void
{
    echo $message . "\n";
}

function afficherMenu(): void
{
    echo PHP_EOL . "** Menu Distributeur **" . PHP_EOL;
    echo "1 - Créer Wallet" . PHP_EOL;
    echo "2 - Faire Dépôt" . PHP_EOL;
    echo "3 - Faire Retrait" . PHP_EOL;
    echo "4 - Lister les Transactions" . PHP_EOL;
    echo "0 - Quitter" . PHP_EOL;
}

function afficherTransactions(array $transactions): void
{
    if (count($transactions) == 0) {
        afficherMessage("Aucune transaction.");
        return;
    }

    foreach ($transactions as $transaction) {

        echo "Type      : " . $transaction[0] . "\n";
        echo "Téléphone : " . $transaction[1] . "\n";
        echo "Montant   : " . $transaction[2] . "\n";
        echo "Frais     : " . $transaction[3] . "\n";
        echo "-----------------------------\n";
    }
}



function saisirWallet(): array
{
    $nom = trim(readline("Nom : "));
    $telephone = trim(readline("Téléphone : "));
    $code = (int) trim(readline("Code (4 chiffres) : "));
    $solde = (int) trim(readline("Solde initial : "));

    return [
        $nom,
        $telephone,
        $code,
        $solde
    ];
}

function saisirDepot(): array
{
    $telephone = trim(readline("Téléphone : "));
    $montant = (int) trim(readline("Montant : "));

    return [
        $telephone,
        $montant
    ];
}

function saisirRetrait(): array
{
    $telephone = trim(readline("Téléphone : "));
    $montant = (int) trim(readline("Montant : "));

    return [
        $telephone,
        $montant
    ];
}



function traiterCreationWallet(): void
{
    $wallet = saisirWallet();

    if (verifierNonVide($wallet[0]) == 0) {
        afficherMessage("Le nom du client est obligatoire.");
        return;
    }

    if (verifierNonVide($wallet[1]) == 0) {
        afficherMessage("Le téléphone est obligatoire.");
        return;
    }

    if (verifierLongueur($wallet[1]) == 0) {
        afficherMessage("Téléphone invalide.");
        return;
    }

    if (verifierPrefixe($wallet[1]) == 0) {
        afficherMessage("Préfixe invalide.");
        return;
    }

    if (verifierLongueur((string)$wallet[2], 4) == 0) {
        afficherMessage("Code invalide.");
        return;
    }

    if (verifierSoldeInitial($wallet[3]) == 0) {
        afficherMessage("Solde invalide.");
        return;
    }

    if (verifierUnicite($wallet[1], 1) == 0) {
        afficherMessage("Téléphone déjà utilisé.");
        return;
    }

    if (verifierUnicite($wallet[2], 2) == 0) {
        afficherMessage("Code déjà utilisé.");
        return;
    }

    creerWallet(
        $wallet[0],
        $wallet[1],
        $wallet[2],
        $wallet[3]
    );

    afficherMessage("Wallet créé avec succès.");
}

function traiterDepot(): void
{
    $depot = saisirDepot();

    if (verifierWalletExiste($depot[0]) == 0) {
        afficherMessage("Wallet introuvable.");
        return;
    }

    if (verifierMontant($depot[1]) == 0) {
        afficherMessage("Montant invalide.");
        return;
    }

    faireDepot($depot[0], $depot[1]);

    afficherMessage("Dépôt effectué.");
}

function traiterRetrait(): void
{
    $retrait = saisirRetrait();

    if (verifierWalletExiste($retrait[0]) == 0) {
        afficherMessage("Wallet introuvable.");
        return;
    }

    if (verifierMontant($retrait[1]) == 0) {
        afficherMessage("Montant invalide.");
        return;
    }

    $frais = calculerFrais($retrait[1]);

    if (verifierSoldeDisponible($retrait[0], $retrait[1], $frais) == 0) {
        afficherMessage("Solde insuffisant.");
        return;
    }

    faireRetrait($retrait[0], $retrait[1]);

    afficherMessage("Retrait effectué.");
}

function traiterListeTransactions(): void
{
    $reponse = trim(readline("Voir un wallet précis ? (o/n) : "));

    if ($reponse == "o" || $reponse == "O") {

        $telephone = trim(readline("Téléphone : "));

        if (verifierWalletExiste($telephone) == 0) {
            afficherMessage("Wallet introuvable.");
            return;
        }

        $transactions = getTransactionsParTelephone($telephone);

        afficherTransactions($transactions);

        return;
    }

    $transactions = getTransactions();

    afficherTransactions($transactions);
}


function handleChoice(string $choice): void
{
    switch ($choice) {

        case "1":
            traiterCreationWallet();
            break;

        case "2":
            traiterDepot();
            break;

        case "3":
            traiterRetrait();
            break;

        case "4":
            traiterListeTransactions();
            break;

        case "0":
            break;

        default:
            afficherMessage("Choix invalide, veuillez réessayer");
            break;

    }
}