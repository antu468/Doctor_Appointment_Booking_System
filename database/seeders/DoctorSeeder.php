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
            'name' => 'Dr. Cameron Williamson',
            'image' => 'assets/doctor1.png',
            'designation' => 'MBBS, MD – General Medicine, DNB',
            'hospital' => 'TMSS Medical College & Rafatullah Community Hospital, Bogura',
            'reg_no' => 'BD-124152454',
            'availability' => 'Sunday, Monday, Thursday',
            'fee' => 273,
        ]);

    }
}
