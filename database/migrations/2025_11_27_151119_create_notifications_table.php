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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete('restrict');
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete('restrict');
            $table->enum('notification_types', ['SMS', 'Email'])->default('SMS');
            $table->string('message');
            $table->enum('status', ['Pending', 'Failed', 'Sent']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
