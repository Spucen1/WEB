<?php
function podiel(int|float $a, int|float $b): int|float|null {
    if ($b == 0) {
        return null;
    } else {
        return $a / $b;
    }
}

$a = podiel(10, 4);
echo $a === null ? "Delenie nulou!<br>" : "$a<br>";

$b = podiel(0, 5);
echo $b === null ? "Delenie nulou!<br>" : "$b<br>";

$c = podiel(8, 0);
echo $c === null ? "Delenie nulou!<br>" : "$c<br>";

function pocetParnych(int $a, int $b, int $pocetGenerovani): int {
    $p = 0;
    for ($i = 0; $i < $pocetGenerovani; $i++) {
        $n = random_int($a, $b);

        if ($n % 2 == 0) {
            $p++;
        }
    }

    return $p;
}

echo pocetParnych(1, 10, 100) . "<br>";
echo pocetParnych(4, 4, 100) . "<br>";
echo pocetParnych(5, 5, 100) . "<br>";
?>