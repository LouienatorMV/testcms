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
        Schema::create('section_fields', function (Blueprint $table) {
            $table->id();

            $table->foreignId('page_section_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('label'); 
            // "Hero Title"

            $table->string('field_key'); 
            // hero_title

            $table->string('field_type');
            // text, textarea, image, email, etc.

            $table->longText('value')->nullable();

            $table->integer('sort_order')->default(0);

            $table->json('meta')->nullable();
            // optional: settings (max length, placeholder, etc.)

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_fields');
    }
};
