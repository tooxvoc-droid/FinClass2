<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'class_id'];
    protected $hidden = ['password', 'remember_token'];

    public function kelas() { return $this->belongsTo(Kelas::class, 'class_id'); }
    public function transactions() { return $this->hasMany(CashTransaction::class, 'user_id'); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isBendahara(): bool { return $this->role === 'bendahara'; }
}