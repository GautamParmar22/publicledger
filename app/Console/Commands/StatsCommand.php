<?php

namespace App\Console\Commands;

use App\Models\Person;
use App\Models\Declaration;
use App\Models\Asset;
use App\Models\Property;
use App\Models\Liability;
use App\Models\SecurityHolding;
use Illuminate\Console\Command;

class StatsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'political:stats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Print database statistics for imported public figures';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // GP - 21-08-2026 code comment - Show database statistics command
        
        $peopleCount = Person::count();
        $declarationsCount = Declaration::count();
        
        $totalMovable = Asset::sum('declared_value');
        $totalImmovable = Property::sum('declared_value');
        $totalSecurities = SecurityHolding::sum('declared_value');
        $totalLiabilities = Liability::sum('outstanding_amount');

        $this->info("=== POLITICAL DATA INTELLIGENCE PLATFORM ===");
        $this->line("Politicians in DB: " . $peopleCount);
        $this->line("Declarations/Affidavits parsed: " . $declarationsCount);
        $this->line("--------------------------------------------");
        $this->line("Total Declared Movable Assets: ₹ " . number_format($totalMovable, 2));
        $this->line("Total Declared Immovable Properties: ₹ " . number_format($totalImmovable, 2));
        $this->line("Total Declared Securities Holdings: ₹ " . number_format($totalSecurities, 2));
        $this->line("Total Declared Liabilities: ₹ " . number_format($totalLiabilities, 2));
        $this->info("============================================");

        return Command::SUCCESS;
    }
}
