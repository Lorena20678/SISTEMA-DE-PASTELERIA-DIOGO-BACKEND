<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cake_designs', function (Blueprint $table) {
            if (!Schema::hasColumn('cake_designs', 'reutilizaciones_count')) {
                $table->unsignedInteger('reutilizaciones_count')->default(0)->after('precio');
            }

            if (!Schema::hasColumn('cake_designs', 'premio_otorgado')) {
                $table->boolean('premio_otorgado')->default(false)->after('reutilizaciones_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cake_designs', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('cake_designs', 'reutilizaciones_count')) {
                $columns[] = 'reutilizaciones_count';
            }

            if (Schema::hasColumn('cake_designs', 'premio_otorgado')) {
                $columns[] = 'premio_otorgado';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};