<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('sdm_id')
                ->unique()
                ->after('id')
                ->constrained('sdm')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sdm_id']);
            $table->dropUnique(['sdm_id']);
            $table->dropColumn('sdm_id');
        });
    }
};
