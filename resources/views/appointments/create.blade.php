@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Book Appointment</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4">
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf

            <input type="hidden" name="doctor_id" value="{{ $doctor->id ?? '' }}">

            @if($doctor)
                <p><strong>Doctor:</strong> {{ $doctor->name }}</p>
            @endif

            <div class="mb-3">
                <label class="form-label">Patient Name</label>
                <input type="text" name="patient_name" class="form-control" value="{{ old('patient_name') }}">
                @error('patient_name')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}">
                @error('date')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Time</label>
                <input type="time" name="time" class="form-control" value="{{ old('time') }}">
                @error('time')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Reason</label>
                <textarea name="reason" class="form-control">{{ old('reason') }}</textarea>
            </div>

            <button class="btn btn-primary">Confirm Booking</button>
        </form>
    </div>
</div>
@endsection
