<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YearAllotment extends Model
{
    protected $table = 'YearAllotment'; 
    protected $primaryKey = 'Year';     
    public $incrementing = false;      
    public $timestamps = false;        

    protected $fillable = [
        'Year',
        'Education',
        'Development',
        'Poor',
        'Ctg_Tem',
    ];
}
