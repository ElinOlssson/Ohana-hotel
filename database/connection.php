<?php

declare(strict_types=1);

$database = new PDO('sqlite:' . __DIR__ . '/hotel.sqlite');

//$statement = $database->query('SELECT')
$database->exec("PRAGMA foreign_keys = ON");
