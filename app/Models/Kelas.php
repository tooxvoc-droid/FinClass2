<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    
    protected $fillable = [
        'class_name',
        'kas_amount',
        'kas_day',
    ];

    protected $casts = [
        'kas_amount' => 'decimal:2',
    ];

    public function users() { return $this->hasMany(User::class, 'class_id'); }
    public function students() { return $this->hasMany(Student::class, 'class_id'); }
    public function transactions() { return $this->hasMany(CashTransaction::class, 'class_id'); }
    public function reports() { return $this->hasMany(CashReport::class, 'class_id'); }

    public function getKasDayNameAttribute(): string
    {
        $days = [
            'senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu',
            'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu',
        ];
        return $days[$this->kas_day] ?? 'Senin';
    }

    public function getKasDayCarbonAttribute(): int
    {
        $map = [
            'senin' => 1, 'selasa' => 2, 'rabu' => 3,
            'kamis' => 4, 'jumat' => 5, 'sabtu' => 6,
        ];
        return $map[$this->kas_day] ?? 1;
    }

    public function getKasDateForWeek(string $period, int $weekNumber): ?\Carbon\Carbon
    {
        $date = \Carbon\Carbon::createFromFormat('Y-m', $period);
        $targetDay = $this->kas_day_carbon;
        
        $firstDay = $date->copy()->startOfMonth();
        $firstKasDate = $firstDay->copy();
        
        while ($firstKasDate->dayOfWeek !== $targetDay) {
            $firstKasDate->addDay();
            if ($firstKasDate->month !== $date->month) return null;
        }
        
        $kasDate = $firstKasDate->copy()->addWeeks($weekNumber - 1);
        
        if ($kasDate->month !== $date->month) return null;
        
        return $kasDate;
    }

    public function isWeekPassed(string $period, int $weekNumber): bool
    {
        $kasDate = $this->getKasDateForWeek($period, $weekNumber);
        return $kasDate && $kasDate->isPast();
    }
}