<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class CreateMongoIndexes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:mongo-indexes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create MongoDB indexes for the products collection';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating MongoDB indexes...');

        Schema::connection('mongodb')->table('products', function ($collection) {
            $collection->dropIndex('name_text'); // Drop existing index from tinker
            $collection->index(['name' => 'text', 'sku' => 'text']);
            $collection->index('category_id');
            $collection->index('price');
        });

        $this->info('MongoDB indexes created successfully.');
    }
}
