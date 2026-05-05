<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

try {
    // 1. Create coupons table
    if (!Schema::hasTable('coupons')) {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['fixed', 'percent']);
            $table->double('value');
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });
        echo "Created 'coupons' table.\n";
        
        // Add some sample coupons
        DB::table('coupons')->insert([
            ['code' => 'LAPTOP10', 'type' => 'percent', 'value' => 10, 'expiry_date' => '2026-12-31'],
            ['code' => 'GIAM500', 'type' => 'fixed', 'value' => 500000, 'expiry_date' => '2026-12-31'],
        ]);
    }

    // 2. Add columns to bills table
    Schema::table('bills', function (Blueprint $table) {
        if (!Schema::hasColumn('bills', 'shipping_fee')) {
            $table->double('shipping_fee')->default(0)->after('total');
        }
        if (!Schema::hasColumn('bills', 'discount')) {
            $table->double('discount')->default(0)->after('shipping_fee');
        }
        if (!Schema::hasColumn('bills', 'coupon_code')) {
            $table->string('coupon_code')->nullable()->after('discount');
        }
    });
    echo "Updated 'bills' table with shipping and discount columns.\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
