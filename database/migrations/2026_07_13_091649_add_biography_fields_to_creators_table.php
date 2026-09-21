<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('creators', function (Blueprint $table) {
            $table->string('image')->nullable()->after('name');
            $table->string('academic_rank')->nullable()->after('image');
            $table->string('field_of_study')->nullable()->after('academic_rank');
            $table->string('teaching_university')->nullable()->after('field_of_study');
            $table->json('extra_fields')->nullable()->after('teaching_university');
        });
    }

    public function down(): void
    {
        Schema::table('creators', function (Blueprint $table) {
            $table->dropColumn([
                'image',
                'academic_rank',
                'field_of_study',
                'teaching_university',
                'extra_fields',
            ]);
        });
    }
};

