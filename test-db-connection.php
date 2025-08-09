<?php

require_once 'vendor/autoload.php';

// Load Laravel environment
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Database Connection Test ===\n";
echo "DB_CONNECTION: " . env('DB_CONNECTION', 'not set') . "\n";
echo "DB_HOST: " . env('DB_HOST', 'not set') . "\n";
echo "DB_PORT: " . env('DB_PORT', 'not set') . "\n";
echo "DB_DATABASE: " . env('DB_DATABASE', 'not set') . "\n";
echo "DB_USERNAME: " . env('DB_USERNAME', 'not set') . "\n";
echo "DB_PASSWORD: " . (env('DB_PASSWORD') ? 'set' : 'not set') . "\n\n";

try {
    // Test connection using Laravel's DB facade
    $connection = DB::connection();
    $connection->getPdo();
    echo "✅ Database connection successful!\n";
    
    // Test if we can query the database
    $result = $connection->select('SELECT 1 as test');
    echo "✅ Database query successful!\n";
    
    // Check if migrations table exists
    $migrationsExist = $connection->select("SHOW TABLES LIKE 'migrations'");
    if (count($migrationsExist) > 0) {
        echo "✅ Migrations table exists\n";
    } else {
        echo "⚠️  Migrations table does not exist\n";
    }
    
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "Error code: " . $e->getCode() . "\n";
}

echo "\n=== End Test ===\n"; 