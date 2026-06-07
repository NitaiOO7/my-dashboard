<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::table('achievements', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::table('skills', function (Blueprint $table): void {
            $table->string('status')->default('in_progress')->after('category');
            $table->text('experience_level')->nullable()->after('level');
            $table->string('certification_url')->nullable()->after('experience_level');
            $table->string('project_url')->nullable()->after('certification_url');
        });
    }

    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table): void {
            $table->dropColumn(['status', 'experience_level', 'certification_url', 'project_url']);
        });

        Schema::table('achievements', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('projects', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
