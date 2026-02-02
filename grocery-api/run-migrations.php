<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    // Get all migration files
    $migrationFiles = glob(__DIR__.'/database/migrations/*.php');
    sort($migrationFiles);
    
    foreach ($migrationFiles as $file) {
        require_once $file;
    }
    
    // Get the class name from the last loaded migration
    $files = array_map('basename', $migrationFiles);
    
    foreach ($files as $file) {
        // Extract class name from migration file
        // Format: 2024_01_01_000001_create_users_table.php -> CreateUsersTable
        $baseName = str_replace('.php', '', $file);
        $parts = explode('_', $baseName);
        $className = '';
        $started = false;
        
        foreach ($parts as $part) {
            if (is_numeric($part) && strlen($part) == 4) {
                $started = true;
                continue;
            }
            if ($started && !is_numeric($part)) {
                $className .= ucfirst($part);
            }
        }
        
        if (class_exists($className)) {
            $instance = new $className();
            if (method_exists($instance, 'up')) {
                $instance->up();
                echo "Migrated: $file\n";
            }
        } else {
            echo "Class not found: $className (from $file)\n";
        }
    }
    
    echo "\nAll migrations completed!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
