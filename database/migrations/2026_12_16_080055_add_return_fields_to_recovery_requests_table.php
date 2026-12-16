<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recovery_requests', function (Blueprint $table) {
            $table->string('request_type')
                ->default('claim')
                ->after('user_id');

            $table->date('found_at')->nullable();
            $table->string('found_location', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('recovery_requests', function (Blueprint $table) {
            $table->dropColumn([
                'request_type',
                'found_at',
                'found_location',
            ]);
        });
    }
};
