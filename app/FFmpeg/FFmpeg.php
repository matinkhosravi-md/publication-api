<?php

namespace App\FFmpeg;

use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FFmpeg
{
    /**
     * get length of a media
     * @param $file
     * @return string
     */
    public static function getLength($file)
    {
        $length = shell_exec("ffmpeg -i " . $file . " 2>&1 | grep Duration | awk '{print $2}' | tr -d ,");

        return substr($length, 0, strpos($length, "."));
    }

    /**
     * @param $attribute
     * @param $file
     * @return string
     */
    public static function createSample($attribute, $file)
    {
        $ext = pathinfo($file, PATHINFO_EXTENSION);

        $newFileName = date('YmdHis') . uniqid() . '.' . $ext;

        $output = filesDirectory()  .$attribute["type"] . 's/' . $attribute["episode_id"] .'/' . $newFileName;

        $cut = shell_exec("ffmpeg -i " . $file . " -ss " . 0 . " -t " . 90 . ' -strict -2 ' . $output);

        return $newFileName;
    }

    /*
     * convert videos to hls for multi qualities and streaming
     */
    public static function hlsConvert($product, $fileName, $outputPath)
    {
        $sampleFilePath = filesDirectory() . $product["type"] . 's/' . $product["episode_id"] . '/' . $fileName;

        shell_exec(
            'ffmpeg -i '
            . $sampleFilePath . ' -vf scale=w=640:h=360:force_original_aspect_ratio=decrease -c:a aac -ar 48000 -c:v h264 -profile:v main -crf 20 -sc_threshold 0 -g 48 -keyint_min 48 -hls_list_size 0 -hls_time 4 -b:v 800k -maxrate 856k -bufsize 1200k -b:a 96k -strict -2 -hls_segment_filename '
            . $outputPath . '360p_%03d.ts '
            . $outputPath . '360p.m3u8 -vf scale=w=842:h=480:force_original_aspect_ratio=decrease -c:a aac -ar 48000 -c:v h264 -profile:v main -crf 20 -sc_threshold 0 -g 48 -keyint_min 48 -hls_list_size 0 -hls_time 4 -b:v 1400k -maxrate 1498k -bufsize 2100k -b:a 128k -strict -2 -hls_segment_filename '
            . $outputPath . '480p_%03d.ts '
            . $outputPath . '480p.m3u8 -vf scale=w=1280:h=720:force_original_aspect_ratio=decrease -c:a aac -ar 48000 -c:v h264 -profile:v main -crf 20 -sc_threshold 0 -g 48 -keyint_min 48 -hls_list_size 0 -hls_time 4 -b:v 2800k -maxrate 2996k -bufsize 4200k -b:a 128k -strict -2 -hls_segment_filename '
            . $outputPath . '720p_%03d.ts '
            . $outputPath . '720p.m3u8 -vf scale=w=1920:h=1080:force_original_aspect_ratio=decrease -c:a aac -ar 48000 -c:v h264 -profile:v main -crf 20 -sc_threshold 0 -g 48 -keyint_min 48 -hls_list_size 0 -hls_time 4 -b:v 5000k -maxrate 5350k -bufsize 7500k -b:a 192k -strict -2 -hls_segment_filename '
            . $outputPath . '1080p_%03d.ts '
            . $outputPath . '1080p.m3u8'
        );


        return true;
    }

    /*
     * convert sounds to hls for multi qualities and streaming
     */
    public static function hlsConvertSound($product, $fileName, $outputPath)
    {
        $sampleFilePath = filesDirectory() . '/' . $product->type . 's/' . $product->id . '/' . $fileName;

        shell_exec('ffmpeg -i ' . $sampleFilePath . ' -c:a libmp3lame -b:a 256k -map 0:0 -f segment -segment_time 10 -segment_list ' . $outputPath . 'list.m3u8 -segment_format mp3 ' . $outputPath . '"x%03d.mp3"');

        return true;
    }
}
