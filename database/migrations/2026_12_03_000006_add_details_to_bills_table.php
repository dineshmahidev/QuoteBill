<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->string('customer_phone')->nullable()->after('customer_email');
            $table->decimal('tax_rate', 5, 2)->default(18)->after('amount');
            $table->decimal('discount', 12, 2)->default(0)->after('tax_rate');
            $table->text('notes')->nullable()->after('method');
            $table->json('items')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['customer_phone', 'tax_rate', 'discount', 'notes', 'items']);
        });
    }
};
