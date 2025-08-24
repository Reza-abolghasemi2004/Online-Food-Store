<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
// database/migrations/xxxx_xx_xx_xxxxxx_create_payment_histories_table.php
return new class extends Migration {
    public function up(): void {
        Schema::create('payment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('gateway')->default('fake'); // درگاه (نمونه/آتی)
            $table->string('reference')->nullable()->index();
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['initiated','paid','failed','refunded'])->default('initiated')->index();
            $table->timestamp('paid_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('payment_histories'); }
};
