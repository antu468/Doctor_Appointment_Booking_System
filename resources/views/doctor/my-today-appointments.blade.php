<!DOCTYPE html>
<html>
<head>
    <title>My Today Appointments</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
        body { background: #fafafa; font-family: Arial, sans-serif; }
        .appointment-card {
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff;
            padding: 18px;
            margin-bottom: 18px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .card-top { display:flex; justify-content:space-between; align-items:center; gap:16px }
        .doctor-info { display:flex; gap:12px; align-items:center }
        .doctor-meta { line-height:1.1 }
        .doctor-meta h5 { margin:0; font-size:15px }
        .doctor-meta p { margin:4px 0 0 0; color:#6b7280; font-size:13px }

        .fee { text-align:right; color:#6b7280; font-size:13px }
        .fee .amount { font-weight:700; color:#111 }

        .cancel-btn {
            display:block;
            width:100%;
            border-radius:28px;
            padding:10px 12px;
            color:#ef4444;
            border:1px solid rgba(239,68,68,0.2);
            background:transparent;
            font-weight:600;
            text-align:center;
        }
        .cancel-btn:hover { background:#ef4444; color:#fff; border-color:#ef4444 }

        footer { background:#fff; padding:40px 10px; text-align:center; margin-top:60px }
        nav a { color:#000; text-decoration:none; margin:0 12px }
    </style>
    

</head>                  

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

    @php
        // Support both controller variants: prefer $todayAppointments if present, otherwise $appointments
        $todayList = ${'todayAppointments'} ?? ($appointments ?? collect());
    @endphp
    
    @forelse($todayList as $appoint)
            <div class="appointment-card">
                <div class="card-left">
                

                <div style="width:86px;border-radius:8px;object-fit:cover;"></div>
                <div class="doctor-meta">
                    <h5> {{ $appoint->doctor->name ?? 'Doctor' }}</h5>
                    <p>{{ $appoint->doctor->designation ?? '' }}</p>
                </div>
                <div class="fee">
                    <div>Appointment Fee :</div>
                    <div class="amount">{{ $appoint->doctor->fee ?? '0' }} Taka + Vat</div>
                </div>
            </div>

            <form method="POST" action="{{ route('cancel.appointment', $appoint->id) }}">
                @csrf
                <button type="submit" class="cancel-btn mt-2">Cancel Appointment</button>
            </form>
            

            
        </div>
    @empty
        <p class="text-center text-muted">No appointments found for today.</p>
    @endforelse


    @php
        $historyList = ${'historyAppointments'} ?? collect();
    @endphp

    @forelse($historyList as $appoint)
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
                    <p class="text-muted" style="margin:4px 0;">Patient: {{ $appoint->user->name ?? ($appoint->patient_name ?? '—') }}</p>
                    <p class="text-muted" style="margin:4px 0;">Date: {{ $appoint->date }} &middot; Time: {{ $appoint->time }}</p>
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
