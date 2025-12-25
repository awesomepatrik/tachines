<?php

namespace App\Console\Commands;

use App\DataSource\XMLFeed;
use App\Jobs\JobSyncXml;
use App\Models\Advertisement;
use App\Models\SyncData;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Illuminate\Bus\Batch;

class SyncXml extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:xml {id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync XML from API Engine';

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
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $data = SyncData::with('dealer')->where('id', $this->argument('id'))->first();

        $xmlFeed = new XMLFeed();
        $downloadTries = 1;

        $isFetch = false;
        do {
            try {
                if ($downloadTries == 5) {
                    $this->info('Unable to download xml');
                    $isFetch = true;
                } else {
                    $xmlFeed->download($data);
                    $isFetch = true;
                }

            } catch (\Exception $e) {
                $this->info($e->getMessage());
                $downloadTries++;
            }
        } while ($isFetch == false);

        if (isset($data)) {

            Advertisement::withTrashed()
                ->where('user_id', $data->user_id)
                ->where('auto', true)
                ->delete();

            $jobs = [];
            $xml_array = $xmlFeed->retrieve($data);
            $limit = 500;
            if (count($xml_array) > $limit) {
                $offset = 0;

                foreach (array_chunk($xml_array, $limit) as $key => $chunkItem) {
                    $jobs[] = new JobSyncXml($offset, count($chunkItem), $data);
                    $offset = $offset + count($chunkItem);
                }

                try {
                    Bus::chain($jobs)->dispatch();
                } catch (Throwable $e) {
                    Log::error($e);
                }

            } else {

                try {
                    $job = new JobSyncXml(0, count($xml_array), $data);
                    Bus::dispatch($job);
                } catch (Throwable $e) {
                    Log::error($e);
                }
            }

            $this->info('Synced');
        } else {
            $this->info('Data not found!');
        }
    }

}
