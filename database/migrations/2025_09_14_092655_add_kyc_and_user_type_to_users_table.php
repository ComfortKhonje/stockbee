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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('kyc_status', ['pending', 'under_review', 'verified', 'rejected', 'suspended'])
                  ->default('pending')
                  ->after('is_active');
            $table->timestamp('kyc_submitted_at')->nullable()->after('kyc_status');
            $table->timestamp('kyc_verified_at')->nullable()->after('kyc_submitted_at');
            $table->enum('user_type', ['investor', 'broker', 'admin'])
                  ->default('investor')
                  ->after('kyc_verified_at');
            $table->string('company_name')->nullable()->after('user_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'kyc_status',
                'kyc_submitted_at',
                'kyc_verified_at',
                'user_type',
                'company_name'
            ]);
        });
    }
};
