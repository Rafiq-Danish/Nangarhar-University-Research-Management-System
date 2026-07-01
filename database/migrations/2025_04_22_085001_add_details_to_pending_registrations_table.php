<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('pending_registrations', function (Blueprint $table) {
            $table->unsignedBigInteger('faculty_id')->nullable()->after('data_of_birth');
            $table->unsignedBigInteger('department_id')->nullable()->after('faculty_id');
            $table->string('contact')->nullable()->after('email');
            $table->string('picture')->nullable()->after('contact');
            $table->text('biography')->nullable()->after('picture');
    
            $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('set null');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        });
    }
    
    public function down()
    {
        Schema::table('pending_registrations', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['department_id']);
    
            $table->dropColumn(['faculty_id', 'department_id', 'contact', 'picture', 'biography']);
        });
    }
    
};
