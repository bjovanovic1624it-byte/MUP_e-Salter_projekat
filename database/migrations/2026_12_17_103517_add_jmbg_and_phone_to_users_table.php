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
            if (! Schema::hasColumn('users', 'jmbg')) {
                $table->string('jmbg', 13)->nullable()->unique()->after('email');
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('jmbg');
            }
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default('citizen')->after('phone');
            }
            if (! Schema::hasColumn('users', 'locale')) {
                $table->string('locale', 10)->default('sr')->after('role');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['locale', 'role', 'phone'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
            if (Schema::hasColumn('users', 'jmbg')) {
                $table->dropUnique(['jmbg']);
                $table->dropColumn('jmbg');
            }
        });
    }
};
