<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUsEnqury extends Model
{
    use HasFactory;

    protected $fillable = [
        
        'name',
        'email',
        'phone',
        'subject',
        'message',

        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
