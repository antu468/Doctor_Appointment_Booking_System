<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Appointment;

class DoctorController extends Controller
{
    public function show($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctor.details', compact('doctor'));
    }

    public function index()
    {
        $doctors = Doctor::all(); // You can later add pagination or top-rated filter
        return view('doctor.index', compact('doctors'));
    }

}

