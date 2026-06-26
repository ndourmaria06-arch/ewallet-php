<?php

require_once "repository.php";
require_once "controller.php";

do {

    afficherMenu();

    echo "Votre choix: ";
    $choice = trim(fgets(STDIN));

    handleChoice($choice);

} while ($choice != "0");

echo "Fin du programme" . PHP_EOL;