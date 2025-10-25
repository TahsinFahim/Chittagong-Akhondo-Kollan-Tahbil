<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialAccount extends Model
{
    use HasFactory;

    protected $table = 'SpecialAccount'; 
    
    public $timestamps = false; 

    protected $fillable = [
        'Acc_Id',
        'Benifit',
        'Education_Fund',
        'Development_Fund',
        'Poor_Fund',
        'Ctg_Tem_Fund',
        'Previous_Total_Benifit',
    ];
}
