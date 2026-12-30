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
        // 1. Update bus_routes table for fixed Route 1
        Schema::table('bus_routes', function (Blueprint $table) {
            if (!Schema::hasColumn('bus_routes', 'is_fixed')) {
                $table->boolean('is_fixed')->default(false)->after('is_active');
            }
        });

        // 2. Update users table with user_type (student or faculty)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'user_type')) {
                $table->string('user_type')->default('student')->after('role'); // 'student', 'faculty', 'admin'
            }
        });

        // 3. Update pass_applications table with pricing, discounts, and document paths
        Schema::table('pass_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('pass_applications', 'user_category')) {
                $table->string('user_category')->default('student')->after('pass_type_id'); // 'student', 'faculty'
            }
            if (!Schema::hasColumn('pass_applications', 'duration_days')) {
                $table->integer('duration_days')->default(30)->after('user_category');
            }
            if (!Schema::hasColumn('pass_applications', 'one_day_fare')) {
                $table->decimal('one_day_fare', 8, 2)->default(0.00)->after('duration_days');
            }
            if (!Schema::hasColumn('pass_applications', 'base_price')) {
                $table->decimal('base_price', 8, 2)->default(0.00)->after('one_day_fare');
            }
            if (!Schema::hasColumn('pass_applications', 'discount_percentage')) {
                $table->decimal('discount_percentage', 5, 2)->default(0.00)->after('base_price');
            }
            if (!Schema::hasColumn('pass_applications', 'discount_amount')) {
                $table->decimal('discount_amount', 8, 2)->default(0.00)->after('discount_percentage');
            }
            if (!Schema::hasColumn('pass_applications', 'final_amount')) {
                $table->decimal('final_amount', 8, 2)->default(0.00)->after('discount_amount');
            }
            if (!Schema::hasColumn('pass_applications', 'id_card_path')) {
                $table->string('id_card_path')->nullable()->after('document_path');
            }
            if (!Schema::hasColumn('pass_applications', 'identity_proof_path')) {
                $table->string('identity_proof_path')->nullable()->after('id_card_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bus_routes', function (Blueprint $table) {
            if (Schema::hasColumn('bus_routes', 'is_fixed')) {
                $table->dropColumn('is_fixed');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'user_type')) {
                $table->dropColumn('user_type');
            }
        });

        Schema::table('pass_applications', function (Blueprint $table) {
            $table->dropColumn([
                'user_category',
                'duration_days',
                'one_day_fare',
                'base_price',
                'discount_percentage',
                'discount_amount',
                'final_amount',
                'id_card_path',
                'identity_proof_path',
            ]);
        });
    }
};
