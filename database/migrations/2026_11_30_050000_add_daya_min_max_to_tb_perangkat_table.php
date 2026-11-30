<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_perangkat', function (Blueprint $table): void {
            if (!Schema::hasColumn('tb_perangkat', 'daya_min')) {
                $table->decimal('daya_min', 10, 2)->nullable()->after('daya');
            }
            if (!Schema::hasColumn('tb_perangkat', 'daya_max')) {
                $table->decimal('daya_max', 10, 2)->nullable()->after('daya_min');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_perangkat', function (Blueprint $table): void {
            $table->dropColumn(['daya_min', 'daya_max']);
        });
    }
};
