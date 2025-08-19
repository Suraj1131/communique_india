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
        Schema::create('home_abouts', function (Blueprint $table) {
            $table->id();
            
            $table->string('s2_aboutus_top_heading')->nullable();
            $table->string('s2_aboutus_heading')->nullable();
            $table->longText('s2_aboutus_description')->nullable();
            $table->string('s2_aboutus_card_name')->nullable();
            $table->string('s2_aboutus_main_path')->nullable();
            $table->string('s2_aboutus_main_name')->nullable();
            $table->string('s2_aboutus_card_image_path')->nullable();
            $table->string('s2_aboutus_card_image_name')->nullable();

            $table->string('s2_aboutus_category_c1_heading')->nullable();
            $table->string('s2_aboutus_category_c1_image_path')->nullable();
            $table->string('s2_aboutus_category_c1_image_name')->nullable();
            $table->string('s2_aboutus_category_c2_heading')->nullable();
            $table->string('s2_aboutus_category_c2_image_path')->nullable();
            $table->string('s2_aboutus_category_c2_image_name')->nullable();
            $table->string('s2_aboutus_category_c3_heading')->nullable();
            $table->string('s2_aboutus_category_c3_image_path')->nullable();
            $table->string('s2_aboutus_category_c3_image_name')->nullable();
            $table->string('s2_aboutus_category_c4_heading')->nullable();
            $table->string('s2_aboutus_category_c4_image_path')->nullable();
            $table->string('s2_aboutus_category_c4_image_name')->nullable();

            $table->string('s2_aboutus_counter_c1_name')->nullable();
            $table->string('s2_aboutus_counter_c1_count')->nullable();
            $table->string('s2_aboutus_counter_c1_image_path')->nullable();
            $table->string('s2_aboutus_counter_c1_image_name')->nullable();
            $table->string('s2_aboutus_counter_c2_name')->nullable();
            $table->string('s2_aboutus_counter_c2_count')->nullable();
            $table->string('s2_aboutus_counter_c2_image_path')->nullable();
            $table->string('s2_aboutus_counter_c2_image_name')->nullable();
            $table->string('s2_aboutus_counter_c3_name')->nullable();
            $table->string('s2_aboutus_counter_c3_count')->nullable();
            $table->string('s2_aboutus_counter_c3_image_path')->nullable();
            $table->string('s2_aboutus_counter_c3_image_name')->nullable();
            $table->string('s2_aboutus_counter_c4_name')->nullable();
            $table->string('s2_aboutus_counter_c4_count')->nullable();
            $table->string('s2_aboutus_counter_c4_image_path')->nullable();
            $table->string('s2_aboutus_counter_c4_image_name')->nullable();

            $table->string('s3_service_heading')->nullable();
            $table->text('s3_service_sub_heading')->nullable();
            
            $table->string('alt_text_s2_aboutus_main')->nullable();
            $table->string('alt_text_s2_aboutus_card')->nullable();

            $table->string('alt_text_s2_aboutus_category_c1_image')->nullable();
            $table->string('alt_text_s2_aboutus_category_c2_image')->nullable();
            $table->string('alt_text_s2_aboutus_category_c3_image')->nullable();
            $table->string('alt_text_s2_aboutus_category_c4_image')->nullable();

            $table->string('alt_text_s2_aboutus_counter_c1_image')->nullable();
            $table->string('alt_text_s2_aboutus_counter_c2_image')->nullable();
            $table->string('alt_text_s2_aboutus_counter_c3_image')->nullable();
            $table->string('alt_text_s2_aboutus_counter_c4_image')->nullable();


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
        Schema::dropIfExists('home_abouts');
    }
};
