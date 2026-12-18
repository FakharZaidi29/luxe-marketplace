<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Undoes the earlier "real inbox" email migration. The admin login OTP
     * is now a fixed code (not emailed), so there's no longer a reason for
     * these accounts to use a real, deliverable address — simple @luxe.com
     * addresses are easier to remember/type for demos and testing.
     */
    public function up()
    {
        DB::table('users')
            ->where('email', 'fakharzaidi11+admin@gmail.com')
            ->update(['email' => 'admin@luxe.com']);

        DB::table('users')
            ->where('email', 'fakharzaidi11+superadmin@gmail.com')
            ->update(['email' => 'superadmin@luxe.com']);
    }

    public function down()
    {
        DB::table('users')
            ->where('email', 'admin@luxe.com')
            ->update(['email' => 'fakharzaidi11+admin@gmail.com']);

        DB::table('users')
            ->where('email', 'superadmin@luxe.com')
            ->update(['email' => 'fakharzaidi11+superadmin@gmail.com']);
    }
};
