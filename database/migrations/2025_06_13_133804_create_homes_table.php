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
        Schema::create('homes', function (Blueprint $table) {
            $table->id();

            $table->string('s1_banner_heading')->nullable();
            $table->text('s1_banner_sub_heading')->nullable();
            $table->string('s1_banner_button_name')->nullable();
            $table->string('s1_banner_button_url')->nullable();
            $table->string('s1_banner_media_path')->nullable();
            $table->string('s1_banner_media_name')->nullable();

            $table->string('s2_banner_heading')->nullable();
            $table->text('s2_banner_sub_heading')->nullable();
            $table->string('s2_banner_button_name')->nullable();
            $table->string('s2_banner_button_url')->nullable();
            $table->string('s2_banner_media_path')->nullable();
            $table->string('s2_banner_media_name')->nullable();

            $table->string('s3_banner_heading')->nullable();
            $table->text('s3_banner_sub_heading')->nullable();
            $table->string('s3_banner_button_name')->nullable();
            $table->string('s3_banner_button_url')->nullable();
            $table->string('s3_banner_media_path')->nullable();
            $table->string('s3_banner_media_name')->nullable();

            $table->string('alt_text_s1_banner')->nullable();
            $table->string('alt_text_s2_banner')->nullable();
            $table->string('alt_text_s3_banner')->nullable();

            $table->string('s5_process_heading')->nullable();
            $table->text('s5_process_sub_heading')->nullable();
            $table->string('s6_feedback_heading')->nullable();
            $table->string('s6_feedback_sub_heading')->nullable();

            $table->string('s7_call_heading')->nullable();
            $table->text('s7_call_sub_heading')->nullable();
            $table->string('s7_button_name')->nullable();
            $table->string('s7_button_url')->nullable();
            $table->string('s7_call_image_path')->nullable();
            $table->string('s7_call_image_name')->nullable();
            $table->string('alt_text_s7_call_image_path')->nullable();

            $table->string('s8_blog_heading')->nullable();
            $table->text('s8_blog_sub_heading')->nullable();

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
        Schema::dropIfExists('homes');
    }
};
