<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileApp extends Model
{
    use HasFactory;
 

    protected $fillable = [
        'name', 'company_name', 'business_type', 'email', 'phone', 'description'
    ];
}
