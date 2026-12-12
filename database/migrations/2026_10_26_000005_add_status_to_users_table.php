<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Account approval:
 *  - status: pending (just signed up) -> active (approved by admin) or rejected
 *  - registration_details: extra sign-up info kept until approval
 *    (for dentists: specialization and contact number, used to create
 *    their Dentist record when the admin approves them)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status', 20)->default('active')->index()->after('role');
            $table->json('registration_details')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'registration_details']);
        });
    }
};
