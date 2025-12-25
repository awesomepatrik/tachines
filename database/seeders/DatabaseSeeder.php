<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Country;
use App\Models\CronFrequency;
use App\Models\SyncData;
use App\Models\User;
use App\Models\UserType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Advertisement;
use App\Models\AdvertisementDetails;
use App\Models\AdvertisementImages;
use App\Models\PaymentPackage;
use App\Models\PaymentType;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\UserOld::factory(10)->create();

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

        Brand::updateOrcreate(
            ['name' => 'Unknown Brand'],
            ['name' => 'Unknown Brand']
        );

        PaymentPackage::updateOrcreate(
            [
                'name' => 'Ads Payment - 60 days',
                'api_price_id' => 'price_1IfmUSI61HelO1GkHDXTgwTD',
                'price' => '100',
                'currency' => 'USD',
                'monthly_duration' => '2',
                'status' => '1'
            ],
            [
                'name' => 'Ads Payment - 60 days',
                'api_price_id' => 'price_1IfmUSI61HelO1GkHDXTgwTD',
                'price' => '100',
                'currency' => 'USD',
                'monthly_duration' => '2',
                'status' => '1'
            ]
        );

        PaymentPackage::updateOrcreate(
            [
                'name' => 'Ads Payment - 30 days',
                'api_price_id' => 'price_1IfjuSI61HelO1GkDpWW883s',
                'price' => '50',
                'currency' => 'USD',
                'monthly_duration' => '1',
                'status' => '1'
            ],
            [
                'name' => 'Ads Payment - 30 days',
                'api_price_id' => 'price_1IfjuSI61HelO1GkDpWW883s',
                'price' => '50',
                'currency' => 'USD',
                'monthly_duration' => '1',
                'status' => '1'
            ]
        );

        PaymentType::updateOrcreate(
            ['name' => 'Credit Card'],
            ['name' => 'Credit Card']
        );

        $country = Country::updateOrCreate(
            ['code' => 'DK', 'name' => 'Denmark'],
            ['code' => 'DK', 'name' => 'Denmark', 'currency_id' => 1]
        );


        UserType::truncate();

        UserType::updateOrcreate(
            ['type' => 'Buyer'],
            ['type' => 'Buyer']
        );

        $dealer = UserType::updateOrcreate(
            ['type' => 'Dealer'],
            ['type' => 'Dealer']
        );

        UserType::updateOrcreate(
            ['type' => 'Admin'],
            ['type' => 'Admin']
        );

        $user = User::updateOrCreate(
            ['email' => 'BrugteLKW@hessel.dk'],
            ['last_name' => 'Sample' , 'first_name' => 'Dealer' , 'company_name' => 'Ejner Hessel Lastbiler', 'email' => 'BrugteLKW@hessel.dk', 'phone' => '4572116100', 'password' => bcrypt('password'), 'country_id' => $country->id, 'type' => $dealer->id]
        );

        User::updateOrCreate(
            ['email' => 'super@user.com'],
            [
                'last_name' => 'Super', 'first_name' => 'User', 'email' => 'super@user.com', 'phone' => '2821158', 'password' => bcrypt('S3cur3me2021'), 'country_id' => $country->id, 'type' => 3,
                'photo' => 'https://assets.rebelmouse.io/eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpbWFnZSI6Imh0dHBzOi8vbWVkaWEucmJsLm1zL2ltYWdlP3U9JTJGZmlsZXMlMkYyMDE3JTJGMDMlMkYwOSUyRjYzNjI0NjkxNjg3MTY0NTA5NjMxMzA5NDYwMV9DdWdMb2I2VzhBUXlMRU0uanBnJmhvPWh0dHBzJTNBJTJGJTJGYXo2MTY1Nzgudm8ubXNlY25kLm5ldCZzPTc1MSZoPTlkYzI5NGY3OWM0YzFmNzYxYTA0OTEwNWU4ZWNjNzUyY2ZlZDk4NzU4ZTc5NzRiNjhkYWQ2YWMzNGY5YTJjY2Mmc2l6ZT05ODB4JmM9MTk3NjM2ODkwNCIsImV4cGlyZXNfYXQiOjE2ODI5MDMwMTZ9.91w-Z2RleeiK7oNzbhPa_4o6x4HLMpbZXiU35lNap7A/img.jpg?width=300&height=300'
            ]
        );

        CronFrequency::updateOrCreate(
            ['frequency' => 'Daily'],
            ['frequency' => 'Daily', 'cron_text' => '0 0 * * *']
        );

        CronFrequency::updateOrCreate(
            ['frequency' => 'Hourly'],
            ['frequency' => 'Hourly', 'cron_text' => '0 */1 * * *']
        );

        CronFrequency::updateOrCreate(
            ['frequency' => 'Every 30 minutes'],
            ['frequency' => 'Every 30 minutes', 'cron_text' => '*/30 * * * *']
        );

        SyncData::updateOrcreate(
            ['user_id' => $user->id],
            [
                'user_id' => $user->id,
                'cron_id' => 1,
                'sync_url' => 'https://dtm-api.com/storage/converted_data/ejner-hessel-lastbiler.xml',
            ]
        );

        // Brand & Category
        //        factory(Brand::class, 1)->create();
        //        factory(Category::class, 1)->create();
        //
        //        // Advertisement
        //        factory(Advertisement::class, 10)->create()->each(function ($Advertisement) {
        //            $AdvertisementDetails = factory(AdvertisementDetails::class, 1)->make();
        //            $AdvertisementImages = factory(AdvertisementImages::class, 5)->make();
        //
        //            $Advertisement->details()->saveMany($AdvertisementDetails);
        //            $Advertisement->images()->saveMany($AdvertisementImages);
        //        });
    }
}
