<?php

namespace Tests\Feature;

use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolClassRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_and_major_student_relations_use_class_id(): void
    {
        $major = Major::create(['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak']);
        $class = SchoolClass::create(['name' => 'XI RPL 1', 'major_id' => $major->id]);
        $student = Student::create([
            'student_number' => '20260001',
            'name' => 'Siswa Test',
            'class_id' => $class->id,
            'active' => true,
        ]);

        $this->assertTrue($class->students()->whereKey($student->id)->exists());
        $this->assertTrue($major->students()->whereKey($student->id)->exists());
    }
}
