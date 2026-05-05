@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="section-header">
    <h2>Team Overview</h2>
    <p style="color: var(--color-text-muted); font-weight: 600; font-size: 14px;">{{ now()->format('l, d F Y') }}</p>
</div>

{{-- KPI Grid --}}
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon">👥</div>
        <div class="kpi-info">
            <span>Total Team</span>
            <h3>{{ $totalEmployees }}</h3>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon">📄</div>
        <div class="kpi-info">
            <span>Pending Leaves</span>
            <h3>0</h3>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon">⏰</div>
        <div class="kpi-info">
            <span>Total Late Arrivals</span>
            <h3>{{ $todayLate }}</h3>
        </div>
    </div>
</div>

<div class="section-header">
    <h2>🏆 Performance Leaderboard</h2>
</div>

<div class="card" style="margin-bottom: 48px;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Employee Code</th>
                <th>Gender</th>
                <th>Department</th>
                <th>Performance Stage</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaderboard as $emp)
            <tr>
                <td>
                    <div class="emp-profile">
                        <div class="emp-avatar">{{ strtoupper(substr($emp->first_name ?? $emp->emp_code, 0, 1)) }}</div>
                        <span style="font-weight: 700;">{{ $emp->first_name }} {{ $emp->last_name }}</span>
                    </div>
                </td>
                <td>{{ $emp->emp_code }}</td>
                <td>Male</td>
                <td>{{ $emp->department ?? 'Operations' }}</td>
                <td>
                    <span class="status-badge badge-star">
                        <span class="status-dot"></span> Star
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 60px; color: var(--color-text-muted); font-weight: 600;">No stars identified for this period.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="section-header">
    <h2>📊 Team Performance Overview</h2>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Employee Code</th>
                <th>Gender</th>
                <th>Department</th>
                <th>Performance Stage</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees->take(15) as $emp)
            <tr>
                <td>
                    <div class="emp-profile">
                        <div class="emp-avatar">{{ strtoupper(substr($emp->first_name ?? $emp->emp_code, 0, 1)) }}</div>
                        <span style="font-weight: 700;">{{ $emp->first_name }} {{ $emp->last_name }}</span>
                    </div>
                </td>
                <td>{{ $emp->emp_code }}</td>
                <td>Male</td>
                <td>{{ $emp->department ?? 'Operations' }}</td>
                <td>
                    @php
                        $badgeClass = match($emp->performance_stage) {
                            'Star' => 'badge-star',
                            'On Track' => 'badge-ontrack',
                            'Needs Improvement' => 'badge-improvement',
                            'At Risk' => 'badge-atrisk',
                            default => 'badge-ontrack'
                        };
                    @endphp
                    <span class="status-badge {{ $badgeClass }}">
                        <span class="status-dot"></span> {{ $emp->performance_stage }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
