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
        Schema::table('instructors', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('father_name');
            $table->string('contact')->nullable()->after('date_of_birth');
            $table->string('picture')->nullable()->after('contact');
            $table->text('biography')->nullable()->after('picture');
        });
    }
    
    public function down()
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->dropColumn(['date_of_birth', 'contact', 'picture', 'biography']);
        });
    }
};
