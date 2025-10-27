<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTransactions extends Model
{
    protected $table = 'user_transactions';

    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'type',
        'amount',
        'description',
    ];
}
