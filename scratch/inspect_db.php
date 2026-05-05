<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "--- Products Table Columns ---\n";
print_r(Schema::getColumnListing('products'));

echo "\n--- Product Types ---\n";
print_r(DB::table('type_products')->get()->toArray());
