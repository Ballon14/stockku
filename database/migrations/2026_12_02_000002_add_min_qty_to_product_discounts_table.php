<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_discounts', function (Blueprint $table) {
            $table->unsignedInteger('min_qty')->default(1)->after('value');
        });
    }

    public function down(): void
    {
        Schema::table('product_discounts', function (Blueprint $table) {
            $table->dropColumn('min_qty');
        });
    }
};
