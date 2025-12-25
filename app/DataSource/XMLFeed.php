<?php
/**
 * Created by PhpStorm.
 * User: PATRICK
 * Date: 6/11/2021
 * Time: 7:08 PM
 */

namespace App\DataSource;

use App\Models\SyncData;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client as GuzzleHttpClient;
use SimpleXMLElement;
use Prewk\XmlStringStreamer;
use Prewk\XmlStringStreamer\Parser\StringWalker;
use Prewk\XmlStringStreamer\Stream\File;

class XMLFeed
{
    public function download(SyncData $syncData)
    {

        $file = 'Dealer-' . $syncData->user_id . '-' . $syncData->id;
        if (Storage::disk('s3')->exists('xml/'.$file)) {
            Storage::disk('s3')->delete('xml/'.$file);
        }

        $url = urldecode(trim($syncData->sync_url));
        Storage::disk('s3')->put('xml/'.$file, file_get_contents($url));

//        $guzzle = new GuzzleHttpClient();
//        $resource = fopen(Storage::disk('s3')->put('xml/'.$file, file_get_contents($url)), 'w');
//        $stream = \GuzzleHttp\Psr7\stream_for($resource);
//        $guzzle->get($url, ['timeout' => 0, 'headers' => ['User-Agent' => 'Agent/Fix'], 'sink' => $stream]);
    }

    public function retrieve(SyncData $data){
        $file = 'Dealer-' . $data->user_id . '-' . $data->id;


        if (Storage::disk('s3')->exists('xml/'.$file)) {

            try{

                $xml_file = Storage::disk('s3')->get('xml/'.$file);
                $xml_text = mb_convert_encoding($xml_file, 'UTF-8');

                // where $xml_string is the XML data you'd like to use (a well-formatted XML string). If retrieving from an external source, you can use file_get_contents to retrieve the data and populate this variable.
                $xml = simplexml_load_string($xml_text, 'SimpleXMLElement', LIBXML_COMPACT | LIBXML_PARSEHUGE);
                // convert the XML string to JSON
                $xml_json = json_encode($xml);
                // convert the JSON-encoded string to a PHP variable
                $xml_array = json_decode($xml_json, true);

            }catch (\Exception $e){
                Log::error($e);
                return false;
            }

            return $xml_array["emne"];
        }
    }

    public function retrieveWithChunk(SyncData $data){
        $xml_array = [];
        $file = 'Dealer-' . $data->user_id . '-' . $data->id.'.xml';
        if (Storage::disk('s3')->exists($file)) {
            $options = array(
                "captureDepth" => 2
            );
            $filepath = Storage::disk('s3')->path($file);
            $stream = new File($filepath, 1024);

            $parser = new StringWalker($options);
            $streamer = new XmlStringStreamer($parser, $stream);
            // Iterate through the `<customer>` nodes

            while ($node = $streamer->getNode()) {
                $item = simplexml_load_string($node);
                $xml_json = json_encode($item);
                // convert the JSON-encoded string to a PHP variable
                $xml_item = json_decode($xml_json, true);
                $xml_array[] = $xml_item;
            }
        }
        return $xml_array;
    }


}