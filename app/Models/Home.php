<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Home extends Model
{
    use HasFactory;
    protected $fillable = [
        's1_banner_heading',
        's1_banner_sub_heading',
        's1_banner_button_name',
        's1_banner_button_url',
        's1_banner_media_path',
        's1_banner_media_name',
        's2_banner_heading',
        's2_banner_sub_heading',
        's2_banner_button_name',
        's2_banner_button_url',
        's2_banner_media_path',
        's2_banner_media_name',
        's3_banner_heading',
        's3_banner_sub_heading',
        's3_banner_button_name',
        's3_banner_button_url',
        's3_banner_media_path',
        's3_banner_media_name',
        
        'alt_text_s1_banner',
        'alt_text_s2_banner',
        'alt_text_s3_banner',

        's5_process_heading',
        's5_process_sub_heading',
        's6_feedback_heading',
        's6_feedback_sub_heading',

        's7_call_heading',
        's7_call_sub_heading',
        's7_button_name',
        's7_button_url',
        's7_call_image_path',
        's7_call_image_name',
        'alt_text_s7_call_image_path',
        's8_blog_heading',
        's8_blog_sub_heading',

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
