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
        Schema::table('tshirts', function (Blueprint $table) {
            // ✅ Add a new nullable category column after the price
            $table->string('category')->nullable()->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tshirts', function (Blueprint $table) {
            // ✅ Remove the category column if rolled back
            $table->dropColumn('category');
        });
    }
};