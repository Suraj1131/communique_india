<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralSettings extends Model
{
    use HasFactory;
    protected $fillable = [
        'banner_heading',
        'banner_image_path',
        'banner_image_name',

        'contact_heading',
        'contact_sub_heading',
        'contact_description',
        'opening_hr',
        'closing_time',
        'email',
        'mobile',
        'address',
        'map_link',

        'facebook_url',
        'linkedin_url',
        'instagram_url',
        'twitter_url',

        'support_heading',
        'support_helpline_no',
        'support_button_name',
        'support_button_url',
        'support_image_path',
        'support_image_name',

        'alt_text_banner',
        'alt_text_support_image',
        
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status',
    ];
}
