<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;
    protected $fillable = [
        'category',
        'portfolio_heading',
        'overview_heading',
        'slug_url',
        'description_1',
        'description_2',
        'banner_image_path',
        'banner_image_name',
        'portfolio_image_path',
        'portfolio_image_name',

        'architect',
        'client',
        'terms',
        'project_type',
        'strategy',
        'date',

        'section_3_heading',
        'section_3_description',
        'section_3_quote',
        'section_3_name',
        'section_3_video_path',
        'section_3_video_name',
        'section_3_video_yt_path',
        'alt_text_section3_video_image',
        'alt_text_banner',
        'alt_text_portfolio_image',
        'alt_text_section_3_video_image',
        'meta_title',
        'meta_keyword',
        'meta_description',

        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];


    public function categories()
    {
        return $this->belongsTo(PortfolioCategory::class,'category')->where('status','active');
    }
}
