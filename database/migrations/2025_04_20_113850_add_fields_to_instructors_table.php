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
        Schema::table('instructors', function (Blueprint $table) {
            if (!Schema::hasColumn('instructors', 'designation_id')) {
                $table->unsignedBigInteger('designation_id')->after('department_id');
                $table->foreign('designation_id')->references('id')->on('designations')->onDelete('cascade');
            }
    
            if (!Schema::hasColumn('instructors', 'qualification_id')) {
                $table->unsignedBigInteger('qualification_id')->after('designation_id');
                $table->foreign('qualification_id')->references('id')->on('qualifications')->onDelete('cascade');
            }
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            // Drop foreign key constraints first, using constraint names or Laravel's default naming
            $table->dropForeign(['designation_id']);
            $table->dropColumn('designation_id');
    
            $table->dropForeign(['qualification_id']);
            $table->dropColumn('qualification_id');
        });
    }
};
