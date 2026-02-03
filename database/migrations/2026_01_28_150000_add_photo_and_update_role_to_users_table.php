<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Only update role column since photo already exists
            $table->enum('role', ['superadmin', 'admin', 'leader_kasir', 'kasir', 'manajer'])->default('kasir')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'superadmin'])->default('admin')->change();
        });
    }
};
