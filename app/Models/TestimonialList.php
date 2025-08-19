<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimonialList extends Model
{
    use HasFactory;
     protected $fillable = [
        'testimonial_name',
        'testimonial_location',
        'testimonial_description',
        'testimonial_rating',
        'testimonial_profile_image_path',
        'testimonial_profile_image_name',

        'alt_text_profile_image',

        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
