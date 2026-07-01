@extends('layout.app')

@section('content')
    <!-- Card Section -->
<div class="container mt-4">

        <div class="row mb-3">
            <div class="col-12">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div >
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>
            <div class="col-12 text-center">
                <a href="/admin/backup" class="btn btn-primary">
                    Take Backup
                </a>
                <!-- Restore Button -->
                <form action="/admin/restore" method="POST" class="d-inline">
                    @csrf

                    <button type="submit"
                            class="btn btn-warning"
                            onclick="return confirm('Are you sure you want to restore backup? Current data will be replaced.')">
                        Restore Backup
                    </button>
                </form>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <div class="card p-3">
                    <a href="{{route('research.index')}}" style="text-decoration: none;">
                        <h5>Total Research</h5>
                        <h3>{{ $totalResearch }}</h3>
                        <p>All uploaded research contributions in system.</p>
                    </a>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card p-3">
                <a href="{{route('international')}}" style="text-decoration: none;">
                        <h5>International Research</h5>
                        <h3>{{ $internationalResearch }}</h3>
                        <p>Research published in international journals.</p>
                    </a>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card p-3">
                    <a href="{{route('domestic')}}" style="text-decoration: none;">
                        <h5>National Research</h5>
                        <h3>{{ $domesticResearch }}</h3>
                        <p>Research published locally within the country.</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Researches Per Month (Latest Year) -->
        <div class="row">
            <div class="col-lg-6">
                <div class="card mt-3">
                    <div class="card-header bg-white">
                        <h4>Researches Per Month (<span id="dynamicYear"></span>)</h4>
                    </div>
                    <div class="card-body">
                        <div style="height: 250px;">
                            <canvas id="researchMonthChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card mt-3">
                    <div class="card-header bg-white">
                        <h4>Researches Per Year</h4>
                    </div>
                    <div class="card-body">
                        <div style="height: 250px;">
                            <canvas id="researchYearChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const researchData = @json($getAllResearch);

            // ========================= GET YEARS =========================
            const years = [];

            researchData.forEach(item => {
                if (item.date) {
                    const parts = item.date.split('-');
                    if (parts.length === 3) {
                        const year = parseInt(parts[0]);
                        if (!isNaN(year)) {
                            years.push(year);
                        }
                    }
                }
            });

            const uniqueYears = [...new Set(years)];
            const latestYear = Math.max(...uniqueYears);

            document.getElementById('dynamicYear').textContent = latestYear || '';

            // ========================= MONTHLY COUNTS =========================
            const monthlyCounts = Array(12).fill(0);

            researchData.forEach(item => {
                if (!item.date) return;

                const parts = item.date.split('-');
                if (parts.length !== 3) return;

                const year = parseInt(parts[0]);
                const month = parseInt(parts[1]);

                if (year === latestYear && !isNaN(month)) {
                    monthlyCounts[month - 1]++;
                }
            });

            const monthCtx = document.getElementById('researchMonthChart').getContext('2d');

            new Chart(monthCtx, {
                type: 'bar',
                data: {
                    labels: [
                        'حمل', 'ثور', 'جوزا', 'سرطان', 'اسد', 'سنبله',
                        'میزان', 'عقرب', 'قوس', 'جدې', 'دلوه', 'حوت'
                    ],
                    datasets: [{
                        label: 'Researches',
                        data: monthlyCounts,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderRadius: 6,
                        barThickness: 18
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });

            // ========================= YEARLY COUNTS (LAST 5 YEARS) =========================

            const yearMap = {};

            researchData.forEach(item => {
                if (!item.date) return;

                const parts = item.date.split('-');
                if (parts.length !== 3) return;

                let year = parseInt(parts[0]);

                // ❗ invalid years skip کړه
                if (isNaN(year) || year < 1000) return;

                yearMap[year] = (yearMap[year] || 0) + 1;
            });

            // ټول کلونه sort کړه
            const sortedYears = Object.keys(yearMap)
                .map(Number)
                .sort((a, b) => a - b);

            // 👉 یوازې وروستي ۵ کلونه واخله
            const lastFiveYears = sortedYears.slice(-5);

            // labels او data
            const yearLabels = lastFiveYears;
            const yearlyCounts = lastFiveYears.map(y => yearMap[y]);

            const yearCtx = document.getElementById('researchYearChart').getContext('2d');

            new Chart(yearCtx, {
                type: 'bar',
                data: {
                    labels: yearLabels,
                    datasets: [{
                        label: 'Researches',
                        data: yearlyCounts,
                        backgroundColor: 'rgba(75, 192, 192, 0.7)',
                        borderRadius: 6,
                        barThickness: 30   // 👈 لږ غټ bars
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            ticks: {
                                autoSkip: false,
                                maxRotation: 0,
                                minRotation: 0
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });

        </script>


            <!-- Latest Research Contributions Table -->
            <div class="card mt-3">
                <div class="card-header bg-white">
                    <h4 class="">Latest Research Contributions</h4>
                </div>
                {{-- For small screen it has problem in responsive --}}
                <table class="table table-striped table-responsive table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Visibility</th>
                                <th>View</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestResearch as $research)
                                <tr>
                                    <td>{{ Str::limit($research->title, 18) }}</td>
                                    <td>{{ $research->type->type }}</td>
                                    <td>{{ $research->created_at->format('d M Y') }}</td>
                                    <td>{{ $research->is_public ? 'Public' : 'Private' }}</td>
                                    <td><a href="{{ route('research.show', $research->id) }}" class="btn mx-1 btn-sm btn-outline-success">show</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                </table>

            </div>

            <!-- Top contribution -->
            <div class="card mt-3">
                <div class="card-header bg-white">
                    <h4>Top Contributors</h4>
                </div>

                    <ul class="list-group">
                        @foreach ($topContributors as $contributor)
                            <li class="list-group-item d-flex justify-content-between pe-5 align-items-center">
                                {{ $contributor->name }} ({{ $contributor->role }}) -
                                {{ $contributor->total_contributions }} Contributions

                                @if ($contributor->role === 'Instructor')
                                    <a href="{{ route('instructors.show', $contributor->id) }}" class="btn btn-outline-success btn-sm">Show</a>
                                @else
                                    <a href="{{ route('students.show', $contributor->id) }}" class="btn btn-outline-success btn-sm">Show</a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
            </div>
            <br>
</div>
        @endsection
