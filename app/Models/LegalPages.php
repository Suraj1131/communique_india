<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalPages extends Model
{
    use HasFactory;
    protected $fillable = [
        'page_name',
        'description',
        'banner_image',
        'banner_image_name',
        'alt_text_banner',
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status',
    ];
}
