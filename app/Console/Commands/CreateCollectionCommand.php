<?php

namespace App\Console\Commands;

use App\Models\Source;
use App\Models\SourceCollection;
use Illuminate\Console\Command;

class CreateCollectionCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'political:collection:create {name} {url}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Register a new election candidate listing URL as a collection';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // GP - 21-08-2026 code comment - Create source collection command
        
        $name = $this->argument('name');
        $url = $this->argument('url');

        $source = Source::firstOrCreate([
            'slug' => 'myneta'
        ], [
            'name' => 'MyNeta',
            'source_type' => 'myneta',
            'base_url' => 'https://myneta.info',
            'is_official' => false,
            'is_active' => true
        ]);

        $collection = SourceCollection::create([
            'source_id' => $source->id,
            'name' => $name,
            'collection_type' => 'index_page',
            'index_url' => $url,
            'status' => 'pending'
        ]);

        $this->info("Successfully registered collection: {$collection->name} (ID: {$collection->id})");
        return Command::SUCCESS;
    }
}
