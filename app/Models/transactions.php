<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transactions extends Model
{
     protected $fillable = [
        'name_transaction',
        'date_transaction',
        'type_transaction',
        'amount_transaction',
    ];
}
