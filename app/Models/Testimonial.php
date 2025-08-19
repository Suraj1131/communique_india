<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;
    protected $fillable = [
        'banner_heading',
        'banner_image_path',
        'banner_image_name',
        'section_1_heading',
        'section_1_sub_heading',
        'section_1_yt_url',
        'section_1_image_path',
        'section_1_image_name',
        
        'alt_text_banner',
        'alt_text_section1_image',
       
        'meta_title',
        'meta_keyword',
        'meta_description',

        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
