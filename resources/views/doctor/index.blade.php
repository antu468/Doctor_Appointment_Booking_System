<!DOCTYPE html>
<html>
<head>
    <title>All Doctors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; font-family: Arial, sans-serif; }
        .doctor-card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .doctor-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
        }
        .doctor-info h5 { margin-bottom: 5px; }
        .doctor-info p { margin-bottom: 3px; color: #555; }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4 text-center">All Doctors</h2>

    @foreach($doctors as $doctor)
    <div class="doctor-card">
        <img src="{{ asset('assets/doctor1.png') }}" class="doctor-img">
        <div class="doctor-info">
            <h5>{{ $doctor->name }}</h5>
            <p><strong>Designation:</strong> {{ $doctor->designation }}</p>
            <p><strong>Department:</strong> {{ $doctor->department }}</p>
            <p><strong>Hospital:</strong> {{ $doctor->hospital }}</p>
            <p><strong>Reg No:</strong> {{ $doctor->reg_no }}</p>
            <p><strong>Availability:</strong> {{ $doctor->availability }}</p>
            <p><strong>Fee:</strong> {{ $doctor->fee }} Taka</p>
        </div>

        <div style="class:booking-right;">
            <a href="{{ route('appointments.create', $doctor->id) }}"
                style="background:#2563eb; padding:12px 20px; color:white; text-decoration:none; border-radius:8px; font-weight:bold;">
                Book Appointment
            </a>
        </div>
    </div>
    @endforeach

</div>
</body>
</html>
