<!DOCTYPE html>
<html>
<head>
    <title>My Today Appointments</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: "Inter", sans-serif;
            background: #f5f5f5;
        }
        .appointment-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            background: #fff;
            padding: 20px;
            margin-bottom: 15px;
        }
        .cancel-btn {
            border: 1px solid red;
            background: #fff;
            color: red;
            border-radius: 30px;
            padding: 8px 16px;
        }
        .cancel-btn:hover {
            background: red;
            color: #fff;
        }
        canvas {
            background: #fff;
            border-radius: 12px;
            padding: 10px;
        }
    </style>
</head>

<body>

<div class="container" style="display:flex; justify-content:space-between; align-items:center;">
    <img src="{{ asset('assets/logo.png') }}" width="130">

    <nav style="display:flex; gap:20px; align-items:center;">
        <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Home</a>
        <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Top-Bookings</a>
        <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Blogs</a>
        <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Contact Us</a>

        <a href="#" class="btn btn-primary" style="padding:10px 16px;">Emergency</a>
    </nav>
</div>
    

<div class="container py-5">

    <!-- Chart Section -->
    <canvas id="appointmentsChart"></canvas>

    <script>
        const ctx = document.getElementById('appointmentsChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Dr. Rahman','Dr. Dhaman','Dr. Singh','Dr. Hasan','Dr. Prabhakar','Dr. Subarna'],
                datasets: [{
                    data: [200,400,800,1600,800,1200],
                    borderWidth: 2
                }]
            }
        });
    </script>

    <h3 class="text-center mt-5">My Today Appointments</h3>
    <p class="text-center text-muted">Only appointments scheduled for today are shown here.</p>

    @forelse($appointments as $appoint)
        <div class="appointment-card">
            <div style="display:flex; gap:20px; align-items:center;">
                @php
                    $img = $appoint->doctor->image ?? 'doctor1.png';
                    if (!preg_match('#^(https?://|/|assets/)#', $img)) {
                        $img = 'assets/' . $img;
                    }
                @endphp

                <div style="width:110px;">
                    <img src="{{ asset($img) }}" width="100%" style="border-radius:8px;">
                </div>

                <div style="flex:1;">
                    <h5 style="margin:0;">Dr. {{ $appoint->doctor->name ?? 'Doctor' }}</h5>
                    <p class="text-muted" style="margin:4px 0;">{{ $appoint->doctor->designation ?? '' }}</p>
                    <p class="text-muted" style="margin:4px 0;">Patient: {{ $appoint->user->name ?? '—' }}</p>
                </div>

                <div style="text-align:right; width:180px;">
                    <div style="color:#666; font-size:13px;">Appointment Fee :</div>
                    <div style="font-weight:700;">{{ $appoint->doctor->fee ?? '0' }} Taka + Vat</div>
                    <div style="margin-top:12px;">
                        <form method="POST" action="{{ route('cancel.appointment', $appoint->id) }}">
                            @csrf
                            <button class="cancel-btn">Cancel Appointment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">No appointments found.</p>
    @endforelse

</div>





<footer style="background:#FFFFFF; padding:40px; text-align:center; color:white; margin-top:60px;">

    <img src="{{ asset('assets/logo.png') }}" width="120">

    <div 
        style="margin-top:20px; display:flex; justify-content:center; gap:20px;">
            <a href="#"><img src="{{ asset('assets/facebok.logo.png') }}" width="30"></a>
            <a href="#"><img src="{{ asset('assets/twitter.logo.png') }}" width="30"></a>
            <a href="#"><img src="{{ asset('assets/linkdin.png') }}" width="30"></a>
            <a href="#"><img src="{{ asset('assets/youtube.png') }}" width="30"></a>
    </div>

    </div>
           <div class="flex justify-center gap-6 mt-4" style="justify-content:center;">
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Home</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Top-Bookings</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Blogs</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Contact Us</a>
    </div>

    <p style="margin-top:20px; color:#bbb;">© 2025 Phudu – All Rights Reserved.</p>
</footer>

</body>
</html>
