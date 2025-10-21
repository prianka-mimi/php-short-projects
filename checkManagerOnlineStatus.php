<?php

do {
    echo "Please enter your preferred number (1 to 2): ";
    $num = trim(fgets(STDIN));

    if (!is_numeric($num)) {
        echo "⚠️ **Invalid Input!** Please enter a number (1, 2) only.\n";
    }

    $caseNum = (int)$num;

    echo "\n--- Processing Your Request ---\n";

    switch ($caseNum) {
        case 1:
            echo "   -> Software Engineer (Laravel-Backend Developer) 😌";
            break;

        case 2:
            echo "   -> Full-Stcack Developer (MERN) 😌";
            break;

        default:
            echo "🛑 The number you provided ($caseNum) does not have any specific task assigned. Please enter a number between 1 and 2.";
            break;
    }

    echo "\n----------------------------------\n";

    echo "Would you like to check another number? (y/n): ";
    $repeat = trim(fgets(STDIN));
} while (strtolower($repeat) == 'y');

echo "\nProgram terminated. See you next time! 👋";
