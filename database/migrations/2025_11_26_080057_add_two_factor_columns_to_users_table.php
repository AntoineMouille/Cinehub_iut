<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTwoFactorColumnsToUsersTable extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'two_factor_secret')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('two_factor_secret')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'two_factor_recovery_codes')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('two_factor_recovery_codes')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Attention : sqlite ne supporte pas toujours dropColumn ; si échec, reconstruire la table.
        if (Schema::hasColumn('users', 'two_factor_secret') || Schema::hasColumn('users', 'two_factor_recovery_codes')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'two_factor_secret')) {
                    $table->dropColumn('two_factor_secret');
                }
                if (Schema::hasColumn('users', 'two_factor_recovery_codes')) {
                    $table->dropColumn('two_factor_recovery_codes');
                }
            });
        }
    }
}
