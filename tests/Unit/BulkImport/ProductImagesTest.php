<?php

namespace Tests\Unit\BulkImport;

use App\Services\BulkImport\ProductImages;
use App\Services\BulkImport\Spreadsheet;
use PHPUnit\Framework\TestCase;

class ProductImagesTest extends TestCase
{
    public function test_matches_exact_stems_in_same_folder_and_deduplicates_in_episode_order()
    {
        $files = ['folder/media/a.pdf', 'folder/media/a.mp3', 'folder/b.mp4',
            'folder/media/a.jpg', 'folder/media/a.png', 'folder/b.JPEG',
            'folder/a.jpg', 'folder/media/A.jpg', 'folder/media/a.pdf.jpg', 'folder/media/a.svg'];
        $product = (new Spreadsheet())->parse([
            ['title', 'chapter', 'files'], ['Product', '', 'b.mp4,media/a.pdf'], ['', '', 'media/a.mp3'],
        ], $files, 'folder/')['products'][0];
        $this->assertSame(['folder/b.JPEG', 'folder/media/a.jpg', 'folder/media/a.png'], (new ProductImages())->discover($product, $files));
    }
}
