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
        Schema::create('bus_passes', function (Blueprint $table) {
            $table->id();
            $table->string('pass_number')->unique();
            $table->foreignId('pass_application_id')->unique()->constrained('pass_applications')->onDelete('cascade');
            $table->timestamp('issued_at')->useCurrent();
            $table->date('valid_from');
            $table->date('valid_until');
            $table->string('qr_token', 64)->unique();
            $table->enum('status', ['active', 'expired', 'revoked'])->default('active');
            $table->timestamps();

            $table->index(['status', 'valid_until']);
            $table->index('qr_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bus_passes');
    }
};
