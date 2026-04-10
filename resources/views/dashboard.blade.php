@extends('layouts.app')

@section('content')

<div class="grid grid-cols-3 gap-4 mb-6">

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-gray-500">Total User</h2>
        <p class="text-2xl font-bold">{{ $totalUser }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-gray-500">Hadir Hari Ini</h2>
        <p class="text-2xl font-bold">{{ $todayAttendance }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-gray-500">Presentase Kehadiran</h2>
        <p class="text-2xl font-bold">
            {{ $totalUser > 0 ? round(($todayAttendance / $totalUser) * 100) : 0 }}%
        </p>
    </div>

</div>

<div class="bg-white p-6 rounded shadow">
    <h2 class="mb-4 font-bold">Statistik Kehadiran</h2>
    <canvas id="attendanceChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chartData = @json([
        $todayAttendance,
        $totalUser - $todayAttendance
    ]);

    const ctx = document.getElementById('attendanceChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Hadir', 'Tidak Hadir'],
            datasets: [{
                label: 'Statistik',
                data: chartData
            }]
        }
    });
</script>

@endsection