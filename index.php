<?php

require_once "repository.php";
require_once "validator.php";
require_once "services.php";
require_once "controller.php";

use function EWallet\Controller\afficherMenu;
use function EWallet\Controller\handleChoice;

do {

    afficherMenu();

    echo "Votre choix: ";
    $choice = trim(fgets(STDIN));

    handleChoice($choice);

} while ($choice != "0");

echo "Fin du programme" . PHP_EOL;