<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * One-time data fix: the originally-seeded admin/super_admin accounts used
     * fake @luxe.com addresses with no real inbox. Since admin logins now
     * require an email OTP, those accounts could never actually receive it.
     * This updates any existing rows to a real, deliverable address. Safe to
     * run multiple times (no-op once already updated) and safe on a fresh
     * database (no matching rows, nothing happens).
     */
    public function up()
    {
        DB::table('users')
            ->where('email', 'admin@luxe.com')
            ->update(['email' => 'fakharzaidi11+admin@gmail.com']);

        DB::table('users')
            ->where('email', 'superadmin@luxe.com')
            ->update(['email' => 'fakharzaidi11+superadmin@gmail.com']);
    }

    public function down()
    {
        DB::table('users')
            ->where('email', 'fakharzaidi11+admin@gmail.com')
            ->update(['email' => 'admin@luxe.com']);

        DB::table('users')
            ->where('email', 'fakharzaidi11+superadmin@gmail.com')
            ->update(['email' => 'superadmin@luxe.com']);
    }
};
