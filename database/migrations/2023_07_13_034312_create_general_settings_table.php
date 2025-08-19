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
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();

            $table->string('banner_heading')->nullable();
            $table->string('banner_image_path')->nullable();
            $table->string('banner_image_name')->nullable();

            $table->string('contact_heading')->nullable();
            $table->string('contact_sub_heading')->nullable();
            $table->longText('contact_description')->nullable();
            $table->string('opening_hr')->nullable();
            $table->string('closing_time')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->longText('address')->nullable();
            $table->string('map_link')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('twitter_url')->nullable();

            $table->string('support_heading')->nullable();
            $table->string('support_helpline_no')->nullable();
            $table->string('support_button_name')->nullable();
            $table->string('support_button_url')->nullable();
            $table->string('support_image_path')->nullable();
            $table->string('support_image_name')->nullable();

            $table->string('alt_text_banner')->nullable();
            $table->string('alt_text_support_image')->nullable();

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
        Schema::dropIfExists('general_settings');
    }
};
