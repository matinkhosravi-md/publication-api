<?php

namespace App\Services\BulkImport;

use RuntimeException;
use ZipArchive;

class Archive
{
    public static function safePath(string $path): bool
    {
        return $path !== '' && !preg_match('~[\\\\\x00-\x1f:]|^/|(^|/)\.\.?(/|$)~u', $path);
    }

    /** Extract regular files only into a new, private directory. Never extractTo(). */
    public function extract(string $zipPath, string $destination): array
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            throw new RuntimeException('فایل ZIP معتبر نیست.');
        }
        try {
            if ($zip->numFiles > config('bulk_import.max_entries')) {
                throw new RuntimeException('تعداد فایل‌های ZIP بیش از حد مجاز است.');
            }
            $total = 0;
            $entries = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $name = $stat['name'];
                $os = $attributes = 0;
                $zip->getExternalAttributesIndex($i, $os, $attributes);
                $mode = ($attributes >> 16) & 0170000;
                if (!self::safePath(rtrim($name, '/')) || ($mode && !in_array($mode, [0100000, 0040000]))) {
                    throw new RuntimeException('مسیر یا نوع فایل غیرمجاز در ZIP.');
                }
                if (substr($name, -1) === '/') continue;
                if (isset($entries[$name])) throw new RuntimeException('نام فایل تکراری در ZIP.');
                $total += $stat['size'];
                if ($total > config('bulk_import.max_uncompressed_bytes')) {
                    throw new RuntimeException('حجم استخراج‌شده بیش از حد مجاز است.');
                }
                $entries[$name] = $stat['size'];
            }
            $files = [];
            foreach ($entries as $name => $size) {
                if (strpos($name, '__MACOSX/') === 0 || basename($name) === '.DS_Store') continue;
                $target = $destination . '/' . $name;
                if (!is_dir(dirname($target)) && !mkdir(dirname($target), 0700, true)) {
                    throw new RuntimeException('ساخت پوشه موقت ناموفق بود.');
                }
                $input = $zip->getStream($name);
                $output = fopen($target, 'xb');
                if (!$input || !$output) {
                    if (is_resource($input)) fclose($input);
                    if (is_resource($output)) fclose($output);
                    throw new RuntimeException('خواندن فایل ZIP ناموفق بود.');
                }
                try {
                    $copied = stream_copy_to_stream($input, $output, $size + 1);
                    if ($copied !== $size) throw new RuntimeException('حجم فایل استخراج‌شده معتبر نیست.');
                } finally {
                    fclose($input);
                    fclose($output);
                }
                $files[] = $name;
            }
            return $files;
        } finally {
            $zip->close();
        }
    }
}
