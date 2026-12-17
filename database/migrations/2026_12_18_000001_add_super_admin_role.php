<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','super_admin','seller','buyer') NOT NULL DEFAULT 'buyer'");
        } elseif ($driver === 'sqlite') {
            // SQLite stores the enum as a CHECK constraint, which Schema::table()
            // can't alter directly. Rebuild the table with the new constraint
            // (local/dev testing only — production runs MySQL).
            DB::statement("CREATE TABLE users_tmp (
                id integer not null primary key autoincrement,
                name varchar not null,
                email varchar not null,
                email_verified_at datetime,
                password varchar not null,
                remember_token varchar,
                created_at datetime,
                updated_at datetime,
                role varchar check (role in ('admin','super_admin','seller','buyer')) not null default 'buyer',
                shop_name varchar
            )");
            DB::statement('INSERT INTO users_tmp SELECT id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role, shop_name FROM users');
            DB::statement('DROP TABLE users');
            DB::statement('ALTER TABLE users_tmp RENAME TO users');
            DB::statement('CREATE UNIQUE INDEX users_email_unique ON users (email)');
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("UPDATE users SET role = 'admin' WHERE role = 'super_admin'");
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','seller','buyer') NOT NULL DEFAULT 'buyer'");
        }
    }
};
