<?php

namespace Database\Seeders;

use App\Models\CashTransaction;
use App\Models\Kelas;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@finclass.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'remember_token' => Str::random(60),
        ]);

        // Data Kelas dengan Pengaturan Kas Berbeda
        $kelasData = [
            ['class_name' => 'X IPA 1', 'kas_amount' => 5000, 'kas_day' => 'senin'],
        ];

        $kelasObjects = [];
        foreach ($kelasData as $kd) {
            $kelasObjects[$kd['class_name']] = Kelas::create($kd);
        }

        $this->command->info('✅ ' . count($kelasData) . ' kelas dibuat dengan pengaturan kas berbeda');

        // Bendahara
        $bendaharaData = [
            ['name' => 'Budi Santoso', 'email' => 'budi@finclass.id', 'kelas' => 'X IPA 1'],
        ];

        $bendaharaUsers = [];
        foreach ($bendaharaData as $bd) {
            $bendaharaUsers[$bd['kelas']] = User::create([
                'name' => $bd['name'],
                'email' => $bd['email'],
                'password' => Hash::make('password'),
                'role' => 'bendahara',
                'class_id' => $kelasObjects[$bd['kelas']]->id,
                'remember_token' => Str::random(60),
            ]);
        }

        $this->command->newLine();
        $this->command->info('╔══════════════════════════════════════════════╗');
        $this->command->info('║  🎉 SEEDING BERHASIL!                        ║');
        $this->command->info('╠══════════════════════════════════════════════╣');
        $this->command->info('║  Admin: admin@finclass.id / password         ║');
        $this->command->info('║  Bendahara: [nama]@finclass.id / password    ║');
        $this->command->info('╚══════════════════════════════════════════════╝');
    }
}