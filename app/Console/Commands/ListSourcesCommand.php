<?php

namespace App\Console\Commands;

use App\Models\Source;
use Illuminate\Console\Command;

class ListSourcesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'political:source:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all registered data sources';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // GP - 21-08-2026 code comment - List all data sources command
        
        $sources = Source::all();
        if ($sources->isEmpty()) {
            $this->warn("No sources registered.");
            return Command::SUCCESS;
        }

        $this->table(['ID', 'Name', 'Slug', 'Type', 'Active'], $sources->map(fn($s) => [
            $s->id, $s->name, $s->slug, $s->source_type, $s->is_active ? 'Yes' : 'No'
        ]));

        return Command::SUCCESS;
    }
}
