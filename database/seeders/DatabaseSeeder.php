<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Device;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@absensi.test'],
            ['name' => 'Admin Sekolah', 'password' => 'password', 'role' => 'admin'],
        );

        Device::updateOrCreate(
            ['name' => 'Terminal Gerbang'],
            ['location' => 'Gerbang Utama', 'active' => true],
        );

        $this->seedSampleStudents();
    }

    /**
     * Data contoh agar terminal dan monitoring bisa langsung dicoba.
     */
    private function seedSampleStudents(): void
    {
        $majors = [
            'TKJ' => 'Teknik Komputer dan Jaringan',
            'AKL' => 'Akuntansi dan Keuangan Lembaga',
            'RPL' => 'Rekayasa Perangkat Lunak',
        ];

        $majorIds = [];
        foreach ($majors as $code => $name) {
            $majorIds[$code] = Major::updateOrCreate(['code' => $code], ['name' => $name])->id;
        }

        $classIds = [];
        foreach (['X TKJ 1', 'X AKL 1', 'XI RPL 1'] as $className) {
            $code = Str::of($className)->after(' ')->before(' ')->value();
            $classIds[$className] = SchoolClass::updateOrCreate(
                ['name' => $className],
                ['major_id' => $majorIds[$code]],
            )->id;
        }

        $names = [
            'Ahmad Fauzi', 'Siti Nurhaliza', 'Budi Santoso', 'Dewi Lestari',
            'Rizky Pratama', 'Anisa Putri', 'Dimas Saputra', 'Maya Anggraini',
            'Fajar Nugroho', 'Intan Permata', 'Bagas Wicaksono', 'Ratna Sari',
        ];

        foreach ($names as $i => $name) {
            $class = array_values($classIds)[$i % count($classIds)];

            $student = Student::updateOrCreate(
                ['student_number' => sprintf('2026%04d', $i + 1)],
                ['name' => $name, 'class_id' => $class, 'active' => true],
            );

            if (! $student->activeCard()->exists()) {
                Card::create([
                    'student_id' => $student->id,
                    'card_identifier' => 'ABS-'.strtoupper(bin2hex(random_bytes(16))),
                    'active' => true,
                    'registered_at' => now(),
                ]);
            }
        }
    }
}
