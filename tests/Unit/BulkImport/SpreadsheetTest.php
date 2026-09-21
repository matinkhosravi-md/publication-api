<?php

namespace Tests\Unit\BulkImport;

use App\Services\BulkImport\Archive;
use App\Services\BulkImport\Spreadsheet;
use PHPUnit\Framework\TestCase;

class SpreadsheetTest extends TestCase
{
    public function test_groups_continuation_rows_and_comma_separated_episodes()
    {
        $result = (new Spreadsheet())->parse([
            ['نام محصول', 'سرفصل', 'نام فایل‌ها'],
            ['قلعه حیوانات', '', 'animals.pdf'],
            ['مکانیک', 'مبانی', 'intro.mp4، force.mp4'],
            ['', '۲', 'motion.mp4,speed.mp4'],
            ['', '', 'energy.mp4'],
            ['', '', ''],
            ['زبان', '', 'lesson.mp3'],
        ], ['animals.pdf', 'intro.mp4', 'force.mp4', 'motion.mp4', 'speed.mp4', 'energy.mp4', 'lesson.mp3']);
        $products = $result['products'];
        $this->assertCount(3, $products);
        $this->assertSame('قلعه حیوانات', $products[0]['courses'][0]['title']);
        $this->assertSame('قلعه حیوانات', $products[0]['courses'][0]['episodes'][0]['title']);
        $this->assertSame(['مبانی', 'فصل 2', 'فصل 3'], array_column($products[1]['courses'], 'title'));
        $this->assertCount(2, $products[1]['courses'][0]['episodes']);
        $this->assertSame('video', $products[1]['type']);
        $this->assertSame('sound', $products[2]['type']);
        $this->assertSame([], $products[1]['errors']);
    }

    public function test_product_header_can_precede_files_and_paths_are_relative_to_excel()
    {
        $products = (new Spreadsheet())->parse([
            ['title', 'chapter', 'files'], ['Book', '', ''], ['', '', 'media/a.pdf'],
        ], ['folder/media/a.pdf'], 'folder/')['products'];
        $this->assertSame([], $products[0]['errors']);
        $this->assertSame('Book', $products[0]['courses'][0]['title']);
        $this->assertSame('folder/media/a.pdf', $products[0]['courses'][0]['episodes'][0]['source']);
    }

    public function test_missing_and_unsupported_files_are_preview_errors()
    {
        $product = (new Spreadsheet())->parse([
            ['title', 'chapter', 'files'], ['Book', '', 'missing.pdf,../escape.pdf,archive.zip'],
        ], ['archive.zip'])['products'][0];
        $this->assertCount(3, $product['errors']);
    }

    public function test_orphan_row_is_not_silently_discarded()
    {
        $this->expectException(\RuntimeException::class);
        (new Spreadsheet())->parse([['title', 'chapter', 'files'], ['', '', 'a.pdf']], ['a.pdf']);
    }

    public function test_paths_cannot_escape_the_extraction_directory()
    {
        foreach (['../a', '/a', 'C:/a', 'a/../b', 'a\\b', "a\0b", './a'] as $path) $this->assertFalse(Archive::safePath($path), $path);
        $this->assertTrue(Archive::safePath('پوشه/کتاب.pdf'));
    }
}
