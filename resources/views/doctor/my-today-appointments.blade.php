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

    <!-- Live Fees Chart (open modal) -->
    <div class="d-flex justify-content-center mb-4">
        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#feesChartModal">Show All Doctors Fees (Live)</button>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="feesChartModal" tabindex="-1" aria-labelledby="feesChartModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="feesChartModalLabel">All Doctors Fees (Live)</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <canvas id="feesChartCanvas" height="180"></canvas>
            <p class="text-muted small mt-2">The chart fetches latest fees every 3 seconds and animates smoothly.</p>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Utility: fetch fees from the server endpoint
        async function fetchFees(){
            try {
                const res = await fetch('/api/doctors/fees');
                if (!res.ok) throw new Error('Network response was not ok');
                return await res.json();
            } catch (err) {
                console.error('Failed to fetch fees', err);
                return [];
            }
        }

        // Initialize an empty Chart when the modal is shown
        let feesChart = null;

        const modalEl = document.getElementById('feesChartModal');
        modalEl.addEventListener('shown.bs.modal', async function () {
            const ctx = document.getElementById('feesChartCanvas').getContext('2d');

            // If chart already exists, don't recreate; use a filled bar chart (columns)
            if (!feesChart) {
                const data = await fetchFees();
                const names = data.map(d => d.name);
                const values = data.map(d => d.fee);

                // Fixed 12-color palette (RGB) as requested (1..12)
                const fixedColors = [
                    'rgb(54,162,235)',   // 1st = blue
                    'rgb(255,205,86)',   // 2nd = yellow
                    'rgb(173,216,230)',  // 3rd = light blue
                    'rgb(144,238,144)',  // 4th = light-green
                    'rgb(128,128,128)',  // 5th = gray
                    'rgb(255,165,0)',    // 6th = orange
                    'rgb(255,205,86)',   // 7th = yellow
                    'rgb(0,128,0)',      // 8th = green
                    'rgb(54,162,235)',   // 9th = blue
                    'rgb(128,128,128)',  // 10th = gray
                    'rgb(255,165,0)',    // 11th = orange
                    'rgb(0,0,0)'         // 12th = black
                ];

                // Use bar chart: labels = doctor names, data = fees
                const bgColors = values.map((_, idx) => fixedColors[idx % fixedColors.length]);
                const borderColors = bgColors;

                feesChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: names,
                        datasets: [{
                            label: 'Fee (Taka)',
                            data: values,
                            backgroundColor: bgColors,
                            borderColor: borderColors,
                            borderWidth: 1,
                            borderRadius: 12,
                            barThickness: Math.max(24, Math.floor(800 / Math.max(1, names.length)))
                        }]
                    },
                    options: {
                        responsive: true,
                        animation: { duration: 700 },
                        scales: {
                            x: {
                                ticks: { maxRotation: 45, minRotation: 0 },
                                grid: { display: false }
                            },
                            y: { beginAtZero: true }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: ctx => `Fee: ${ctx.raw} Taka` } }
                        }
                    }
                });
            }
        });

        // Polling: update chart every 3 seconds while modal is open
        let pollInterval = null;
        modalEl.addEventListener('shown.bs.modal', function () {
            // start polling
            if (pollInterval) clearInterval(pollInterval);
            pollInterval = setInterval(async () => {
                const data = await fetchFees();
                if (!data || data.length === 0) return;

                const names = data.map(d => d.name);
                const fees = data.map(d => d.fee);

                // Update bar chart labels, values, and colors
                feesChart.data.labels = names;
                feesChart.data.datasets[0].data = fees;
                feesChart.data.datasets[0].backgroundColor = fees.map((_, idx) => {
                    const fixedColors = [
                        'rgb(54,162,235)', 'rgb(255,205,86)', 'rgb(173,216,230)', 'rgb(144,238,144)',
                        'rgb(128,128,128)', 'rgb(255,165,0)', 'rgb(255,205,86)', 'rgb(0,128,0)',
                        'rgb(54,162,235)', 'rgb(128,128,128)', 'rgb(255,165,0)', 'rgb(0,0,0)'
                    ];
                    return fixedColors[idx % fixedColors.length];
                });
                feesChart.data.datasets[0].borderColor = feesChart.data.datasets[0].backgroundColor;
                // adjust bar thickness when number of doctors changes
                feesChart.data.datasets[0].barThickness = Math.max(20, Math.floor(800 / Math.max(1, names.length)));
                feesChart.update();
            }, 3000);
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            if (pollInterval) { clearInterval(pollInterval); pollInterval = null; }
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



