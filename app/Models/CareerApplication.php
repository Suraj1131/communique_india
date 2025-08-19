<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'job_id',
        'email',
        'mobile',
        'message',
        'resume',

        'created_ip_address',
        'modified_ip_address',
        'created_by',
        'modified_by',
        'status', 
    ];

    public function jobinfo()
    {
        return $this->belongsTo(CareerList::class,'job_id');
    }
}
