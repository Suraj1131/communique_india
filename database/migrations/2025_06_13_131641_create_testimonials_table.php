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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();

            $table->string('banner_heading')->nullable();
            $table->string('banner_image_path')->nullable();
            $table->string('banner_image_name')->nullable();
            $table->string('section_1_heading')->nullable();
            $table->text('section_1_sub_heading')->nullable();
            $table->string('section_1_yt_url')->nullable();
            $table->string('section_1_image_path')->nullable();
            $table->string('section_1_image_name')->nullable();

            $table->string('alt_text_banner')->nullable();
            $table->string('alt_text_section1_image')->nullable();

            $table->text('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();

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
        Schema::dropIfExists('testimonials');
    }
};
