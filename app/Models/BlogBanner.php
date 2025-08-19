<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogBanner extends Model
{
    use HasFactory;
    protected $fillable = [
        'blog_banner_heading',
        'blog_banner_image_path',
        'blog_banner_image_name',
        'alt_text',
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
