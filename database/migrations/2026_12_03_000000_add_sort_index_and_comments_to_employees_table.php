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
        Schema::table('employees', function (Blueprint $table) {
            $table->comment('Company employees managed through the employee directory');

            $table->string('first_name')->comment('Given name')->change();
            $table->string('last_name')->comment('Family name, primary sort key in the directory')->change();
            $table->string('email')->comment('Work email, unique per employee')->change();
            $table->string('phone_number')->nullable()->comment('Contact number, free format, optional')->change();
            $table->string('position')->comment('Job title')->change();

            // Matches the directory's ORDER BY last_name, first_name.
            $table->index(['last_name', 'first_name'], 'employees_name_sort_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex('employees_name_sort_index');

            $table->string('first_name')->change();
            $table->string('last_name')->change();
            $table->string('email')->change();
            $table->string('phone_number')->nullable()->change();
            $table->string('position')->change();

            $table->comment('');
        });
    }
};
