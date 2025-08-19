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
        Schema::create('testimonial_lists', function (Blueprint $table) {
            $table->id();

            $table->string('testimonial_name')->nullable();
            $table->text('testimonial_location')->nullable();
            $table->longText('testimonial_description')->nullable();
            $table->string('testimonial_rating')->nullable();
            $table->string('testimonial_profile_image_path')->nullable();
            $table->string('testimonial_profile_image_name')->nullable();
            $table->string('alt_text_profile_image')->nullable();
            
            $table->string('created_ip_address')->nullable();
            $table->string('modified_ip_address')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('modified_by')->nullable();
            $table->enum('status', ['active', 'delete', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonial_lists');
    }
};
