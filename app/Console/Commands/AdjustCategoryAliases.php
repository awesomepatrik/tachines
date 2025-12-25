<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;

class AdjustCategoryAliases extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'category:aliases';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Adjust Category aliases for syncing';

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
        $categories = Category::withTrashed()->get();

        foreach ($categories as $category) {

            if (is_null($category->alias)) {
                $name = $this->getResult($category);
                $category->alias = $name;
                $category->save();
            }
        }

        $this->info('Done!');
    }


    private function getResult($category)
    {

        $finalResult = '';
        $result = [];
        $category_id = $category->id;

        do {
            $proceed = true;
            $item = Category::withTrashed()
                ->where('id', $category_id)->first();

            if (is_null($item->parent_id)) {

                $result[] = $item->name;
                $proceed = false;
            } else {
                $result[] = $item->name;
                $category_id = $item->parent_id;

            }
        } while ($proceed);


        foreach (array_reverse($result) as $key => $value) {
            if ($key == 0)
                $finalResult = $value;
            else
                $finalResult = $finalResult . ' - ' . $value;

        }


        return $finalResult;

    }
}
