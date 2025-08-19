<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;
     protected $fillable = [
        'name',
        'designation',
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'linkedin_url',
        'profile_image_path',
        'profile_image_name',
        'alt_text_profile_image',
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
