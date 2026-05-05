<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

try {
    $columns = Schema::getColumnListing('users');
    echo "Columns in 'users' table:\n";
    print_r($columns);

    $tables = DB::select('SHOW TABLES');
    echo "\nTables in database:\n";
    print_r($tables);
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
