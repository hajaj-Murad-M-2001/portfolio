<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('github');
            $table->string('category')->nullable()->after('is_featured');
            $table->json('technologies')->nullable()->after('category');
            $table->unsignedInteger('sort_order')->default(0)->after('technologies');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'is_featured',
                'category',
                'technologies',
                'sort_order',
            ]);
        });
    }
};
