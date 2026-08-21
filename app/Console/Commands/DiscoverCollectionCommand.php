<?php

namespace App\Console\Commands;

use App\Jobs\DiscoverSourceCollection;
use App\Models\SourceCollection;
use Illuminate\Console\Command;

class DiscoverCollectionCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'political:discover {collection}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crawl election index collection and discover candidate pages';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // GP - 21-08-2026 code comment - Discover collection command execution
        
        $collectionId = $this->argument('collection');
        $collection = SourceCollection::find($collectionId);

        if (!$collection) {
            $this->error("Collection with ID {$collectionId} not found.");
            return Command::FAILURE;
        }

        $this->info("Dispatching discovery job for collection: {$collection->name}...");
        DiscoverSourceCollection::dispatch($collection->id);

        $this->info("Job dispatched. Check queues or background tasks.");
        return Command::SUCCESS;
    }
}
