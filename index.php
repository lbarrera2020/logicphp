<?php

require __DIR__ . '/vendor/autoload.php';

use Lbarrera\Logicaphp\Logica;

$logic = new Logica();
$numbers = [1, 2, 3, 4, 5];
$inverterlist = $logic->inverterlist($numbers);
$sumEventNumber = $logic->sumEventNumber($numbers);
$text = $logic->characterFrequency("aaaabbbbccccdddeeefffgghijjka");
$pyramid = $logic->printPyramid(5);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ejercicios de Lógica</h1>
    <pre><?php print_r($inverterlist); ?></pre>
    <pre><?php print_r($sumEventNumber); ?></pre>
    <pre><?php print_r($text); ?></pre>
    <pre><?php echo nl2br($pyramid); ?></pre>
</body>
</html>