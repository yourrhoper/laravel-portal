<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('color', 7)->default('#6c757d')->after('slug'); // формат #RRGGBB
        });

        Schema::table('tags', function (Blueprint $table) {
            $table->string('color', 7)->default('#6c757d')->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('color');
        });

        Schema::table('tags', function (Blueprint $table) {
            $table->dropColumn('color');
        });
    }
};
