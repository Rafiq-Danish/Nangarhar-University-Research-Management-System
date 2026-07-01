@extends('layout.app')

@section('content')

    <div class="row mt-3">
        <h2 style="margin: 0%;">My Researches</h2>

            @foreach($researches as $research)
                <div class="col-md-4 my-3">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body d-flex flex-column">
                            {{-- Title and Date --}}
                            <p class="mb-2">
                                <strong>Title:</strong> {{ $research->title }}<br>
                                
                            </p>
                            {{-- Scope --}}
                            <span class="text-primary">{{ $research->scope->name }}</span>

                            {{-- Research Type --}}
                            <span class="text-muted">{{ $research->type->type }}</span>
                            {{-- Date --}}
                            <small class="text-secondary mb-1">{{ \Carbon\Carbon::parse($research->date)->format('F d, Y') }}</small>
                            {{-- View Button --}}
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <a href="{{ route('research.show', $research->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>

                                {{-- Pending Status Button --}}
                                @if($research->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <hr>
            @foreach($pending_research as $research)
                <div class="col-md-4 my-3">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body d-flex flex-column">
                            {{-- Title and Date --}}
                            <p class="mb-2">
                                <strong>Title:</strong> {{ $research->title }}<br>
                                
                            </p>
                            {{-- Scope --}}
                            <span class="text-primary">{{ $research->scope->name }}</span>

                            {{-- Research Type --}}
                            <span class="text-muted">{{ $research->type->type }}</span>
                            {{-- Date --}}
                            <small class="text-secondary mb-1">{{ \Carbon\Carbon::parse($research->date)->format('F d, Y') }}</small>
                            {{-- View Button --}}
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <a href="{{ route('pending-research.show', $research->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>

                                {{-- Pending Status Button --}}
                                @if(true)
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        <!-- Researches Per Month (Latest Year) -->
        <div class="row">
            <div class="col-md-6">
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

            <!-- Researches Per Year (Last 5 Years) -->
            <div class="col-md-6">
                <div class="card mt-3">
                    <div class="card-header bg-white">
                        <h4>Researches Per Year (Last 5 Years)</h4>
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

            // ========================= Researches Per Month (Latest Year) =========================
            const years = [...new Set(researchData.map(item => new Date(item.created_at).getFullYear()))];
            const latestYear = Math.max(...years);
            document.getElementById('dynamicYear').textContent = latestYear;

            const monthlyCounts = Array(12).fill(0);
            researchData.forEach(item => {
                const date = new Date(item.created_at);
                if (date.getFullYear() === latestYear) {
                    monthlyCounts[date.getMonth()]++;
                }
            });

            const monthCtx = document.getElementById('researchMonthChart').getContext('2d');
            new Chart(monthCtx, {
                type: 'bar',
                data: {
                    labels: [
                        'January', 'February', 'March', 'April', 'May', 'June',
                        'July', 'August', 'September', 'October', 'November', 'December'
                    ],
                    datasets: [{
                        label: 'Researches',
                        data: monthlyCounts,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        borderRadius: 8,
                        hoverBackgroundColor: 'rgba(54, 162, 235, 0.8)',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            enabled: true
                        }
                    }
                }
            });

            // ========================= Researches Per Year (Last 5 Years) =========================
            const currentYear = new Date().getFullYear();
            const lastFiveYears = Array.from({ length: 5 }, (_, i) => currentYear - 4 + i);

            const yearlyCounts = lastFiveYears.map(year => {
                return researchData.filter(item => new Date(item.created_at).getFullYear() === year).length;
            });

            const yearCtx = document.getElementById('researchYearChart').getContext('2d');
            new Chart(yearCtx, {
                type: 'bar',
                data: {
                    labels: lastFiveYears,
                    datasets: [{
                        label: 'Researches',
                        data: yearlyCounts,
                        backgroundColor: 'rgba(75, 192, 192, 0.6)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                        borderRadius: 8,
                        hoverBackgroundColor: 'rgba(75, 192, 192, 0.8)',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            enabled: true
                        }
                    }
                }
            });
        </script>
    </div>
    <br>
@endsection
