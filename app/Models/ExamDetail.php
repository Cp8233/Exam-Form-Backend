<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'father_name',
        'dob',
        'course',
        'roll_number',
        'address',
        'photo',
        'payment_status',
        'transaction_id',
        'receipt_pdf'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
