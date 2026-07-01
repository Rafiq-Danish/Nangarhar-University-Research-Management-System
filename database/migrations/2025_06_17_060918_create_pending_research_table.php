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
        Schema::create('pending_research', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('name')->nullable();
            $table->text('description');
            $table->string('doi')->unique()->nullable();
            $table->string('pdf')->nullable();
            $table->boolean('is_public')->default(true);
            $table->string('date')->nullable();

            $table->unsignedBigInteger('research_type_id');
            $table->foreign('research_type_id')->references('id')->on('research_types')->onDelete('cascade');

            $table->unsignedBigInteger('research_scope_id');
            $table->foreign('research_scope_id')->references('id')->on('research_scopes')->onDelete('cascade');

            $table->unsignedBigInteger('language_id');
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pending_research');
    }
};
