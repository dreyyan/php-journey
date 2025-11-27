<?php
$num1 = 1;
$num2 = 2;
[$num1, $num2] = [$num2, $num1];
echo $num1 . $num2;
?>