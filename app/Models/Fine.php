<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $fillable = ['loan_id', 'amount', 'paid_date'];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
