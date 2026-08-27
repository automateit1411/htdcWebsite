@extends('layouts.app')

@section('title', 'Student Details - Hazera-Taju Degree College')

@section('meta')
<meta name="description" content="Student Statistics and Details - Hazera-Taju Degree College, Chandgaon, Chattogram">
@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    .chart-container { position: relative; width: 100%; max-height: 320px; }
    .stat-card { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }
    .chart-card { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endpush

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
        <!-- Header -->
        <div class="bg-[#0d3a37] p-6 text-center">
            <h1 class="text-2xl md:text-3xl font-bold text-white uppercase tracking-wider">{{ __('website.student_statistics') }}</h1>
            <p class="text-green-200 mt-2">{{ __('website.student_statistics_desc') }}</p>
        </div>

        @if($hasError)
            <div class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('website.api_error') }}</h3>
                <p class="mt-1 text-sm text-gray-500">{{ __('website.api_error_desc') }}</p>
            </div>
        @elseif(count($studentStats) > 0)
            @php
                $grandTotal = 0;
                $grandActive = 0;
                $grandTc = 0;
                $grandPassed = 0;
                $grandSuspended = 0;
                $grandCancelled = 0;
                $grandDropped = 0;

                $chartSessions = [];
                $sessionActive = [];
                $sessionTc = [];
                $sessionPassed = [];
                $sessionSuspended = [];
                $sessionCancelled = [];
                $sessionDropped = [];
                $chartPrograms = [];
                $programActive = [];
                $programTc = [];
                $programPassed = [];
                $programSuspended = [];
                $programCancelled = [];
                $programDropped = [];
                $chartStatusTotals = ['active' => 0, 'tc' => 0, 'passed_out' => 0, 'suspended' => 0, 'admission_cancelled' => 0, 'dropped' => 0];
            @endphp
            @foreach($studentStats as $stat)
                @php
                    $sessionName = $stat['session_name'] ?? 'Unknown';
                    $sTotal = 0; $sActive = 0; $sTc = 0; $sPassed = 0; $sSuspended = 0; $sCancelled = 0; $sDropped = 0;
                @endphp
                @foreach($stat['programs'] ?? [] as $program)
                    @php
                        $grandTotal += $program['total_students'] ?? 0;
                        $grandActive += $program['active'] ?? 0;
                        $grandTc += $program['tc'] ?? 0;
                        $grandPassed += $program['passed_out'] ?? 0;
                        $grandSuspended += $program['suspended'] ?? 0;
                        $grandCancelled += $program['admission_cancelled'] ?? 0;
                        $grandDropped += $program['dropped'] ?? 0;

                        $sTotal += $program['total_students'] ?? 0;
                        $sActive += $program['active'] ?? 0;
                        $sTc += $program['tc'] ?? 0;
                        $sPassed += $program['passed_out'] ?? 0;
                        $sSuspended += $program['suspended'] ?? 0;
                        $sCancelled += $program['admission_cancelled'] ?? 0;
                        $sDropped += $program['dropped'] ?? 0;

                        $progName = $program['program_name'] ?? 'Unknown';
                        if (!isset($chartPrograms[$progName])) { $chartPrograms[$progName] = 0; $programActive[$progName] = 0; $programTc[$progName] = 0; $programPassed[$progName] = 0; $programSuspended[$progName] = 0; $programCancelled[$progName] = 0; $programDropped[$progName] = 0; }
                        $chartPrograms[$progName] += $program['total_students'] ?? 0;
                        $programActive[$progName] += $program['active'] ?? 0;
                        $programTc[$progName] += $program['tc'] ?? 0;
                        $programPassed[$progName] += $program['passed_out'] ?? 0;
                        $programSuspended[$progName] += $program['suspended'] ?? 0;
                        $programCancelled[$progName] += $program['admission_cancelled'] ?? 0;
                        $programDropped[$progName] += $program['dropped'] ?? 0;

                        $chartStatusTotals['active'] += $program['active'] ?? 0;
                        $chartStatusTotals['tc'] += $program['tc'] ?? 0;
                        $chartStatusTotals['passed_out'] += $program['passed_out'] ?? 0;
                        $chartStatusTotals['suspended'] += $program['suspended'] ?? 0;
                        $chartStatusTotals['admission_cancelled'] += $program['admission_cancelled'] ?? 0;
                        $chartStatusTotals['dropped'] += $program['dropped'] ?? 0;
                    @endphp
                @endforeach
                @php
                    $chartSessions[$sessionName] = $sTotal;
                    $sessionActive[$sessionName] = $sActive;
                    $sessionTc[$sessionName] = $sTc;
                    $sessionPassed[$sessionName] = $sPassed;
                    $sessionSuspended[$sessionName] = $sSuspended;
                    $sessionCancelled[$sessionName] = $sCancelled;
                    $sessionDropped[$sessionName] = $sDropped;
                @endphp
            @endforeach

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-6 bg-gray-50 border-b">
                <div class="stat-card bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                    <p class="text-xs font-semibold text-gray-500 uppercase">{{ __('website.total_students') }}</p>
                    <p class="text-2xl font-bold text-[#0d3a37] mt-1 counter" data-target="{{ $grandTotal }}">0</p>
                </div>
                <div class="stat-card bg-white rounded-lg p-4 shadow-sm border border-green-200">
                    <p class="text-xs font-semibold text-green-600 uppercase">{{ __('website.active_students') }}</p>
                    <p class="text-2xl font-bold text-green-600 mt-1 counter" data-target="{{ $grandActive }}">0</p>
                </div>
                <div class="stat-card bg-white rounded-lg p-4 shadow-sm border border-blue-200">
                    <p class="text-xs font-semibold text-blue-600 uppercase">{{ __('website.tc_students') }}</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1 counter" data-target="{{ $grandTc }}">0</p>
                </div>
                <div class="stat-card bg-white rounded-lg p-4 shadow-sm border border-amber-200">
                    <p class="text-xs font-semibold text-amber-600 uppercase">{{ __('website.passed_out_students') }}</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1 counter" data-target="{{ $grandPassed }}">0</p>
                </div>
            </div>

            <!-- Session-wise Charts -->
            @foreach($studentStats as $stat)
            @php $sname = $stat['session_name'] ?? ''; @endphp
            <div class="p-6 border-b last:border-b-0">
                <h2 class="text-lg font-bold text-[#0d3a37] mb-4">{{ __('website.session') }}: {{ $sname }}</h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Group-wise Horizontal Bar Chart -->
                    <div class="chart-card bg-gray-50 rounded-lg p-5 border border-gray-200" style="animation-delay: {{ $loop->index * 0.2 + 0.3 }}s;">
                        <h3 class="text-xs font-bold text-gray-600 uppercase mb-3">{{ __('website.group') }} - {{ __('website.total_students') }}</h3>
                        <div class="chart-container" style="max-height: {{ count($stat['programs'] ?? []) * 90 + 60 }}px;">
                            <canvas id="groupBarChart_{{ $loop->index }}"></canvas>
                        </div>
                    </div>

                    <!-- Program Status Stacked Bar -->
                    <div class="chart-card bg-gray-50 rounded-lg p-5 border border-gray-200" style="animation-delay: {{ $loop->index * 0.2 + 0.4 }}s;">
                        <h3 class="text-xs font-bold text-gray-600 uppercase mb-3">{{ __('website.program') }} - {{ __('website.active') }} / {{ __('website.tc') }} / {{ __('website.passed_out') }} / {{ __('website.suspended') }}</h3>
                        <div class="chart-container">
                            <canvas id="programStackedChart_{{ $loop->index }}"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Overall Charts -->
            <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Overall Session Comparison -->
                <div class="chart-card bg-gray-50 rounded-lg p-5 border border-gray-200" style="animation-delay: 0.8s;">
                    <h3 class="text-xs font-bold text-gray-600 uppercase mb-3">{{ __('website.session') }} - {{ __('website.total_students') }}</h3>
                    <div class="chart-container">
                        <canvas id="overallSessionChart"></canvas>
                    </div>
                </div>

                <!-- Overall Program Distribution -->
                <div class="chart-card bg-gray-50 rounded-lg p-5 border border-gray-200" style="animation-delay: 0.9s;">
                    <h3 class="text-xs font-bold text-gray-600 uppercase mb-3">{{ __('website.program') }} - {{ __('website.total_students') }}</h3>
                    <div class="chart-container">
                        <canvas id="overallProgramChart"></canvas>
                    </div>
                </div>

                <!-- Overall Status Breakdown -->
                <div class="chart-card bg-gray-50 rounded-lg p-5 border border-gray-200" style="animation-delay: 1.0s;">
                    <h3 class="text-xs font-bold text-gray-600 uppercase mb-3">{{ __('website.active') }} / {{ __('website.tc') }} / {{ __('website.passed_out') }}</h3>
                    <div class="chart-container">
                        <canvas id="overallStatusChart"></canvas>
                    </div>
                </div>
            </div>
        @else
            <div class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('website.no_student_data') }}</h3>
                <p class="mt-1 text-sm text-gray-500">{{ __('website.no_student_data_desc') }}</p>
            </div>
        @endif

        <!-- Footer Legend -->
        <div class="p-6 bg-gray-50 border-t border-gray-200">
            <div class="flex flex-wrap gap-4 text-xs font-semibold uppercase tracking-wider">
                <div class="flex items-center"><span class="w-3 h-3 bg-green-600 rounded-full mr-2"></span>{{ __('website.active') }}</div>
                <div class="flex items-center"><span class="w-3 h-3 bg-blue-600 rounded-full mr-2"></span>{{ __('website.tc') }}</div>
                <div class="flex items-center"><span class="w-3 h-3 bg-amber-600 rounded-full mr-2"></span>{{ __('website.passed_out') }}</div>
                <div class="flex items-center"><span class="w-3 h-3 bg-red-600 rounded-full mr-2"></span>{{ __('website.suspended') }}</div>
                <div class="flex items-center"><span class="w-3 h-3 bg-rose-600 rounded-full mr-2"></span>{{ __('website.admission_cancelled') }}</div>
                <div class="flex items-center"><span class="w-3 h-3 bg-gray-500 rounded-full mr-2"></span>{{ __('website.dropped') }}</div>
            </div>
        </div>
    </div>
</div>

@if(count($studentStats) > 0)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Counter animation
    document.querySelectorAll('.counter').forEach(function(el) {
        const target = parseInt(el.getAttribute('data-target'));
        const duration = 1500;
        const start = performance.now();
        function update(now) {
            const elapsed = now - start;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString();
            if (progress < 1) requestAnimationFrame(update);
            else el.textContent = target.toLocaleString();
        }
        requestAnimationFrame(update);
    });

    const palette = ['#0d3a37', '#3dab8c', '#2d8a71', '#1a6b5a', '#4fc9a5', '#8fdcc4', '#b8e8da', '#155e63', '#0f766e'];
    const chartDefaults = { responsive: true, maintainAspectRatio: false, animation: { duration: 1500, easing: 'easeOutQuart' } };

    // Session-wise data from PHP
    const sessionNames = {!! json_encode(array_keys($chartSessions), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const sessionTotals = {!! json_encode(array_values($chartSessions), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const sessionActives = {!! json_encode(array_values($sessionActive), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const sessionTcs = {!! json_encode(array_values($sessionTc), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const sessionPasseds = {!! json_encode(array_values($sessionPassed), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const sessionSuspendeds = {!! json_encode(array_values($sessionSuspended), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const sessionCancelleds = {!! json_encode(array_values($sessionCancelled), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const sessionDroppeds = {!! json_encode(array_values($sessionDropped), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};

    const programNames = {!! json_encode(array_keys($chartPrograms), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const programTotals = {!! json_encode(array_values($chartPrograms), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const programActives = {!! json_encode(array_values($programActive), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const programTcs = {!! json_encode(array_values($programTc), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const programPasseds = {!! json_encode(array_values($programPassed), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const programSuspendeds = {!! json_encode(array_values($programSuspended), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const programCancelleds = {!! json_encode(array_values($programCancelled), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const programDroppeds = {!! json_encode(array_values($programDropped), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};

    // Per-session group bar charts
    @foreach($studentStats as $stat)
    (function() {
        var idx = {{ $loop->index }};
        var groups = [];
        var groupTotals = [];
        @foreach($stat['programs'] ?? [] as $program)
            @foreach($program['groups'] ?? [] as $group)
                groups.push('{{ $program["program_name"] ?? "" }} - {{ $group["group_name"] ?? "" }}');
                groupTotals.push({{ $group["total"] ?? 0 }});
            @endforeach
        @endforeach

        new Chart(document.getElementById('groupBarChart_' + idx), {
            type: 'bar',
            data: {
                labels: groups,
                datasets: [{
                    label: '{{ __("website.total_students") }}',
                    data: groupTotals,
                    backgroundColor: palette.slice(0, groups.length),
                    borderRadius: 4,
                    borderSkipped: false
                }]
            },
            options: {
                ...chartDefaults,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, grid: { color: '#e5e7eb' } }, y: { grid: { display: false }, ticks: { font: { size: 11 } } } }
            }
        });
    })();
    @endforeach

    // Per-session program stacked bar
    @foreach($studentStats as $stat)
    (function() {
        var idx = {{ $loop->index }};
        var progs = [];
        var actives = [];
        var tcs = [];
        var passedOuts = [];
        var suspendeds = [];
        var cancelleds = [];
        var droppeds = [];
        @foreach($stat['programs'] ?? [] as $program)
            progs.push('{{ $program["program_name"] ?? "" }}');
            actives.push({{ $program["active"] ?? 0 }});
            tcs.push({{ $program["tc"] ?? 0 }});
            passedOuts.push({{ $program["passed_out"] ?? 0 }});
            suspendeds.push({{ $program["suspended"] ?? 0 }});
            cancelleds.push({{ $program["admission_cancelled"] ?? 0 }});
            droppeds.push({{ $program["dropped"] ?? 0 }});
        @endforeach

        new Chart(document.getElementById('programStackedChart_' + idx), {
            type: 'bar',
            data: {
                labels: progs,
                datasets: [
                    { label: '{{ __("website.active") }}', data: actives, backgroundColor: '#16a34a', borderRadius: 4, borderSkipped: false },
                    { label: '{{ __("website.tc") }}', data: tcs, backgroundColor: '#2563eb', borderRadius: 4, borderSkipped: false },
                    { label: '{{ __("website.passed_out") }}', data: passedOuts, backgroundColor: '#d97706', borderRadius: 4, borderSkipped: false },
                    { label: '{{ __("website.suspended") }}', data: suspendeds, backgroundColor: '#dc2626', borderRadius: 4, borderSkipped: false },
                    { label: '{{ __("website.admission_cancelled") }}', data: cancelleds, backgroundColor: '#e11d48', borderRadius: 4, borderSkipped: false },
                    { label: '{{ __("website.dropped") }}', data: droppeds, backgroundColor: '#6b7280', borderRadius: 4, borderSkipped: false }
                ]
            },
            options: {
                ...chartDefaults,
                plugins: { legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true } } },
                scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, grid: { color: '#e5e7eb' } } }
            }
        });
    })();
    @endforeach

    // Overall Session Bar
    new Chart(document.getElementById('overallSessionChart'), {
        type: 'bar',
        data: {
            labels: sessionNames,
            datasets: [
                { label: '{{ __("website.active") }}', data: sessionActives, backgroundColor: '#16a34a', borderRadius: 4, borderSkipped: false },
                { label: '{{ __("website.tc") }}', data: sessionTcs, backgroundColor: '#2563eb', borderRadius: 4, borderSkipped: false },
                { label: '{{ __("website.passed_out") }}', data: sessionPasseds, backgroundColor: '#d97706', borderRadius: 4, borderSkipped: false },
                { label: '{{ __("website.suspended") }}', data: sessionSuspendeds, backgroundColor: '#dc2626', borderRadius: 4, borderSkipped: false },
                { label: '{{ __("website.admission_cancelled") }}', data: sessionCancelleds, backgroundColor: '#e11d48', borderRadius: 4, borderSkipped: false },
                { label: '{{ __("website.dropped") }}', data: sessionDroppeds, backgroundColor: '#6b7280', borderRadius: 4, borderSkipped: false }
            ]
        },
        options: {
            ...chartDefaults,
            plugins: { legend: { position: 'bottom', labels: { padding: 10, usePointStyle: true, font: { size: 10 } } } },
            scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, grid: { color: '#e5e7eb' } } }
        }
    });

    // Overall Program Doughnut
    new Chart(document.getElementById('overallProgramChart'), {
        type: 'doughnut',
        data: {
            labels: programNames,
            datasets: [{
                data: programTotals,
                backgroundColor: palette.slice(0, programNames.length),
                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 6
            }]
        },
        options: {
            ...chartDefaults,
            plugins: { legend: { position: 'bottom', labels: { padding: 10, usePointStyle: true, font: { size: 10 } } } },
            cutout: '55%'
        }
    });

    // Overall Status Doughnut
    new Chart(document.getElementById('overallStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['{{ __("website.active") }}', '{{ __("website.tc") }}', '{{ __("website.passed_out") }}', '{{ __("website.suspended") }}', '{{ __("website.admission_cancelled") }}', '{{ __("website.dropped") }}'],
            datasets: [{
                data: [{{ $chartStatusTotals['active'] }}, {{ $chartStatusTotals['tc'] }}, {{ $chartStatusTotals['passed_out'] }}, {{ $chartStatusTotals['suspended'] }}, {{ $chartStatusTotals['admission_cancelled'] }}, {{ $chartStatusTotals['dropped'] }}],
                backgroundColor: ['#16a34a', '#2563eb', '#d97706', '#dc2626', '#e11d48', '#6b7280'],
                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 6
            }]
        },
        options: {
            ...chartDefaults,
            plugins: { legend: { position: 'bottom', labels: { padding: 10, usePointStyle: true, font: { size: 10 } } } },
            cutout: '50%'
        }
    });
});
</script>
@endpush
@endif
@endsection
