<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');

echo "DOCTORS\n";
$doctors = $db->select('SELECT id, name, user_id, image, designation FROM doctors');
print_r($doctors);

echo "\nUSERS (first 20)\n";
$users = $db->select('SELECT id, name, email, role FROM users LIMIT 20');
print_r($users);

// show today's appointments grouped by doctor
$today = date('Y-m-d');
echo "\nTODAY ({$today}) APPOINTMENTS BY DOCTOR\n";
$rows = $db->select("SELECT doctor_id, COUNT(*) as cnt FROM appointments WHERE date = ? GROUP BY doctor_id", [$today]);
print_r($rows);

// show detailed appointments for each doctor_id found
$found = $db->select("SELECT id, doctor_id, user_id, patient_name, date, time, status FROM appointments WHERE date = ? ORDER BY doctor_id, time", [$today]);
if (count($found) === 0) {
    echo "No appointments found for today.\n";
} else {
    foreach ($found as $r) {
        print_r($r);
    }
}

// optionally show doctor profile for a specific user id if provided via CLI
if (isset($argv[1])) {
    $uid = (int)$argv[1];
    echo "\nDoctor profile for user_id={$uid}:\n";
    $doc = $db->selectOne('SELECT * FROM doctors WHERE user_id = ?', [$uid]);
    print_r($doc);
}

echo "\nDone.\n";
