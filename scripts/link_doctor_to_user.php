<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');

// Usage: php link_doctor_to_user.php <doctor_id> <user_id>
if (!isset($argv[1]) || !isset($argv[2])) {
    echo "Usage: php link_doctor_to_user.php <doctor_id> <user_id>\n";
    exit(1);
}
$doctorId = (int)$argv[1];
$userId = (int)$argv[2];

try {
    $doc = $db->selectOne('SELECT id, name, user_id FROM doctors WHERE id = ?', [$doctorId]);
    $user = $db->selectOne('SELECT id, name, email FROM users WHERE id = ?', [$userId]);

    if (!$doc) {
        echo "Doctor id {$doctorId} not found.\n";
        exit(1);
    }
    if (!$user) {
        echo "User id {$userId} not found.\n";
        exit(1);
    }

    echo "Current doctor record:\n";
    print_r($doc);
    echo "User to link:\n";
    print_r($user);

    // Unlink any doctor currently linked to this user
    $db->update('UPDATE doctors SET user_id = NULL WHERE user_id = ?', [$userId]);

    // Assign the user to the target doctor
    $db->update('UPDATE doctors SET user_id = ? WHERE id = ?', [$userId, $doctorId]);

    echo "Linked user_id={$userId} to doctor_id={$doctorId}.\n";

    $new = $db->selectOne('SELECT id, name, user_id FROM doctors WHERE id = ?', [$doctorId]);
    print_r($new);
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}
