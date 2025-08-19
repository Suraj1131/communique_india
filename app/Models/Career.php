<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    use HasFactory;
    protected $fillable = [
        'banner_heading',
        'banner_image_path',
        'banner_image_name',

        'section_1_heading',
        'section_1_sub_heading',
        'section_1_description',
        'section_1_image_path',
        'section_1_image_name',
        'alt_text',
        'alt_text_banner',
        'section_2_heading',
        'section_2_sub_heading',
        
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
