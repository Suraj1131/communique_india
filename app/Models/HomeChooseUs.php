<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeChooseUs extends Model
{
    use HasFactory;
      protected $fillable = [
        's4_chooseus_top_heading',
        's4_chooseus_heading',
        's4_chooseus_description',
        's4_chooseus_button_name',
        's4_chooseus_button_url',
        's4_chooseus_center_image_path',
        's4_chooseus_center_image_name',

        's4_chooseus_c1_heading',
        's4_chooseus_c1_description',
        's4_chooseus_c1_image_path',
        's4_chooseus_c1_image_name',
        's4_chooseus_c2_heading',
        's4_chooseus_c2_description',
        's4_chooseus_c2_image_path',
        's4_chooseus_c2_image_name',
        's4_chooseus_c3_heading',
        's4_chooseus_c3_description',
        's4_chooseus_c3_image_path',
        's4_chooseus_c3_image_name',
       
        's4_chooseus_c4_heading',
        's4_chooseus_c4_description',
        's4_chooseus_c4_image_path',
        's4_chooseus_c4_image_name',
        's4_chooseus_c5_heading',
        's4_chooseus_c5_description',
        's4_chooseus_c5_image_path',
        's4_chooseus_c5_image_name',
        's4_chooseus_c6_heading',
        's4_chooseus_c6_description',
        's4_chooseus_c6_image_path',
        's4_chooseus_c6_image_name',

        'alt_text_s4_chooseus_center_image',
        'alt_text_s4_chooseus_c1_image',
        'alt_text_s4_chooseus_c2_image',
        'alt_text_s4_chooseus_c3_image',
        'alt_text_s4_chooseus_c4_image',
        'alt_text_s4_chooseus_c5_image',
        'alt_text_s4_chooseus_c6_image',

        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
