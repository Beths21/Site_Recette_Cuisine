<?php
// Reset the users JSON to an empty list. Useful for local development.

$root = dirname(__DIR__);
$usersFile = $root . '/app/Storage/users.json';

if (file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    echo "Reset users file: $usersFile\n";
} else {
    echo "Users file not found. Creating new file at: $usersFile\n";
    @mkdir(dirname($usersFile), 0777, true);
    file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

echo "Done.\n";
