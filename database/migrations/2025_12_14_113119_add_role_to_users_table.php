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
            // Tambahkan kolom role dengan default 'user'
            $table->string('role')->default('user')->after('password');
            // Opsional: `after('password')` menempatkannya setelah kolom password
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Definisikan cara menghapus kolom ini
            $table->dropColumn('role');
        });
    }
};
