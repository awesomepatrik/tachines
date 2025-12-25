<?php

namespace Database\Factories;

use Faker\Generator as Faker;
use App\Models\Advertisement;
use App\Models\Category;
use App\Models\AdvertisementDetails;
use App\Models\AdvertisementImages;
use App\Models\Brand;

$factory->define(Advertisement::class, function (Faker $faker) {
    return [
        'user_id' => 2,
        'category_id' => 1,
        'brand_id' => 1,
        'year' => '2021',
        'mileage' => $faker->randomFloat(0),
        'location' => $faker->address,
        'weight' => $faker->randomFloat(0),
        // 'brand' => $faker->words(6, true),
        'model' => $faker->words(6, true),
        'stelnr' => $faker->words(6, true),
        'refnr' => $faker->words(6, true),
        'aksel' => $faker->words(6, true),
        'price' => $faker->randomFloat(2),
        'date_registered' => $faker->dateTime(now()),
        'description' => $faker->sentence(6,true)
    ];
});

$factory->define(AdvertisementDetails::class, function (Faker $faker) {
    return [
        'category_detail_id' => 1,
        'label' => $faker->words(6, true),
        'value' => $faker->words(6, true)
    ];
});

$factory->define(AdvertisementImages::class, function (Faker $faker) {
    return [
        'image_url' => 'https://source.unsplash.com/random'
    ];
});

$factory->define(Brand::class, function (Faker $faker) {
    return [
        'id' => 1,
        'name' => $faker->words(6, true)
    ];
});

$factory->define(Category::class, function (Faker $faker) {
    return [
        'id' => 1,
        'parent_id' => $faker->randomDigit(),
        'name' => $faker->words(6, true),
        'image' => 'https://source.unsplash.com/random'
    ];
});
