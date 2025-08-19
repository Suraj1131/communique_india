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
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();

            $table->string('category')->nullable();
            $table->string('portfolio_heading')->nullable();
            $table->string('overview_heading')->nullable();
            $table->string('slug_url')->nullable();
            $table->longText('description_1')->nullable();
            $table->longText('description_2')->nullable();

            $table->string('banner_image_path')->nullable();
            $table->string('banner_image_name')->nullable();
            $table->string('portfolio_image_path')->nullable();
            $table->string('portfolio_image_name')->nullable();

            $table->string('architect')->nullable();
            $table->string('client')->nullable();
            $table->string('terms')->nullable();
            $table->string('project_type')->nullable();
            $table->string('strategy')->nullable();
            $table->string('date')->nullable();
            
            $table->string('section_3_heading')->nullable();
            $table->longText('section_3_description')->nullable();
            $table->text('section_3_quote')->nullable();
            $table->string('section_3_name')->nullable();
            $table->string('section_3_video_path')->nullable();
            $table->string('section_3_video_name')->nullable();
            $table->string('section_3_video_yt_path')->nullable();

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
        Schema::dropIfExists('portfolios');
    }
};
