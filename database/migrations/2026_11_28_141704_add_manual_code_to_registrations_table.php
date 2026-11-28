<?php

use App\Models\Registration;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table): void {
            $table->char('manual_code', 8)->nullable()->unique()->after('ticket_token_hash');
            $table->text('ticket_token_encrypted')->nullable()->after('manual_code');
        });

        foreach (DB::table('registrations')->whereNull('manual_code')->cursor() as $registration) {
            DB::table('registrations')
                ->where('id', $registration->id)
                ->update(['manual_code' => Registration::generateManualCode()]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table): void {
            $table->dropUnique(['manual_code']);
            $table->dropColumn(['manual_code', 'ticket_token_encrypted']);
        });
    }
};
