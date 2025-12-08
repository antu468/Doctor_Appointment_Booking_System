<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointment Booking System</title>

    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: auto; }
        .btn { background: #2563eb; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; }
        .btn:hover { background: #1e40af; }

        .card { background: white; padding: 18px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .doctor-img { width: 100%; border-radius: 12px; }
        .badge { display:inline-block; border-radius:999px; padding:10px 20px; font-size:16px; font-weight:600; }
        .badge-available { background:#ecfdf5; color:#16a34a; border:2px solid #bbf7d0; box-shadow: inset 0 1px 0 rgba(255,255,255,0.6); }
        .badge-experience { background:#eff6ff; color:#2563eb; border:2px solid #bfdbfe; box-shadow: inset 0 1px 0 rgba(255,255,255,0.6); }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <header style="background:white; padding:20px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
        <div class="container" style="display:flex; justify-content:space-between; align-items:center;">
            
            <img src="{{ asset('assets/logo.png') }}" width="130">

            <nav style="display:flex; gap:20px; align-items:center;">
                <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Home</a>
                <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Top-Bookings</a>
                <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Blogs</a>
                <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Contact Us</a>

                <a href="#" class="btn">Emergency</a>
            </nav>
        </div>
    </header>

    {{-- HERO SECTION --}}
    <div class="container" style="text-align:center; margin-top:50px;">

        <h1 style="font-size:32px; font-weight:bold;">Dependable Care, Backed by Trusted Professionals.</h1>

        <p style="max-width:650px; margin:auto; color:#555; margin-top:10px;">
            Our experienced doctors deliver complete medical care at your convenience.
        </p>

        {{-- SEARCH BAR --}}
        <div style="margin-top:25px;">
            <input type="text" placeholder="Search doctors, specialties..."
            style="width:400px; padding:12px 15px; border:1px solid #ccc; border-radius:10px;">
            <button class="btn">Search</button>
        </div>

        <div style="display:flex; gap:20px; justify-content:center; margin-top:30px;">
            <img src="{{ asset('assets/doctor2.png') }}" width="450" style="border-radius:15px;">
            <img src="{{ asset('assets/doctor2.png') }}" width="450" style="border-radius:15px;">
        </div>
    </div>

    {{-- BEST DOCTORS --}}
    <div class="container" style="margin-top:70px;">
        <h2 style="text-align:center; font-size:26px; font-weight:bold;">Our Best Doctors</h2>

        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:25px; margin-top:30px;">

            @foreach($doctors as $doctor)
            <div class="card">
                @php
                    $img = $doctor->image ?? 'doctor1.png';
                    if (!preg_match('#^(https?://|/|assets/)#', $img)) {
                        $img = 'assets/' . $img;
                    }
                @endphp
                <img src="{{ asset($img) }}" class="doctor-img">

                <div style="display:flex; gap:12px; margin-top:10px; align-items:center;">
                    <span class="badge badge-available">Available</span>
                    <span class="badge badge-experience">5+ Years Experience</span>
                </div>

                <h3 style="margin-top:10px;">Dr. {{ $doctor->name }}</h3>
                <p style="color:#555;">{{ $doctor->designation }}</p>

                <div class="reg-container"gap:20px;>
                    <span class="reg-text">® Reg No: {{ $doctor->reg_no }}</span>
                </div>

                <a href="{{ route('doctor.details', ['id' => $doctor->id]) }}" class="badge badge-experience" style="display:block; margin-top:15px;">View Details</a>
            </div>
            @endforeach

        </div>

        <div style="text-align:center; margin-top:30px;" class="button">
            <a href="{{route('doctor.index')}}" class="btn">View All Doctors</a>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="container" style="margin-top:70px;">
        
        <h2 style="text-align:center; font-size:26px; font-weight:bold;">We Provide Best Medical Services</h2>

        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:25px; margin-top:30px;">

            <div class="card" style="text-align:center;">
                <img src="{{ asset('assets/doctor.icons.png') }}" width="50">
                <h3 style="font-size:28px;">199+</h3>
                <p>Total Doctors</p>
            </div>

            <div class="card" style="text-align:center;">
                <img src="{{ asset('assets/review.icons.png') }}" width="50">
                <h3 style="font-size:28px;">467+</h3>
                <p>Total Reviews</p>
            </div>

            <div class="card" style="text-align:center;">
                <img src="{{ asset('assets/patient.icons.png') }}" width="50">
                <h3 style="font-size:28px;">1900+</h3>
                <p>Patients</p>
            </div>

            <div class="card" style="text-align:center;">
                <img src="{{ asset('assets/stuffs.icons.png') }}" width="50">
                <h3 style="font-size:28px;">300+</h3>
                <p>Total Staffs</p>
            </div>

        </div>
    </div>

    {{-- FOOTER --}}
    <footer style="background:#FFFFFF; padding:40px; text-align:center; color:white; margin-top:70px;">

        <img src="{{ asset('assets/logo.png') }}" width="120">

        <div style="margin-top:20px; display:flex; justify-content:center; gap:20px;">
            <a href="#"><img src="{{ asset('assets/facebok.logo.png') }}" width="30"></a>
            <a href="#"><img src="{{ asset('assets/twitter.logo.png') }}" width="30"></a>
            <a href="#"><img src="{{ asset('assets/linkdin.png') }}" width="30"></a>
            <a href="#"><img src="{{ asset('assets/youtube.png') }}" width="30"></a>
        </div>
           <div class="flex justify-center gap-6 mt-4" style="justify-content:center;">
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Home</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Top-Bookings</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Blogs</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Contact Us</a>
        </div>


        <p style="color:#bbb; margin-top:20px;">© 2025 Phudu – All Rights Reserved.</p>

    </footer>

</body>
</html>
