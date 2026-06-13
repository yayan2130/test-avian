<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_b', function (Blueprint $table) {
            $table->id()->first();
        });

        Schema::table('table_c', function (Blueprint $table) {
            $table->id()->first();
        });
    }

    public function down(): void
    {
        Schema::table('table_b', function (Blueprint $table) {
            $table->dropColumn('id');
        });

        Schema::table('table_c', function (Blueprint $table) {
            $table->dropColumn('id');
        });
    }
};
