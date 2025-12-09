<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');

try {
    $cols = $db->select('SHOW COLUMNS FROM appointments');
    echo "COLUMNS:\n";
    print_r($cols);

        $create = $db->selectOne('SHOW CREATE TABLE appointments');
        echo "CREATE TABLE:\n";
        print_r($create);

    $rows = $db->select('SELECT id FROM appointments ORDER BY id ASC LIMIT 20');
    echo "SAMPLE IDS:\n";
    print_r($rows);

    $max = $db->selectOne('SELECT MAX(id) as max_id FROM appointments');
    echo "MAX ID:\n";
    print_r($max);
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}

