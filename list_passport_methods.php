<?php
require __DIR__ . '/vendor/autoload.php';

// Mengecek apakah class Passport ada
if (!class_exists('Laravel\Passport\Passport')) {
    die("Laravel Passport tidak ditemukan. Pastikan sudah diinstall.\n");
}

$r = new ReflectionClass('Laravel\Passport\Passport');
$names = [];
foreach ($r->getMethods() as $m) {
    $names[] = $m->name;
}
sort($names);
echo implode(PHP_EOL, $names) . PHP_EOL;