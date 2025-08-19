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
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            
            $table->string('banner_heading')->nullable();
            $table->string('banner_image_path')->nullable();
            $table->string('banner_image_name')->nullable();

            $table->string('section_1_heading')->nullable();
            $table->text('section_1_sub_heading')->nullable();
            $table->longText('section_1_description')->nullable();
            $table->string('section_1_center_image_path')->nullable();
            $table->string('section_1_center_image_name')->nullable();
            $table->string('s1_c1_heading')->nullable();
            $table->longText('s1_c1_description')->nullable();
            $table->string('s1_c2_heading')->nullable();
            $table->longText('s1_c2_description')->nullable();
            $table->string('s1_c3_heading')->nullable();
            $table->longText('s1_c3_description')->nullable();

            $table->string('section_2_top_heading')->nullable();
            $table->string('section_2_heading')->nullable();
            $table->longText('section_2_description')->nullable();
            $table->string('s2_before_image_path')->nullable();
            $table->string('s2_before_image_name')->nullable();
            $table->string('s2_after_image_path')->nullable();
            $table->string('s2_after_image_name')->nullable();

            $table->string('s3_portfolio_heading')->nullable();
            $table->text('s3_portfolio_sub_heading')->nullable();
            $table->string('s4_process_heading')->nullable();
            $table->text('s4_process_sub_heading')->nullable();

            $table->string('s4_process_c1_heading')->nullable();
            $table->longText('s4_process_c1_description')->nullable();
            $table->string('s4_process_c1_image_path')->nullable();
            $table->string('s4_process_c1_image_name')->nullable();
            $table->string('s4_process_c2_heading')->nullable();
            $table->longText('s4_process_c2_description')->nullable();
            $table->string('s4_process_c2_image_path')->nullable();
            $table->string('s4_process_c2_image_name')->nullable();
            $table->string('s4_process_c3_heading')->nullable();
            $table->longText('s4_process_c3_description')->nullable();
            $table->string('s4_process_c3_image_path')->nullable();
            $table->string('s4_process_c3_image_name')->nullable();

            $table->string('s4_process_c4_heading')->nullable();
            $table->longText('s4_process_c4_description')->nullable();
            $table->string('s4_process_c4_image_path')->nullable();
            $table->string('s4_process_c4_image_name')->nullable();

            $table->string('s5_our_team_heading')->nullable();
            $table->text('s5_our_team_sub_heading')->nullable();

            $table->string('alt_text_banner')->nullable();
            $table->string('alt_text_s1_center_image')->nullable();
            $table->string('alt_text_s2_before_image')->nullable();
            $table->string('alt_text_s2_after_image')->nullable();
            
            $table->string('alt_text_process_c1_image')->nullable();
            $table->string('alt_text_process_c2_image')->nullable();
            $table->string('alt_text_process_c3_image')->nullable();
            $table->string('alt_text_process_c4_image')->nullable();
            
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
        Schema::dropIfExists('abouts');
    }
};
