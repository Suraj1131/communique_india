<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;
    protected $fillable = [
        'banner_heading',
        'banner_image_path',
        'banner_image_name',

        'section_1_heading',
        'section_1_sub_heading',
        'section_1_description',
        'section_1_center_image_path',
        'section_1_center_image_name',
        's1_c1_heading',
        's1_c1_description',
        's1_c2_heading',
        's1_c2_description',
        's1_c3_heading',
        's1_c3_description',

        'section_2_top_heading',
        'section_2_heading',
        'section_2_description',
        's2_before_image_path',
        's2_before_image_name',
        's2_after_image_path',
        's2_after_image_name',

        's3_portfolio_heading',
        's3_portfolio_sub_heading',

        's4_process_heading',
        's4_process_sub_heading',

        's4_process_c1_heading',
        's4_process_c1_description',
        's4_process_c1_image_path',
        's4_process_c1_image_name',
        's4_process_c2_heading',
        's4_process_c2_description',
        's4_process_c2_image_path',
        's4_process_c2_image_name',
        's4_process_c3_heading',
        's4_process_c3_description',
        's4_process_c3_image_path',
        's4_process_c3_image_name',
        's4_process_c4_heading',
        's4_process_c4_description',
        's4_process_c4_image_path',
        's4_process_c4_image_name',

        's5_our_team_heading',
        's5_our_team_sub_heading',

        'alt_text_banner',
        'alt_text_s1_center_image',
        'alt_text_s2_before_image',
        'alt_text_s2_after_image',
        'alt_text_process_c1_image',
        'alt_text_process_c2_image',
        'alt_text_process_c3_image',
        'alt_text_process_c4_image',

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
