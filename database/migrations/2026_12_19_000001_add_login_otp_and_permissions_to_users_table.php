<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('login_otp_code', 6)->nullable()->after('otp_expires_at');
            $table->timestamp('login_otp_expires_at')->nullable()->after('login_otp_code');

            // Null = unrestricted (legacy behaviour: every admin/super_admin keeps
            // full access). Once a super_admin explicitly saves a permission set
            // for a staff account via the Staff page, this becomes a concrete
            // array and only listed permissions are granted.
            $table->json('permissions')->nullable()->after('login_otp_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['login_otp_code', 'login_otp_expires_at', 'permissions']);
        });
    }
};
