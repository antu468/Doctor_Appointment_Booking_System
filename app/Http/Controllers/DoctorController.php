<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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

    public function myTodayAppointments()
    {
        // 1️⃣ Current logged-in user
        $user = Auth::user();

        // 2️⃣ Corresponding doctor record
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (!$doctor) {
            return redirect()->back()->with('error', 'Doctor profile not found.');
        }

        // 3️⃣ Today's date
        $today = Carbon::today();

        // 4️⃣ Fetch today's appointments for this doctor (eager-load patient)
        $todayAppointments = Appointment::with('user', 'doctor')
                   ->where('doctor_id', $doctor->id)
                   ->whereDate('date', $today)
                   ->where('status', '!=', 'Cancelled')
                   ->orderBy('time', 'asc')
                   ->get();

        // 5️⃣ Also fetch recent booking history for this doctor (last 20)
        $historyAppointments = Appointment::with('user', 'doctor')
                ->where('doctor_id', $doctor->id)
                ->where('status', '!=', 'Cancelled')
                ->orderBy('date', 'desc')
                ->orderBy('time', 'desc')
                ->limit(20)
                ->get();

        // 6️⃣ Pass appointments to view
        return view('doctor.my-today-appointments', compact('todayAppointments', 'historyAppointments', 'doctor'));
    }

    /**
     * Return all doctors' names and fees as JSON for the live chart.
     */
    public function feesJson()
    {
        $doctors = Doctor::select('name', 'fee')->get();

        // Ensure we return simple arrays for the frontend
        $data = $doctors->map(function ($d) {
            return [
                'name' => $d->name,
                'fee'  => (float) ($d->fee ?? 0),
            ];
        });

        return response()->json($data);
    }


}

