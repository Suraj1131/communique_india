<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceFAQs extends Model
{
    use HasFactory;
    protected $fillable = [
        'service_id',
        'faq_question',
        'faq_answer',
      
        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];
}
