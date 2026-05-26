<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (!Schema::hasColumn('leads', 'contacted_at')) {
                $table->timestamp('contacted_at')->nullable()->after('last_contacted_at');
            }

            if (!Schema::hasColumn('leads', 'booked_at')) {
                $table->timestamp('booked_at')->nullable()->after('contacted_at');
            }

            if (!Schema::hasColumn('leads', 'closed_at')) {
                $table->timestamp('closed_at')->nullable()->after('booked_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (Schema::hasColumn('leads', 'contacted_at')) {
                $table->dropColumn('contacted_at');
            }

            if (Schema::hasColumn('leads', 'booked_at')) {
                $table->dropColumn('booked_at');
            }

            if (Schema::hasColumn('leads', 'closed_at')) {
                $table->dropColumn('closed_at');
            }
        });
    }
};