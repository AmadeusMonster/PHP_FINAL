<?php
declare(strict_types=1);

// funciondump03.php - Variable booleana y depuración en PHP 8.x

$boleana = true;

echo "Valor con echo: " . ($boleana ? "true" : "false") . "<br>";
echo "Inspección con var_dump: ";

var_dump($boleana);
