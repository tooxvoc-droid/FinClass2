<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['class_id', 'name', 'nisn', 'absent_number'];

    public function kelas() { return $this->belongsTo(Kelas::class, 'class_id'); }
    public function transactions() { return $this->hasMany(CashTransaction::class, 'student_id'); }
}