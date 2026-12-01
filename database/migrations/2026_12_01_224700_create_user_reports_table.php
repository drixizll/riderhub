<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'is_suspended')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->boolean('is_suspended')->default(false);
            });
        }

        if (! Schema::hasTable('user_reports')) {
            Schema::create('user_reports', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
                $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('reported_user_id')->constrained('users')->cascadeOnDelete();
                $table->string('reason', 100);
                $table->text('details')->nullable();
                $table->string('status', 20)->default('open');
                $table->timestamps();
                $table->index(['reported_user_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_reports');
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'is_suspended')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('is_suspended');
            });
        }
    }
};
