<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Add this since your DB has deleted_at

class Applied extends Model
{
    use HasFactory, SoftDeletes;

    // This allows the Controller to save data into these columns
    protected $fillable = [
        'subject',
        'name',
        'email',
        'phone',
        'file'
    ];
}
