<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;

class AppointmentController extends Controller
{
    /**
     * Show booking form with optional doctor selection.
     */
    public function create(Request $request)
    {
        $doctor = null;

        if ($request->has('doctor_id')) {
            $doctor = Doctor::find($request->doctor_id);
        }

        return view('appointments.create', compact('doctor'));
    }

  
    public function store(Request $request)
    {
        
        $data = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date'      => 'required|date',
            'time'      => 'required',
        ]);

        
        $data['id'] = auth()->id();
        $data['status'] = 'Pending';

        Appointment::create($data);

        return redirect()
            ->route('doctor.details', ['id' => $data['doctor_id']])
            ->with('success', 'Appointment booked successfully.');
    }

    public function todayAppointments()
    {
        // Logged-in user MUST be a doctor
        $doctor = auth()->user()->doctor;

        if (!$doctor) {
            return abort(403, "You are not a doctor.");
        }

        $appointments = Appointment::with('user') // load patient info
            ->where('doctor_id', $doctor->id)
            ->whereDate('date', today())
            ->orderBy('time', 'ASC')
            ->get();

        return view('doctor.my-today-appointments', compact('appointments', 'doctor'));
    }

    /**
     * Cancel appointment.
     */
    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);

        $appointment->update([
            'status' => 'Cancelled'
        ]);

        return back()->with('success', 'Appointment cancelled successfully!');
    }
}
