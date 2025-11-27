<?php
$legalAge = 18;
$minorAge = 10;
$oldAge = 60;

function isLegalAge($age) {
    if ($age < 18) echo "Underage";
    elseif ($age >= 18 && $age < 60) echo "Legal Age";
    else echo "Old Age";
    echo "\n";
}

isLegalAge($legalAge);
isLegalAge($minorAge);
isLegalAge($oldAge);
?>