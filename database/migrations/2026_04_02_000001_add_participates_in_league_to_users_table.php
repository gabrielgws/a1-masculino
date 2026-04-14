<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('participates_in_league')->default(true)->after('role')->index();
        });

        DB::table('users')
            ->where('role', '!=', 'user')
            ->update(['participates_in_league' => false]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['participates_in_league']);
            $table->dropColumn('participates_in_league');
        });
    }
};
