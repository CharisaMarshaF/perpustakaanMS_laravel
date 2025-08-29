<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'card_number',
        'name',
        'gender',
        'dob',
        'address',
        'phone',
        'email',
        'photo',
        'join_date',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($member) {
            // Ambil id terakhir dan increment
            $lastId = Member::max('id') + 1;
            // Format nomor kartu misalnya: MBR00001
            $member->card_number = 'MBR' . str_pad($lastId, 5, '0', STR_PAD_LEFT);

            // Set join_date otomatis jika kosong
            if (empty($member->join_date)) {
                $member->join_date = now()->toDateString();
            }
        });
    }
}
