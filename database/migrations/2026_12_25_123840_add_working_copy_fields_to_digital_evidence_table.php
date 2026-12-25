<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('digital_evidence', function (Blueprint $table) {
            $table->string('working_copy_path')->nullable()->after('original_hash');
            $table->char('working_copy_hash', 64)->nullable()->after('working_copy_path');
        });
    }

    public function down(): void
    {
        Schema::table('digital_evidence', function (Blueprint $table) {
            $table->dropColumn([
                'working_copy_path',
                'working_copy_hash',
            ]);
        });
    }
};