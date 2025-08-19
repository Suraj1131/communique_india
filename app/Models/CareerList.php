<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerList extends Model
{
    use HasFactory;
    protected $fillable = [
        'job_title',
        'slug_url',
        'experience',
        'job_type',
        'short_description',
        'long_description',
        'key_responsibilities',
        'requirements',
        'perks_benefits',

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
