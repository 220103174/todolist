<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom category & due_date kalau belum ada
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'category')) {
                $table->string('category')->default('work')->after('title');
            }
            if (!Schema::hasColumn('tasks', 'due_date')) {
                $table->date('due_date')->nullable()->after('category');
            }
            if (!Schema::hasColumn('tasks', 'status')) {
                $table->string('status')->default('pending')->after('due_date');
            }
        });

        // Kalau kolom category sudah ada tapi pakai enum lama, ubah ke string
        // supaya bisa menerima: work, school, personal, idea
        DB::statement("ALTER TABLE tasks MODIFY category VARCHAR(50) NOT NULL DEFAULT 'work'");
        DB::statement("ALTER TABLE tasks MODIFY status VARCHAR(50) NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['category', 'due_date']);
        });
    }
};