<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;

class ModelsYearStartInit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'models:year-start-init';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Init some models';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        TreasuryBillingCodesSequential::where('id', '>=', 1)
        ->update([
            'sequential' => 101,
        ]);

        return 0;
    }
}
