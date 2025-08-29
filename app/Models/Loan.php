<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'member_id', 'staff_id', 'loan_date', 'due_date', 
        'return_date', 'fine_amount', 'status'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function details()
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }
}
