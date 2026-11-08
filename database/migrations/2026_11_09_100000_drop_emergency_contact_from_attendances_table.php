<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Asking walk-ins for an emergency contact slowed the counter and kiosk down; only the phone stays.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['emergency_contact_name', 'emergency_contact_phone']);
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('emergency_contact_name', 150)->nullable()->after('phone');
            $table->string('emergency_contact_phone', 50)->nullable()->after('emergency_contact_name');
        });
    }
};
