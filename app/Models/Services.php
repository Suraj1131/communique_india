<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    use HasFactory;
    protected $fillable = [
        'service_name',
        'slug_url',
        'description_1',
        'description_2',
        'key_point',
        'banner_image_path',
        'banner_image_name',
        'service_image_path',
        'service_image_name',
        'alt_text',
        'alt_text_banner',
        'faq_heading',
        'faq_description',
      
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
