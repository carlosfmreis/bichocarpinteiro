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
        Schema::table('tables', function (Blueprint $table) {
            Schema::table('colors', function (Blueprint $table) {
                $table->string('description')->change();
                $table->string('color')->change();
            });

            Schema::table('eye_colors', function (Blueprint $table) {
                $table->string('description')->change();
                $table->string('color')->change();
            });

            Schema::table('coat_types', function (Blueprint $table) {
                $table->string('description')->change();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
