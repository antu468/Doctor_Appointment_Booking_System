<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Doctor::create([
            'name' => 'Dr. Samiya Sultana',
            'image' => 'assets/doctor1.png',
            'designation' => 'MBBS, MD – General Medicine, DNB',
            'hospital' => 'TMSS Medical College & Rafatullah Community Hospital, Bogura',
            'reg_no' => 'BD-12415589',
            'availability' => 'Saturday, Monday, Wednesday',
            'fee' => 1500,
        ]);

    }
}
