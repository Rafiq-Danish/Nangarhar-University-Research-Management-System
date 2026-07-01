<!-- resources/views/research/statistics.blade.php -->

@extends('layout.app')

@section('content')

<div class="container mt-4">
    <div class="row">
        <!-- Total Submissions Card -->
        <div class="col-md-12 mb-4">
            <div class="card text-center p-4">
                <h4>Total Research Papers</h4>
                <h2>{{ $totalResearch }}</h2>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card p-4">
        <h4 class="mb-3">Research Papers by Year</h4>
        <canvas id="researchChart" height="100"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('researchChart').getContext('2d');
    const chartData = @json($chartData);
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Total Papers',
                data: chartData.data,
                backgroundColor: '#007bff',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>

@endsection
