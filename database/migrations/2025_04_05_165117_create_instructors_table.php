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
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('father_name');
            $table->unsignedBigInteger('user_id');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade'); // د users
            $table->unsignedBigInteger('designation_id');
            $table->foreignId('designation_id')->references('id')->on('designations')->onDelete('cascade');
            $table->unsignedBigInteger('qualification_id');
            $table->foreignId('qualification_id')->references('id')->on('qualifications')->onDelete('cascade');
            $table->unsignedBigInteger('department_id');
            $table->foreignId('department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
