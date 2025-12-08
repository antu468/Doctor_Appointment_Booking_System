<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;

class AppointmentController extends Controller
{
    /**
     * Show the booking form. Accepts optional doctor_id query param.
     */
    public function create(Request $request)
    {
        $doctor = null;
        if ($request->has('doctor_id')) {
            $doctor = Doctor::find($request->get('doctor_id'));
        }

        return view('appointments.create', compact('doctor'));
    }

    /**
     * Store a new appointment.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'patient_name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|string',
            'reason' => 'nullable|string',
        ]);

        Appointment::create($data);

        return redirect()->route('doctor.details', ['id' => $data['doctor_id']])->with('success', 'Appointment booked successfully.');
    }

     public function todayAppointments()
    {
        $appointments = Appointment::with('doctor')
            ->where('id', auth()->id())
            ->whereDate('date', today())
            ->get();

        return view('doctor.my-today-appointments', compact('appointments'));
    }

    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);

        $appointment->update([
            'status' => 'cancelled'
        ]);

        return back()->with('success', 'Appointment cancelled!');
    }


}
