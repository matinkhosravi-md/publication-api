<?php

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

if (!function_exists('config_path')) {
    /**
     * Get the configuration path.
     *
     * @param string $path
     *
     * @return string
     */
    function config_path($path = '')
    {
        return app()->basePath() . '/config' . ($path ? '/' . $path : $path);
    }
}

if (!function_exists('generate_otp')) {
    /**
     * Generate random OTP
     *
     * @param int $length
     *
     * @return string
     */
    function generate_otp(int $length = 6)
    {
        $pool = '0123456789';

        do {
            $code = substr(str_shuffle(str_repeat($pool, $length)), 0, $length);
        } while (strlen((string)((int)$code)) < $length);

        return $code;
    }
}

if (!function_exists('generate_qrCode')) {
    /**
     * Generate random OTP
     *
     * @param string $code
     * @return string
     */
    function generate_qrCode(string $code): string
    {
        $imagePath = "qrcodes/" . $code . "/" . $code . Carbon::now() . ".png";
        QrCode::format('png')
//            ->merge('path-to-image.png')
            ->generate($code, public_path($imagePath));
        return $imagePath;
    }
}
if (!function_exists('success')) {
    /**
     * Return successful response from the application.
     *
     * @param string $message
     * @param null $object
     * @param int $status
     *
     * @return JsonResponse
     */
    function success(string $message = '', $object = null, int $status = 200)
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $object], $status);
    }
}

if (!function_exists('failed')) {
    /**
     * Return failed response from the application.
     *
     * @param string $message
     * @param int $status
     *
     * @return JsonResponse
     */
    function failed(string $message = '', int $status = 500)
    {
        return response()->json(['success' => false, 'message' => $message, 'statusCode' => $status], $status);
    }
}

if (!function_exists('uploadFile')) {
    /**
     * Return failed response from the application.
     *
     *
     * @param \Illuminate\Filesystem\Filesystem $filesystem
     * @param null $folder
     * @return string
     */
    function uploadFile(\Illuminate\Filesystem\Filesystem $filesystem, $folder = null)
    {
        $upload = request()->file('file');
        $year = Carbon::now()->year;
        $month = Carbon::now()->month;
        $day = Carbon::now()->day;
        $date = $year . '-' . $month . '-' . $day;
        if ($folder != null)
            $filePath = "/upload/files/{$folder}/{$date}";
        else
            $filePath = "/upload/files/{$date}";

        File::makeDirectory(public_path($filePath), 0755, true, true);
        $filename = $upload->getClientOriginalName();
        if ($filesystem->exists(public_path("{$filePath}/{$filename}"))) {
            $filename = Carbon::now()->timestamp . "-{$filename}";
        }
        $upload->move(public_path($filePath), $filename);
        return "{$filePath}/{$filename}";
    }
}


if (!function_exists('uploadFileBase64')) {
    /**
     * Return failed response from the application.
     *
     *
     * @return string
     */
    function uploadFileBase64($folder = null, ?string $payload = null, ?array &$createdFiles = null)
    {
        $raw = $payload ?? request()->input('file');

// فرانت شما images می‌فرسته
        if (!$raw) {
            $raw = request()->input('images');
            if (is_array($raw)) {
                $raw = $raw[0] ?? '';
            }
        }

        $raw = trim((string) $raw);
        if ($raw === '') {
            throw new \RuntimeException('uploadFileBase64: empty file payload');
        }
        $now = Carbon::now();
        $date = $now->year . '-' . $now->month . '-' . $now->day;

        $mime = null;
        $base64 = $raw;

        // اگر فرمت data-uri بود: data:<mime>;base64,<data>
        if (preg_match('/^data:([^;]+);base64,(.*)$/', $raw, $m)) {
            $mime = strtolower(trim($m[1]));
            $base64 = $m[2];
        }

        $base64 = str_replace(' ', '+', $base64);

        // تعیین مسیر/نام فایل
        if ($folder != null) {
            $filePath = "/upload/files/{$folder}/{$date}";
            $ext = 'mp4';
        } else {
            $filePath = "/upload/files/gallery/{$date}";
            // از mime اگر بود، پسوند رو درست کن
            $ext = 'png';
            if ($mime === 'image/jpeg' || $mime === 'image/jpg') $ext = 'jpg';
            elseif ($mime === 'image/png') $ext = 'png';
            elseif ($mime === 'image/webp') $ext = 'webp';
        }

        $filename = Str::random(12) . '.' . $ext;

        File::makeDirectory(public_path($filePath), 0755, true, true);

        if (File::exists(public_path("{$filePath}/{$filename}"))) {
            $filename = Carbon::now()->timestamp . "-{$filename}";
        }

        $binary = base64_decode($base64, true);
        if ($binary === false || strlen($binary) === 0) {
            throw new \RuntimeException('uploadFileBase64: base64_decode failed');
        }

        $target = public_path("{$filePath}/{$filename}");
        if ($createdFiles !== null) $createdFiles[] = $target;
        $written = File::put($target, $binary);
        if ($written !== strlen($binary)) {
            throw new \RuntimeException('ذخیره تصویر محصول ناموفق بود.');
        }

        return "{$filePath}/{$filename}";
    }

    if (!function_exists('resizeImage')) {

        function resizeImage(\Illuminate\Http\Request $request, \Illuminate\Filesystem\Filesystem $filesystem)
        {
            $image = request()->file('file');
            $now = Carbon::now();
            $date = $now->year . '-' . $now->month . '-' . $now->day;
            $imagePath = "/upload/files/gallery/{$date}";
            File::makeDirectory(public_path($imagePath), 0755, true, true);
            $filename = $image->getClientOriginalName();
            $imageDetail = getDetailsOfImage($request);
            if ($filesystem->exists(public_path("{$imagePath}/{$filename}"))) {
                $filename = Carbon::now()->timestamp . "-{$filename}";
            }
            $image->move(public_path($imagePath), $filename);
            $input["extension"] = $imageDetail["extension"];
            $input["path"] = "{$imagePath}/{$filename}";
            $input["size"] = $imageDetail["size"];
            $input["dimension"] = $imageDetail["dimension"];
            return $input;
        }
    }

    if (!function_exists('resizeImageBase64')) {

        function resizeImageBase64($imageBase64)
        {
            $image = $imageBase64;
            $now = Carbon::now();
            $date = $now->year . '-' . $now->month . '-' . $now->day;
            $imagePath = "/upload/files/gallery/{$date}";
            File::makeDirectory(public_path($imagePath), 0755, true, true);
            $image = str_replace('data:image/jpg;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $imageName = $filename . 'png';
            if (File::exists(public_path("{$imagePath}/{$imageName}"))) {
                $imageName = Carbon::now()->timestamp . "-{$imageName}";
            }
            File::put(public_path("{$imagePath}/{$filename}"), base64_decode($image));
            $img = Image::make($imageBase64);
            $fileSize = $img->filesize();
            $fileSize /= 1000;
            $input["extension"] = 'png';
            $input["path"] = "{$imagePath}/{$filename}";
            $input["size"] = round($fileSize, 2) . ' ' . 'KB';
            $input["dimension"] = '500*500';
            return $input;
        }
    }


    if (!function_exists('filesDirectory')) {

        function filesDirectory()
        {
            return Storage::disk('products')->getDriver()->getAdapter()->getPathPrefix();
        }
    }
    if (!function_exists('filesDirectorySftp')) {

        function filesDirectorySftp()
        {
            return Storage::disk('remote-sftp')->getDriver()->getAdapter()->getPathPrefix();
        }
    }
    if (!function_exists('moveOutFileFromTmp')) {

        function moveOutFileFromTmp($attribute)
        {
            // 1) sanitize filename (ممکنه "tmp/intro.mp4" باشه)
            $srcName = (string) ($attribute['filename'] ?? '');
            $srcName = ltrim($srcName, '/');
            if (str_starts_with($srcName, 'tmp/')) {
                $srcName = substr($srcName, 4);
            }

            $type = (string) ($attribute['type'] ?? 'video');
            $episodeId = (int) ($attribute['episode_id'] ?? 0);

            // 2) new name
            $ext = pathinfo($srcName, PATHINFO_EXTENSION) ?: 'mp4';
            $newFileName = date('YmdHis') . uniqid() . '.' . $ext;

            // 3) run remote move script on storage
            $storageUser = env('SFTP_USERNAME', 'usr_dev');
            $storageHost = env('SFTP_HOST'); // همون 109.206.252.36
            $sshKey = env('STORAGE_SSH_KEY', '/home/webserver/.ssh/pnashr_storage');

            if (!$storageHost) {
                throw new \RuntimeException('SFTP_HOST is not set');
            }

            $target = $storageUser . '@' . $storageHost;

            $cmd = sprintf(
                'ssh -o LogLevel=ERROR -o IdentitiesOnly=yes -i %s -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null -o BatchMode=yes %s %s %d %s %s',
                escapeshellarg($sshKey),
                $target, // بدون quotes
                escapeshellarg('/usr/local/bin/pnashr_move_video_from_tmp.sh'),
                $episodeId,
                escapeshellarg($srcName),
                escapeshellarg($newFileName)
            );

            \Log::info('WHOAMI: ' . trim(shell_exec('whoami 2>&1')));
            \Log::info('SSH_KEY: ' . $sshKey);
            \Log::info('SSH_KEY_LS: ' . trim(shell_exec('ls -la ' . escapeshellarg($sshKey) . ' 2>&1')));
            \Log::info('SSH_KEY_PERMS: ' . trim(shell_exec('stat -c "%U %G %a %n" ' . escapeshellarg($sshKey) . ' 2>&1')));

// خیلی مهم: خود command رو لاگ کن
            \Log::info('SSH_CMD: ' . $cmd);

            exec($cmd . ' 2>&1', $out, $code);
            $output = trim(implode("\n", $out));

            $okLine = null;
            foreach (explode("\n", $output) as $line) {
                $line = trim($line);
                if (str_starts_with($line, 'OK:')) { $okLine = $line; break; }
            }

            if ($code !== 0 || !$okLine) {
                throw new \RuntimeException("remote_move_failed: code=$code output=$output");
            }
            return $newFileName;

        }

        /*
        function moveOutFileFromTmp($attribute)
        {
            File::makeDirectory(filesDirectory() . $attribute["type"] . 's/' . $attribute["episode_id"], 0777, true, true);
            $file = filesDirectory() . 'tmp/' . $attribute['filename'];

            $ext = pathinfo($file, PATHINFO_EXTENSION);


            $newFileName = date('YmdHis') . uniqid() . '.' . $ext;


            $newFile = filesDirectory() . $attribute['type'] . 's/' . $attribute["episode_id"] . '/' . $newFileName;


            $move = rename($file, $newFile);


            // also move images
//            $image = rtrim($attribute['image'], ',');
//
//            $images = explode(',', $image);
//
//            foreach ($images as $image) {
//                $imagePath = filesDirectory() . '/tmp-images/' . $image;
//
//                $newImage = filesDirectory() . $attribute['type'] . 's/' . 'product_' . $attribute['product_id'] . '/' . 'episode_' . $attribute["episode_id"] . '/' . $image;
//
//                rename($imagePath, $newImage);
//
//                $input["destinationPath"] = filesDirectory() . '/' . $attribute['type'] . 's/' . 'product_' . $attribute['product_id'] . '/' . 'episode_' . $attribute["episode_id"] . '/';
//
//                // save image with different sizes
//                foreach (Config::get('constants.options') as $size) {
//                    $input["width"] = $size;
//                    $input["height"] = $size;
//                    resizeImage($newImage, $input);
//                }
//
//            }

            return $newFileName;
        }
        */

    }

    if (!function_exists('normalizeTmpFilename')) {

        function normalizeTmpFilename(string $raw): string
        {
            $name = ltrim($raw, '/');
            if (str_starts_with($name, 'tmp/')) {
                $name = substr($name, 4);
            }

            if ($name === '' || strpos($name, "\0") !== false || str_contains($name, '..') || str_contains($name, '/')) {
                throw new \RuntimeException('Invalid tmp filename.');
            }

            if (basename($name) !== $name || !preg_match('/^[A-Za-z0-9._-]+$/', $name)) {
                throw new \RuntimeException('Unsafe tmp filename.');
            }

            return $name;
        }
    }

    if (!function_exists('runStorageScript')) {

        function runStorageScript(string $scriptPath, array $arguments = []): string
        {
            if (app()->bound('pnashr.storage_script_runner')) {
                $runner = app('pnashr.storage_script_runner');
                return (string) $runner($scriptPath, $arguments);
            }

            $storageUser = env('SFTP_USERNAME', 'usr_dev');
            $storageHost = env('SFTP_HOST');
            $sshKey = env('STORAGE_SSH_KEY', '/home/webserver/.ssh/pnashr_storage');

            if (!$storageHost) {
                throw new \RuntimeException('SFTP_HOST is not set');
            }

            $target = $storageUser . '@' . $storageHost;
            $parts = [
                'ssh',
                '-o', 'LogLevel=ERROR',
                '-o', 'IdentitiesOnly=yes',
                '-i', escapeshellarg($sshKey),
                '-o', 'StrictHostKeyChecking=no',
                '-o', 'UserKnownHostsFile=/dev/null',
                '-o', 'BatchMode=yes',
                escapeshellarg($target),
                escapeshellarg($scriptPath),
            ];

            foreach ($arguments as $argument) {
                if (!is_scalar($argument) && $argument !== null) {
                    throw new \InvalidArgumentException('Storage script argument must be scalar.');
                }
                $parts[] = escapeshellarg((string) $argument);
            }

            $cmd = implode(' ', $parts);
            exec($cmd . ' 2>&1', $out, $code);
            $output = trim(implode("\n", $out));

            if ($code !== 0 || !preg_match('/^OK:/m', $output)) {
                throw new \RuntimeException('remote_script_failed: code=' . $code . ' output=' . $output);
            }

            return $output;
        }
    }

    if (!function_exists('getDetailsOfImage')) {

        function getDetailsOfImage(\Illuminate\Http\Request $request)
        {
            $file = $request->file('file');
            $image["dimension"] = Image::make($file)->width() . '*' . Image::make($file)->height();
            $fileSize = Image::make($file)->filesize();
            $fileSize /= 1000;
            $image["size"] = round($fileSize, 2) . ' ' . 'KB';
            $image["extension"] = $file->getClientOriginalExtension();
            return $image;
        }
    }


}
