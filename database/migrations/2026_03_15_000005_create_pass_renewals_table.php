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
        Schema::create('pass_renewals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_pass_id')->constrained('bus_passes')->onDelete('cascade');
            $table->foreignId('requested_pass_type_id')->constrained('pass_types')->onDelete('restrict');
            $table->foreignId('requested_route_id')->constrained('bus_routes')->onDelete('restrict');
            $table->date('requested_valid_from')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['bus_pass_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pass_renewals');
    }
};
