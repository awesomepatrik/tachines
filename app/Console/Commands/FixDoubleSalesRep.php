<?php

namespace App\Console\Commands;

use App\Models\SalesRep;
use App\Models\User;
use Illuminate\Console\Command;

class FixDoubleSalesRep extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:salesrep';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $salesRep = SalesRep::withTrashed()->get();

        foreach ($salesRep as $item){
            $salesRepDealer = User::query()->where('id',$item->dealer_id)->first();
            if(!isset($salesRepDealer)){
                $item->forceDelete();
            }
        }

        $this->info('Done Fixing!');
    }
}
