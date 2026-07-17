<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateDailyLowStockReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Generating daily low stock report.");
        
        $lowStockProducts = Product::where('stock', '<', 10)->get();
        
        if ($lowStockProducts->isEmpty()) {
            Log::info("No low stock products found.");
            return;
        }

        // Mock generating CSV and emailing it to admin
        Log::info("Found {$lowStockProducts->count()} low stock products. Report generated.");
    }
}
