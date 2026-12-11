<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('order_quality_checks', function (Blueprint $table) {
            $table->string('result', 24)->default('pending')->index();
            $table->string('photo_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('order_quality_checks', function (Blueprint $table) {
            $table->dropIndex(['result']);
            $table->dropColumn(['result', 'photo_path']);
        });
    }
};
