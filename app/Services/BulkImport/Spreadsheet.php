<?php

namespace App\Services\BulkImport;

use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;

class Spreadsheet
{
    public const HEADERS = [
        'نام محصول' => 'title', 'سرفصل' => 'chapter', 'نام فایل‌ها' => 'files',
        'نام فایل' => 'files', 'توضیحات' => 'description', 'قیمت' => 'price',
        'ناشر' => 'publisher_name', 'پدیدآورندگان' => 'creator_names',
        'پدیدآورنده' => 'creator_names', 'نقش' => 'role', 'دسته‌بندی' => 'category_names',
        'برچسب‌ها' => 'tag_names', 'شابک' => 'isbn', 'شابک۱۳' => 'isbn13',
        'شماره چاپ' => 'printing_number',
    ];

    public function read(string $root, array $files): array
    {
        $sheets = array_values(array_filter($files, function ($file) {
            return strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'xlsx';
        }));
        if (count($sheets) !== 1) throw new RuntimeException('ZIP باید دقیقاً یک فایل xlsx داشته باشد.');
        $path = $root . '/' . $sheets[0];
        if (filesize($path) > config('bulk_import.max_spreadsheet_bytes')) {
            throw new RuntimeException('حجم اکسل بیش از حد مجاز است.');
        }
        // XLSX is itself a ZIP: bound its expansion before the reader allocates memory.
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) throw new RuntimeException('اکسل معتبر نیست.');
        $size = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) $size += $zip->statIndex($i)['size'];
        $zip->close();
        if ($size > 50 * 1024 * 1024) throw new RuntimeException('محتوای اکسل بیش از حد مجاز است.');
        $reader = IOFactory::createReader('Xlsx');
        $info = $reader->listWorksheetInfo($path);
        if (count($info) !== 1 || $info[0]['totalRows'] > config('bulk_import.max_rows') + 1 || $info[0]['totalColumns'] > 20) {
            throw new RuntimeException('اکسل باید یک شیت، حداکثر ۲۰ ستون و تعداد ردیف مجاز داشته باشد.');
        }
        $reader->setReadDataOnly(true);
        $book = $reader->load($path);
        try {
            // Do not evaluate Excel formulas or external references.
            $rows = $book->getSheet(0)->toArray(null, false, false, false);
            return $this->parse($rows, $files, dirname($sheets[0]) === '.' ? '' : dirname($sheets[0]) . '/');
        } finally {
            $book->disconnectWorksheets();
        }
    }

    public static function numbers($value): string
    {
        return strtr(trim((string) $value), array_combine(
            preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY),
            str_split('01234567890123456789')
        ));
    }

    public static function split(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[,،]/u', $value)), 'strlen'));
    }

    public function parse(array $rows, array $files, string $prefix = ''): array
    {
        $headers = array_map(function ($v) {
            $v = trim((string) $v);
            return self::HEADERS[$v] ?? $v;
        }, array_shift($rows) ?? []);
        if (array_slice($headers, 0, 3) !== ['title', 'chapter', 'files'] || count($headers) !== count(array_unique($headers))) {
            throw new RuntimeException('سه ستون اول باید نام محصول، سرفصل و نام فایل‌ها باشند؛ ستون تکراری مجاز نیست.');
        }
        $products = [];
        $current = null;
        foreach ($rows as $index => $values) {
            $rowNumber = $index + 2;
            $row = [];
            foreach ($headers as $i => $header) $row[$header] = trim((string) ($values[$i] ?? ''));
            if (!count(array_filter($row, 'strlen'))) continue;
            if ($row['title'] !== '') {
                $products[] = [
                    'key' => 'p' . $rowNumber, 'row' => $rowNumber,
                    'metadata' => array_diff_key($row, array_flip(['chapter', 'files'])),
                    'courses' => [], 'errors' => [],
                ];
                $current = count($products) - 1;
            }
            if ($current === null) throw new RuntimeException("ردیف {$rowNumber}: نام محصول قبل از فایل‌ها لازم است.");
            $product = &$products[$current];
            if ($row['title'] === '' && count(array_filter(array_diff_key($row, array_flip(['title', 'chapter', 'files'])), 'strlen'))) {
                $product['errors'][] = "ردیف {$rowNumber}: مشخصات محصول را فقط در ردیف شروع محصول بنویسید.";
            }
            if ($row['files'] === '') {
                if ($row['chapter'] !== '') $product['errors'][] = "ردیف {$rowNumber}: سرفصل فایل ندارد.";
                unset($product);
                continue;
            }
            $title = self::numbers($row['chapter']);
            $course = ['key' => 'c' . $rowNumber, 'title' => $row['chapter'] === '' ? '' : (ctype_digit($title) ? 'فصل ' . $title : $row['chapter']), 'episodes' => []];
            foreach (self::split($row['files']) as $j => $file) {
                $source = $prefix . $file;
                $type = ['pdf' => 'book', 'mp4' => 'video', 'mp3' => 'sound'][strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? null;
                if (!Archive::safePath($file) || !in_array($source, $files, true)) {
                    $product['errors'][] = "ردیف {$rowNumber}: فایل {$file} پیدا نشد یا مسیر معتبر نیست.";
                }
                if (!$type) $product['errors'][] = "ردیف {$rowNumber}: نوع فایل {$file} پشتیبانی نمی‌شود.";
                $course['episodes'][] = ['key' => 'e' . $rowNumber . '-' . ($j + 1), 'title' => pathinfo($file, PATHINFO_FILENAME), 'type' => $type, 'file' => $file, 'source' => $source, 'number' => $j + 1];
            }
            if (!$course['episodes']) $product['errors'][] = "ردیف {$rowNumber}: نام فایل معتبر وارد نشده است.";
            $product['courses'][] = $course;
            unset($product);
        }
        if (!$products) throw new RuntimeException('اکسل محصولی ندارد.');
        foreach ($products as &$product) {
            $types = [];
            foreach ($product['courses'] as $i => &$course) {
                if ($course['title'] === '') $course['title'] = count($product['courses']) === 1 ? $product['metadata']['title'] : 'فصل ' . ($i + 1);
                foreach ($course['episodes'] as &$episode) {
                    $types[] = $episode['type'];
                    if (count($product['courses']) === 1 && count($course['episodes']) === 1) $episode['title'] = $product['metadata']['title'];
                }
                unset($episode);
            }
            unset($course);
            $types = array_unique(array_filter($types));
            $product['type'] = count($types) === 1 ? reset($types) : 'all';
            if (!$product['courses']) $product['errors'][] = 'محصول فایل ندارد.';
        }
        unset($product);
        return ['products' => $products];
    }
}
