<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialTransactionProfile extends Model
{
    protected $table = 'Special_Transaction_Profile'; // Exact table name
    protected $primaryKey = 'Trans_Id'; // Your primary key

    public $timestamps = false; // If your table doesn't have created_at/updated_at

    protected $fillable = [
        'Trans_Id',
        'Date',
        'Mondoli_Name',
        'Name',
        'Class',
        'Amount',
        'Cause',
    ];
}
