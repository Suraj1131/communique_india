<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimonialClient extends Model
{
    use HasFactory;
    protected $fillable = [
        'testimonial_id',
        'testimonial_client_image_path',
        'testimonial_client_image_name',
        'alt_text',

        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
