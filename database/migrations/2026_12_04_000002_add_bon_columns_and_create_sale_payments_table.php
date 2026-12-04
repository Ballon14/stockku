<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('user_id')->constrained('customers')->nullOnDelete();
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('paid')->after('payment_method');
            $table->decimal('paid_amount', 15, 2)->default(0)->after('payment_status');
            $table->date('due_date')->nullable()->after('paid_amount');

            $table->index(['payment_method', 'payment_status']);
            $table->index('due_date');
        });

        // Backfill transaksi cash/qris yang sudah ada agar paid_amount selaras
        DB::table('sales')
            ->where('payment_method', '!=', 'bon')
            ->update([
                'paid_amount' => DB::raw('grand_total'),
                'payment_status' => 'paid',
            ]);

        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('payment_number')->unique();
            $table->date('tanggal_bayar');
            $table->decimal('nominal', 15, 2);
            $table->string('metode', 30)->default('cash');
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['sale_id', 'customer_id']);
            $table->index('tanggal_bayar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_payments');

        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropIndex(['payment_method', 'payment_status']);
            $table->dropIndex(['due_date']);
            $table->dropColumn(['customer_id', 'payment_status', 'paid_amount', 'due_date']);
        });
    }
};
