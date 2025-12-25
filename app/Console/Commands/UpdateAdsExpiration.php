<?php

namespace App\Console\Commands;

use App\Models\Payments;
use App\Models\Advertisement;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateAdsExpiration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'adsexpiration:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Ads Expiration';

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
        $payments = Payments::where('expired', 0)->where('ref_no', '!=', '0')->get();
        foreach ($payments as $payment) {
            if (Carbon::now()->format('Y-m-d') > date('Y-m-d', strtotime($payment->expiration_date))) {
                $adspayment = Payments::updateOrCreate(
                    ['id' => $payment->id],
                    ['expired' => 1]
                );
                $adspayment->save();
                
                $ads = Advertisement::updateOrCreate(
                    ['id' => $payment->advertisement_id],
                    ['boosted' => 1]
                );
                $ads->save();
            }
        }

        $this->info('Ads Expiration Updated');
    }
}
