<?php
// Small setup helper to prepare storage and report steps to run locally

echo "Running setup...\n";

$root = dirname(__DIR__);
$storageDir = $root . '/app/Storage';
$usersFile = $storageDir . '/users.json';
$dataFile = $root . '/data/recettes.json';

// Ensure storage dir
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0777, true);
    echo "Created storage directory: $storageDir\n";
}

// Ensure users file
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    @chmod($usersFile, 0666);
    echo "Created users file: $usersFile\n";
} else {
    echo "Users file already exists: $usersFile\n";
}

// Check recipes data file
if (file_exists($dataFile)) {
    echo "Recipes data found: $dataFile\n";
} else {
    echo "Warning: recipes data not found at $dataFile. You may run 'git restore data/recettes.json' or copy your file there.\n";
}

// Composer check
$autoload = $root . '/vendor/autoload.php';
if (file_exists($autoload)) {
    echo "Composer autoload found. You can run 'php -S localhost:8000 -t public' to serve the app locally.\n";
} else {
    echo "Composer autoload missing. Run 'composer install' in project root to enable autoload features.\n";
}

// Create a sample user if none exist (for testing only)
$users = json_decode(file_get_contents($usersFile), true);
if (empty($users)) {
    $sample = [
        'id' => (int)(time() . rand(10,99)),
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password_hash' => password_hash('password', PASSWORD_DEFAULT),
        'created_at' => date('c'),
        'favorites' => []
    ];
    file_put_contents($usersFile, json_encode([$sample], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    echo "Created sample user: email=test@example.com password=password (only for local testing)\n";
} else {
    echo "Users file already has entries; skipping sample user creation.\n";
}

echo "Setup complete. Start your local server and open public/index.php in a browser.\n";
