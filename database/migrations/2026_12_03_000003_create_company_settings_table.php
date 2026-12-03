<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('QuoteBill Studio Pvt. Ltd.');
            $table->longText('company_logo')->nullable();
            $table->string('gst_number')->nullable();
            $table->decimal('gst_percentage', 5, 2)->default(18);
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('footer_note')->nullable();
            $table->string('quotation_template')->default('qt-indigo');
            $table->string('billing_template')->default('inv-periwinkle');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};
