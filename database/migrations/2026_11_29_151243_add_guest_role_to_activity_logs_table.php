<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE activity_logs
                MODIFY role ENUM('admin','laboran','pengguna','guest') NULL
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                UPDATE activity_logs SET role = NULL WHERE role = 'guest'
            ");

            DB::statement("
                ALTER TABLE activity_logs
                MODIFY role ENUM('admin','laboran','pengguna') NULL
            ");
        }
    }
};