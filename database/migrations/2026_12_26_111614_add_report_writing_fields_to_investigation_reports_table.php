<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('investigation_reports', function (Blueprint $table) {
            // Report writing fields
            $table->text('investigation_summary')->nullable();
            $table->text('investigation_objective')->nullable();
            $table->text('methodology')->nullable();
            $table->longText('analysis_discussion')->nullable();
            $table->text('conclusion')->nullable();
            $table->text('recommendations')->nullable();

            // Report status
            $table->string('status')->default('Draft');

            // Allow draft reports before PDF generation
            $table->string('report_path')->nullable()->change();
            $table->timestamp('generated_at')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('investigation_reports', function (Blueprint $table) {
            $table->dropColumn([
                'investigation_summary',
                'investigation_objective',
                'methodology',
                'analysis_discussion',
                'conclusion',
                'recommendations',
                'status',
            ]);

            $table->string('report_path')->nullable(false)->change();
            $table->timestamp('generated_at')->useCurrent()->nullable(false)->change();
        });
    }
};
