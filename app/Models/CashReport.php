<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashReport extends Model
{
    protected $fillable = ['class_id', 'period', 'total_income', 'total_expense', 'final_balance'];

    public function kelas() { return $this->belongsTo(Kelas::class, 'class_id'); }
}