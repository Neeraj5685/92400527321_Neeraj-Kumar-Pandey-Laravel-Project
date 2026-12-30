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
        Schema::table('pass_types', function (Blueprint $table) {
            if (!Schema::hasColumn('pass_types', 'user_type')) {
                $table->string('user_type')->default('both')->after('name'); // 'student', 'faculty', 'both'
            }
            if (!Schema::hasColumn('pass_types', 'discount_percentage')) {
                $table->decimal('discount_percentage', 5, 2)->default(0.00)->after('duration_days');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pass_types', function (Blueprint $table) {
            if (Schema::hasColumn('pass_types', 'discount_percentage')) {
                $table->dropColumn('discount_percentage');
            }
            if (Schema::hasColumn('pass_types', 'user_type')) {
                $table->dropColumn('user_type');
            }
        });
    }
};
