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
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            $table->string('service_name')->nullable();
            $table->string('slug_url')->nullable();
            $table->longText('description_1')->nullable();
            $table->longText('description_2')->nullable();
            $table->text('key_point')->nullable();
            $table->string('banner_image_path')->nullable();
            $table->string('banner_image_name')->nullable();
            $table->string('service_image_path')->nullable();
            $table->string('service_image_name')->nullable();

            $table->string('alt_text')->nullable();
            $table->string('alt_text_banner')->nullable();

            $table->string('faq_heading')->nullable();
            $table->longText('faq_description')->nullable();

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
        Schema::dropIfExists('services');
    }
};
