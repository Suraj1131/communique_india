<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioImages extends Model
{
    use HasFactory;
    protected $fillable = [
        'portfolio_id',
        'portfolio_s2_image_path',
        'portfolio_s2_image_name',
        'alt_text',
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
