<?php
/**
 * Created by PhpStorm.
 * User: PATRICK
 * Date: 3/22/2022
 * Time: 12:11 PM
 */

namespace App\DataSource;


use Illuminate\Support\Facades\Storage;

class AdvertisementImage
{
    public function download($src,$advertisement,$key)
    {
        $filePath = 'advertisement/'. $advertisement->user->slug.'/'. $advertisement->slug.'/'.$key;
        if (Storage::disk('s3')->exists($filePath)) {
            Storage::disk('s3')->delete($filePath);
        }

        $url = urldecode(trim($src));

        Storage::disk('s3')->put($filePath, file_get_contents($url));
        $resultPath = Storage::disk('s3')->url($filePath);
        return $resultPath;
    }
}