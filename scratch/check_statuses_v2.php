<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Bill;

$statuses = Bill::select('status')->distinct()->get();
foreach($statuses as $s) {
    echo "Status in DB: " . $s->status . "\n";
}
