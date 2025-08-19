<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioBanner extends Model
{
    use HasFactory;
    protected $fillable = [
        'banner_heading',
        'banner_image_path',
        'banner_image_name',
        'alt_text_banner',
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
