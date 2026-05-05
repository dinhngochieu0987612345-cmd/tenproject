<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Food;

class CleanDuplicates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clean-duplicates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove duplicate products and foods based on name';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Cleaning duplicate products...');
        $deletedProducts = $this->cleanTable('products', 'name');
        $this->info("Deleted $deletedProducts duplicate products.");

        $this->info('Cleaning duplicate foods...');
        $deletedFoods = $this->cleanTable('t_food', 'name');
        $this->info("Deleted $deletedFoods duplicate foods.");

        $this->info('Done!');
    }

    private function cleanTable($tableName, $columnName)
    {
        // Find duplicates
        $duplicates = DB::table($tableName)
            ->select($columnName)
            ->selectRaw('MIN(id) as min_id')
            ->selectRaw('COUNT(*) as count')
            ->groupBy($columnName)
            ->havingRaw('COUNT(*) > 1')
            ->get();

        $deletedCount = 0;

        foreach ($duplicates as $duplicate) {
            // Delete all records with the same name EXCEPT the one with min_id
            $deleted = DB::table($tableName)
                ->where($columnName, $duplicate->{$columnName})
                ->where('id', '!=', $duplicate->min_id)
                ->delete();
                
            $deletedCount += $deleted;
        }

        return $deletedCount;
    }
}
