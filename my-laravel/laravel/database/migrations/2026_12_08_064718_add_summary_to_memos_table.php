<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            // 대응 SQL: ALTER TABLE memos ADD COLUMN summary VARCHAR(255) NULL AFTER title;
            $table->string('summary')->nullable()->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            $table->dropColumn('summary');
        });
    }
};
