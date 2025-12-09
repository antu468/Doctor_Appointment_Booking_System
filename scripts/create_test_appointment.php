<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');
try {
    $doctor = $db->selectOne('SELECT id FROM doctors LIMIT 1');
    $user = $db->selectOne('SELECT id, name FROM users LIMIT 1');
    if (!$doctor || !$user) {
        echo "No doctor or user found — cannot insert test appointment.\n";
        exit(1);
    }
    $data = [
        'doctor_id' => $doctor->id,
        'patient_name' => $user->name,
        'date' => date('Y-m-d'),
        'time' => date('H:i'),
        'user_id' => $user->id,
        'status' => 'Pending',
    ];

    // Use DB insert to avoid mass-assignment issues
    $db->table('appointments')->insert($data);
    echo "Inserted test appointment for doctor_id={$doctor->id}, user_id={$user->id}\n";
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}
