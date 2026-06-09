<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashTransaction extends Model
{
    protected $fillable = [
        'class_id', 'student_id', 'user_id', 'type',
        'amount', 'week_of_month', 'period', 'description', 'transaction_date'
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
        'week_of_month' => 'integer',
    ];

    public function kelas() { return $this->belongsTo(Kelas::class, 'class_id'); }
    public function student() { return $this->belongsTo(Student::class, 'student_id'); }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
}