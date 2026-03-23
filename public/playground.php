<?php

use Illuminate\Support\Collection;

require __DIR__ . '/../vendor/autoload.php';

$numbers = new Collection([
    1, 2, 3, 4, 5, 6
]);

$filtered = $numbers->filter(fn($n) => $n < 5);

var_dump($filtered);
