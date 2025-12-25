<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Category::truncate();


        Category::updateOrCreate(
            ['name' => 'Agriculture'],
            ['name' => 'Agriculture', 'lbb_category' => 'Landbrug']
        );

        $construction = Category::updateOrCreate(
            ['name' => 'Construction'],
            ['name' => 'Construction', 'lbb_category' => 'Entreprenør']
        );

        Category::updateOrCreate(
            ['name' => 'Cranes'],
            ['name' => 'Cranes', 'parent_id' => $construction->id, 'lbb_category' => 'Kran']
        );

        $materialHandling = Category::updateOrCreate(
            ['name' => 'Material Handling'],
            ['name' => 'Material Handling']
        );

        Category::updateOrCreate(
            ['name' => 'Forklifts'],
            ['name' => 'Forklifts', 'parent_id' => $materialHandling->id, 'lbb_category' => 'Forklift']
        );

        $transport = Category::updateOrCreate(
            ['name' => 'Transport'],
            ['name' => 'Transport']
        );

        Category::updateOrCreate(
            ['name' => 'Bus'],
            ['name' => 'Bus', 'parent_id' => $transport->id,'lbb_category' => 'Bus']
        );

        Category::updateOrCreate(
            ['name' => 'Trucks'],
            ['name' => 'Trucks', 'parent_id' => $transport->id, 'lbb_category' => 'Lastbil']
        );

        Category::updateOrCreate(
            ['name' => 'Tractor Units'],
            ['name' => 'Tractor Units', 'parent_id' => $transport->id, 'lbb_category' => 'Tractor']
        );

        Category::updateOrCreate(
            ['name' => 'Trailers'],
            ['name' => 'Trailers', 'parent_id' => $transport->id,'lbb_category' => 'Semi-Trailer']
        );

        Category::updateOrCreate(
            ['name' => 'Vans'],
            ['name' => 'Vans', 'parent_id' => $transport->id, 'lbb_category' => 'Varebil']
        );

        Category::updateOrCreate(
            ['name' => 'Semi-trailers'],
            ['name' => 'Semi-trailers', 'parent_id' => $transport->id, 'lbb_category' => 'Trailer']
        );

        Category::updateOrCreate(
            ['name' => 'Forestry Equipment'],
            ['name' => 'Forestry Equipment', 'lbb_category' => 'Skovbrug']
        );

        Category::updateOrCreate(
            ['name' => 'Diverse'],
            ['name' => 'Diverse']
        );
    }
}
