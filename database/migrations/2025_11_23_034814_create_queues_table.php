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
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_transaction_id')->nullable()->constrained()->cascadeOnDelete();
            $table->integer('queue_number');
            $table->enum('status', ['waiting', 'ongoing', 'done', 'canceled'])->default('waiting');
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
