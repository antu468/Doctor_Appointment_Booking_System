<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; }
    .container { max-width: 1200px; margin:auto; padding:20px; }

    .btn { background:#2563eb; color:white; padding:12px 25px;
           border-radius:10px; text-decoration:none; text-align:center; display:inline-block; }

    .btn:hover { background:#1e40af; }

    .card {
        background:white; padding:25px; border-radius:14px;
        box-shadow:0 2px 8px rgba(0,0,0,0.1); margin-top:20px;
    }

    .badge { background:#e5e7eb; padding:6px 15px; border-radius:20px; margin-right:5px; }

    .tag-green {
        color:#fff; background:#22c55e; padding:5px 12px;
        border-radius:20px; font-size:14px;
    }
    /* New styles for profile layout */
    .profile-row { display:flex; gap:24px; align-items:flex-start; }
    .profile-photo { width:260px; height:260px; border-radius:12px; object-fit:cover; }
    .profile-info { flex:1; }
    .chip { display:inline-block; padding:6px 12px; border-radius:999px; font-weight:600; font-size:13px; }
    .chip-available { background:#fff7e6; color:#b45309; border:1px solid #fde68a; }
    .chip-day { background:#fff7e6; color:#b45309; border:1px solid #fde68a; margin-right:8px; }
    .fee { color:#2563eb; font-weight:700; }

    /* Booking box styles */
    .booking-card { background:#fff; padding:20px; border-radius:12px; margin-top:18px; box-shadow:0 1px 0 rgba(0,0,0,0.04); }
    .booking-grid { display:flex; gap:20px; align-items:center; justify-content:space-between; }
    .booking-left { flex:1; }
    .booking-right { width:220px; text-align:right; }
    .notice { background:#fff7ed; border:1px solid #fde68a; color:#92400e; padding:10px 12px; border-radius:8px; }
    .small-available { display:inline-block; background:#ecfdf5; color:#16a34a; border:1px solid #bbf7d0; padding:6px 10px; border-radius:999px; font-weight:600; }
    .book-btn { display:block; background:#2563eb; color:#fff; padding:14px 20px; border-radius:999px; text-align:center; text-decoration:none; margin-top:18px; font-weight:700; }
</style>
</head>


<body>

<!-- NAVBAR -->
<header style="background:white; padding:20px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center;">
        <img src="{{ asset('assets/logo.png') }}" width="130">

        <nav style="display:flex; gap:20px; align-items:center;">
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Home</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Top-Bookings</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Blogs</a>
            <a href="#" style="color:#000; text-decoration:none; margin:0 12px;">Contact Us</a>

            <a href="#" class="btn" style="padding:10px 16px;">Emergency</a>
        </nav>
    </div>
    
</header>

<div class="container">
    <div class="card" style="text-align:center;">
        <h2 style="font-size:26px; font-weight:bold;">Doctor’s Profile Details</h2>
        <p style="max-width:700px; margin:auto; margin-top:10px; color:#555;">
            Lorem ipsum dolor sit amet consectetur. Sit enim blandit orci tortor amet ut.
            Suscipit sed amet fermentum magna.
        </p>
    </div>
</div>



<!-- DOCTOR PROFILE SECTION -->
    <div class="card p-4 shadow-sm mb-4">
        <div class="row">

            {{-- Doctor Image --}}
            <div class="col-md-4 text-center">
                @php
                    $img = $doctor->image ?? 'doctor1.png';
                    // If image already contains a path or is an absolute URL, use as-is; otherwise prepend 'assets/'
                    if (!preg_match('#^(https?://|/|assets/)#', $img)) {
                        $img = 'assets/' . $img;
                    }
                @endphp
                <img src="{{ asset($img) }}" class="img-fluid rounded" width="260" alt="{{ $doctor->name }}">
            </div>

            {{-- Doctor Details --}}
            <div class="col-md-8">
                <h4 class="fw-bold">{{ $doctor->name }}</h4>
                <p class="text-muted">{{ $doctor->designation }}</p>

                <p class="mt-2">
                    <strong>Working at:</strong><br>
                    {{ $doctor->hospital }}
                </p>

                <p><strong><img src="{{ asset('assets/register.png') }}" width="30">Reg No:</strong> {{ $doctor->reg_no }}</p>

                <p>
                    <strong>Availability:</strong><br>
                    @foreach(explode(',', $doctor->availability ?? '') as $day)
                        @if(trim($day) !== '')
                            <span class="badge bg-warning text-dark me-1">{{ trim($day) }}</span>
                        @endif
                    @endforeach
                </p>

                <p>
                    <strong>Consultation Fee:</strong>  
                    <span class="text-primary"><b>Tk. {{ $doctor->fee }}</b></span>
                    <small>(incl. VAT)</small>
                </p>

            </div>
        </div>
    </div>
<!-- BOOKING SECTION -->
<div class="container">
    <div class="booking-card">
        <h3 style="font-size:18px; font-weight:700; margin:0 0 12px 0; text-align:center;">Book an Appointment</h3>

        <div class="booking-grid">
            <div class="booking-left">
                <div style="font-weight:700; margin-bottom:8px;">Availability</div>
            </div>

            <div class="booking-right">
                <div style="margin-bottom:10px;">
                    <span class="small-available">Doctor Available Today</span>
                </div>
                
            </div>
        

        </div>
        

        <div class="chip chip-day"><img src="{{ asset('assets/notice.png') }}" width="30">Due to high patient volume, we are currently accepting appointments for today only. We appreciate your understanding and cooperation.</div>

        <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id]) }}" class="book-btn">Book Appointment Now</a>
    </div>
</div>

<!-- FOOTER -->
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
