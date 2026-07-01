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
        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('faculty_id')->after('department_id');
            $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('cascade');
            
            $table->boolean('is_graduated')->default(false)->after('faculty_id');
            $table->string('current_semester')->nullable()->after('year');
            $table->integer('graduation_year')->nullable()->after('current_semester');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['faculty_id', 'is_graduated', 'graduation_year', 'current_semester']);
        });
    }
};
