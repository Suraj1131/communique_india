<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeAbout extends Model
{
    use HasFactory;
    protected $fillable = [
        's2_aboutus_top_heading',
        's2_aboutus_heading',
        's2_aboutus_description',
        's2_aboutus_card_name',
        's2_aboutus_main_path',
        's2_aboutus_main_name',
        's2_aboutus_card_image_path',
        's2_aboutus_card_image_name',

        's2_aboutus_category_c1_heading',
        's2_aboutus_category_c1_image_path',
        's2_aboutus_category_c1_image_name',
        's2_aboutus_category_c2_heading',
        's2_aboutus_category_c2_image_path',
        's2_aboutus_category_c2_image_name',
        's2_aboutus_category_c3_heading',
        's2_aboutus_category_c3_image_path',
        's2_aboutus_category_c3_image_name',
        's2_aboutus_category_c4_heading',
        's2_aboutus_category_c4_image_path',
        's2_aboutus_category_c4_image_name',

        's2_aboutus_counter_c1_name',
        's2_aboutus_counter_c1_count',
        's2_aboutus_counter_c1_image_path',
        's2_aboutus_counter_c1_image_name',
        's2_aboutus_counter_c2_name',
        's2_aboutus_counter_c2_count',
        's2_aboutus_counter_c2_image_path',
        's2_aboutus_counter_c2_image_name',
        's2_aboutus_counter_c3_name',
        's2_aboutus_counter_c3_count',
        's2_aboutus_counter_c3_image_path',
        's2_aboutus_counter_c3_image_name',
        's2_aboutus_counter_c4_name',
        's2_aboutus_counter_c4_count',
        's2_aboutus_counter_c4_image_path',
        's2_aboutus_counter_c4_image_name',

        's3_service_heading',
        's3_service_sub_heading',
        
        'alt_text_s2_aboutus_main',
        'alt_text_s2_aboutus_card',
        'alt_text_s2_aboutus_category_c1_image',
        'alt_text_s2_aboutus_category_c2_image',
        'alt_text_s2_aboutus_category_c3_image',
        'alt_text_s2_aboutus_category_c4_image',

        'alt_text_s2_aboutus_counter_c1_image',
        'alt_text_s2_aboutus_counter_c2_image',
        'alt_text_s2_aboutus_counter_c3_image',
        'alt_text_s2_aboutus_counter_c4_image',

        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
