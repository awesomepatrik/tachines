<?php

namespace App\Console\Commands;

use App\Models\Advertisement;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class UpdateSlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Slugs for categories';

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
        $advertisements = Advertisement::withTrashed()->get();
        foreach ($advertisements as $advertisement){
            $advertisement->slug = 'lastbil-v'. $advertisement->id;
            $advertisement->save();
        }

        $this->info('slugs created!');
    }
}
