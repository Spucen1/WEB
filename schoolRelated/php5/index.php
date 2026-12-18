<?php

/* function name($value): type {
    do smth w/$value 
    return: type
} */

//Functions

function fuh() {
    error_log("sm called ts");
    echo "Fuh no<br>";
}

function fsum(float $a, float $b): float {
    return $a + $b;
}

function fidk(float $a, float $b): float {
    return $a * $b;
}

//Calls

fuh();

echo fsum(10.0, 5.6) . "<br>";

echo fidk(10.0, 5.6) . "<br>";

//zadanie

function parne(int $a): bool {
    /*
    if ($a % 2 == 0) {
        return true;
    } else {
        return false;
    }
    */

    return ($a % 2 == 0 && $a > 0) ? true : false;
}

$nums = [-1, 0, 1, 12, 121];

foreach ($nums as $num) {
    echo ((parne($num)) ? "True" : "False") . "<br>";
}
    
?>