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
        Schema::create('home_choose_us', function (Blueprint $table) {
            $table->id();

            $table->string('s4_chooseus_top_heading')->nullable();
            $table->string('s4_chooseus_heading')->nullable();
            $table->longText('s4_chooseus_description')->nullable();
            $table->string('s4_chooseus_button_name')->nullable();
            $table->string('s4_chooseus_button_url')->nullable();
            $table->string('s4_chooseus_center_image_path')->nullable();
            $table->string('s4_chooseus_center_image_name')->nullable();

            $table->string('s4_chooseus_c1_heading')->nullable();
            $table->longText('s4_chooseus_c1_description')->nullable();
            $table->string('s4_chooseus_c1_image_path')->nullable();
            $table->string('s4_chooseus_c1_image_name')->nullable();
            $table->string('s4_chooseus_c2_heading')->nullable();
            $table->longText('s4_chooseus_c2_description')->nullable();
            $table->string('s4_chooseus_c2_image_path')->nullable();
            $table->string('s4_chooseus_c2_image_name')->nullable();
            $table->string('s4_chooseus_c3_heading')->nullable();
            $table->longText('s4_chooseus_c3_description')->nullable();
            $table->string('s4_chooseus_c3_image_path')->nullable();
            $table->string('s4_chooseus_c3_image_name')->nullable();

            $table->string('s4_chooseus_c4_heading')->nullable();
            $table->longText('s4_chooseus_c4_description')->nullable();
            $table->string('s4_chooseus_c4_image_path')->nullable();
            $table->string('s4_chooseus_c4_image_name')->nullable();
            $table->string('s4_chooseus_c5_heading')->nullable();
            $table->longText('s4_chooseus_c5_description')->nullable();
            $table->string('s4_chooseus_c5_image_path')->nullable();
            $table->string('s4_chooseus_c5_image_name')->nullable();

            $table->string('s4_chooseus_c6_heading')->nullable();
            $table->longText('s4_chooseus_c6_description')->nullable();
            $table->string('s4_chooseus_c6_image_path')->nullable();
            $table->string('s4_chooseus_c6_image_name')->nullable();

            // Alt text fields grouped at bottom
            $table->string('alt_text_s4_chooseus_center_image')->nullable();
            $table->string('alt_text_s4_chooseus_c1_image')->nullable();
            $table->string('alt_text_s4_chooseus_c2_image')->nullable();
            $table->string('alt_text_s4_chooseus_c3_image')->nullable();
            $table->string('alt_text_s4_chooseus_c4_image')->nullable();
            $table->string('alt_text_s4_chooseus_c5_image')->nullable();
            $table->string('alt_text_s4_chooseus_c6_image')->nullable();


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
        Schema::dropIfExists('home_choose_us');
    }
};
