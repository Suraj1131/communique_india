<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $fillable = [
        'heading',
        'date',
        'added_by',
        'slug_url',
        'short_description',
        'long_description',

        'meta_title',
        'meta_keyword',
        'meta_description',

        'blog_image_path',
        'blog_image_name',
        'alt_text',
        
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
