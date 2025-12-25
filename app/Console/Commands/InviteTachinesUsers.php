<?php

namespace App\Console\Commands;

use App\Jobs\JobSendUserResetLink;
use App\Models\UserInvitation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;

class InviteTachinesUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invite:users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Invite Tachines Users';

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
        $users = UserInvitation::where('activated', false)->get();

        $jobs = [];
        foreach ($users as $user){

            //for testing purpose
            //if($user->email != 'awesomepatrik22@gmail.com') continue;

            $jobs[] = new JobSendUserResetLink($user->email);
        }

        if(count($jobs) > 0){
            Bus::chain($jobs)->dispatch();
            $this->info('Invations Sent!');
        }else{
            $this->info('No pending for invitation found!');
        }

    }
}
