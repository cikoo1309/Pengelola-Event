<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table): void {
            $table->foreignId('event_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('testimonials')->whereNull('event_id')->exists()) {
            throw new RuntimeException('Cannot require an event for testimonials while website testimonials exist.');
        }

        Schema::table('testimonials', function (Blueprint $table): void {
            $table->foreignId('event_id')->nullable(false)->change();
        });
    }
};
