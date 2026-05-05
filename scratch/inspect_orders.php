<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "Customer table columns:\n";
print_r(Schema::getColumnListing('customer'));

echo "\nBills table columns:\n";
print_r(Schema::getColumnListing('bills'));

echo "\nSample data from customer table:\n";
print_r(DB::table('customer')->take(1)->get()->toArray());
