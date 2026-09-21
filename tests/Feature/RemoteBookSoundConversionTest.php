<?php

namespace Tests\Feature;

use App\Jobs\ConvertBook;
use App\Jobs\ConvertSound;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RemoteBookSoundConversionTest extends TestCase
{
    private function prepareCommonTables(): void
    {
        DB::statement('CREATE TABLE courses (id INTEGER PRIMARY KEY, episode_count INTEGER, created_at TEXT, updated_at TEXT, deleted_at TEXT)');
        DB::statement('CREATE TABLE episodes (id INTEGER PRIMARY KEY, course_id INTEGER, disable INTEGER, created_at TEXT, updated_at TEXT, deleted_at TEXT)');
        DB::statement('CREATE TABLE books (id INTEGER PRIMARY KEY AUTOINCREMENT, episode_id INTEGER, password TEXT, file_name TEXT, sample_file_name TEXT, pages_number TEXT, sample_size INTEGER, file_size INTEGER, deleted_at TEXT, created_at TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE sounds (id INTEGER PRIMARY KEY AUTOINCREMENT, episode_id INTEGER, duration TEXT, file_name TEXT, sample_file_name TEXT, year TEXT, deleted_at TEXT, created_at TEXT, updated_at TEXT)');

        DB::table('courses')->insert(['id' => 1, 'episode_count' => 0]);
        DB::table('episodes')->insert(['id' => 10, 'course_id' => 1, 'disable' => 1]);
    }

    public function test_book_converter_parses_remote_success_updates_metadata_and_is_retry_safe(): void
    {
        $this->prepareCommonTables();

        $calls = 0;
        $this->app->instance('pnashr.storage_script_runner', function (string $script, array $arguments) use (&$calls) {
            $calls++;
            $this->assertSame('/usr/local/bin/pnashr_convert_book.sh', $script);
            $this->assertSame(10, (int) $arguments[0]);
            $this->assertSame('bulk-input.pdf', $arguments[1]);
            $this->assertSame(15, (int) $arguments[5]);
            $this->assertSame(10, (int) $arguments[6]);
            $this->assertSame(30, (int) $arguments[7]);

            return $calls === 1
                ? 'OK:main=main-v1.pdf sample=sample-v1.pdf pages=120 size=5000 sample_size=1200'
                : 'OK:main=main-v2.pdf sample=sample-v2.pdf pages=121 size=5100 sample_size=1300';
        });

        $input = ['type' => 'book', 'filename' => 'tmp/bulk-input.pdf', 'course_id' => 1, 'episode_id' => 10, 'password' => 'pw-123'];
        (new ConvertBook($input))->handle();

        $this->assertSame(1, DB::table('books')->count());
        $first = DB::table('books')->first();
        $this->assertSame('main-v1.pdf', $first->file_name);
        $this->assertSame('sample-v1.pdf', $first->sample_file_name);
        $this->assertSame('120', (string) $first->pages_number);
        $this->assertSame(1200, (int) $first->sample_size);
        $this->assertSame(5000, (int) $first->file_size);
        $this->assertSame('pw-123', $first->password);
        $this->assertEquals(0, DB::table('episodes')->where('id', 10)->value('disable'));
        $this->assertEquals(1, DB::table('courses')->where('id', 1)->value('episode_count'));

        (new ConvertBook($input))->handle();

        $this->assertSame(1, DB::table('books')->count());
        $second = DB::table('books')->first();
        $this->assertSame('main-v2.pdf', $second->file_name);
        $this->assertSame('sample-v2.pdf', $second->sample_file_name);
        $this->assertSame('121', (string) $second->pages_number);
        $this->assertSame(1300, (int) $second->sample_size);
        $this->assertSame(5100, (int) $second->file_size);
        $this->assertEquals(1, DB::table('courses')->where('id', 1)->value('episode_count'));
    }

    public function test_book_converter_throws_on_remote_error_and_keeps_db_unchanged(): void
    {
        $this->prepareCommonTables();

        $this->app->instance('pnashr.storage_script_runner', function () {
            throw new \RuntimeException('ERR:convert_failed');
        });

        $this->expectException(\RuntimeException::class);
        try {
            (new ConvertBook(['type' => 'book', 'filename' => 'tmp/a.pdf', 'course_id' => 1, 'episode_id' => 10, 'password' => 'pw']))->handle();
        } finally {
            $this->assertSame(0, DB::table('books')->count());
            $this->assertEquals(1, DB::table('episodes')->where('id', 10)->value('disable'));
            $this->assertEquals(0, DB::table('courses')->where('id', 1)->value('episode_count'));
        }
    }

    public function test_sound_converter_parses_remote_success_updates_duration_and_is_retry_safe(): void
    {
        $this->prepareCommonTables();

        $calls = 0;
        $this->app->instance('pnashr.storage_script_runner', function (string $script, array $arguments) use (&$calls) {
            $calls++;
            $this->assertSame('/usr/local/bin/pnashr_convert_sound.sh', $script);
            $this->assertSame(10, (int) $arguments[0]);
            $this->assertSame('clip.mp3', $arguments[1]);
            $this->assertSame(90, (int) $arguments[4]);

            return $calls === 1
                ? 'OK:main=main-v1.mp3 sample=sample-v1.mp3 duration=00:10:00'
                : 'OK:main=main-v2.mp3 sample=sample-v2.mp3 duration=00:11:00';
        });

        $input = ['type' => 'sound', 'filename' => 'tmp/clip.mp3', 'course_id' => 1, 'episode_id' => 10];
        (new ConvertSound($input))->handle();

        $this->assertSame(1, DB::table('sounds')->count());
        $first = DB::table('sounds')->first();
        $this->assertSame('main-v1.mp3', $first->file_name);
        $this->assertSame('sample-v1.mp3', $first->sample_file_name);
        $this->assertSame('00:10:00', $first->duration);
        $this->assertEquals(0, DB::table('episodes')->where('id', 10)->value('disable'));
        $this->assertEquals(1, DB::table('courses')->where('id', 1)->value('episode_count'));

        (new ConvertSound($input))->handle();

        $this->assertSame(1, DB::table('sounds')->count());
        $second = DB::table('sounds')->first();
        $this->assertSame('main-v2.mp3', $second->file_name);
        $this->assertSame('sample-v2.mp3', $second->sample_file_name);
        $this->assertSame('00:11:00', $second->duration);
        $this->assertEquals(1, DB::table('courses')->where('id', 1)->value('episode_count'));
    }

    public function test_sound_converter_throws_on_remote_error_and_keeps_db_unchanged(): void
    {
        $this->prepareCommonTables();

        $this->app->instance('pnashr.storage_script_runner', function () {
            throw new \RuntimeException('ERR:sound_failed');
        });

        $this->expectException(\RuntimeException::class);
        try {
            (new ConvertSound(['type' => 'sound', 'filename' => 'tmp/a.mp3', 'course_id' => 1, 'episode_id' => 10]))->handle();
        } finally {
            $this->assertSame(0, DB::table('sounds')->count());
            $this->assertEquals(1, DB::table('episodes')->where('id', 10)->value('disable'));
            $this->assertEquals(0, DB::table('courses')->where('id', 1)->value('episode_count'));
        }
    }
}
