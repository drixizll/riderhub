<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table): void {
                if (! Schema::hasColumn('bookings', 'recipient_name')) {
                    $table->string('recipient_name', 100)->nullable()->after('item_description');
                }
                if (! Schema::hasColumn('bookings', 'recipient_phone')) {
                    $table->string('recipient_phone', 25)->nullable()->after('recipient_name');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table): void {
                foreach (['recipient_name', 'recipient_phone'] as $col) {
                    if (Schema::hasColumn('bookings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
