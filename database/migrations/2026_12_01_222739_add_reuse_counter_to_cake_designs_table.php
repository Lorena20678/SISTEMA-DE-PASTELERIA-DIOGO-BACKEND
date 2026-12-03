<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cake_designs', function (Blueprint $table) {
            $table->unsignedInteger('reutilizaciones_count')->default(0)->after('precio');
            $table->boolean('premio_otorgado')->default(false)->after('reutilizaciones_count');
        });
    }

    public function down(): void
    {
        Schema::table('cake_designs', function (Blueprint $table) {
            $table->dropColumn(['reutilizaciones_count', 'premio_otorgado']);
        });
    }
};