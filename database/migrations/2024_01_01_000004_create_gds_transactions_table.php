<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gds_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->string('gds_provider'); // sabre, amadeus, galileo
            $table->string('operation_type'); // search, book, ticket, cancel
            $table->json('request_data');
            $table->json('response_data')->nullable();
            $table->enum('status', ['pending', 'processing', 'successful', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gds_transactions');
    }
}; 