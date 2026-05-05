@extends('layouts.app')

@section('title', 'Leave Management')

@section('content')

<div class="section-header">
    <h2>Leave Management</h2>
    <p style="color: var(--color-text-muted); font-weight: 600; font-size: 14px;">Review and manage employee leave requests</p>
</div>

<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon" style="color: #FFB547;">⏳</div>
        <div class="kpi-info">
            <span>Pending</span>
            <h3>{{ $stats['pending'] }}</h3>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon" style="color: #05CD99;">✅</div>
        <div class="kpi-info">
            <span>Approved</span>
            <h3>{{ $stats['approved'] }}</h3>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon" style="color: #EE5D50;">❌</div>
        <div class="kpi-info">
            <span>Rejected</span>
            <h3>{{ $stats['rejected'] }}</h3>
        </div>
    </div>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Employee Code</th>
                <th>Duration</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaves as $leave)
            @php $emp = $employees->get($leave->emp_code); @endphp
            <tr>
                <td>
                    <div class="emp-profile">
                        <div class="emp-avatar">{{ strtoupper(substr($emp->first_name ?? $leave->emp_code, 0, 1)) }}</div>
                        <span style="font-weight: 700;">{{ $emp->first_name ?? 'Unknown' }} {{ $emp->last_name ?? '' }}</span>
                    </div>
                </td>
                <td>{{ $leave->emp_code }}</td>
                <td>
                    <div style="font-weight: 700;">{{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('d M') }}</div>
                    <div style="font-size: 11px; color: var(--color-text-muted);">{{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }} Days</div>
                </td>
                <td>{{ $leave->reason ?? 'Vacation' }}</td>
                <td>
                    @php
                        $badgeClass = match($leave->status) {
                            'Approved' => 'badge-star',
                            'Rejected' => 'badge-atrisk',
                            default => 'badge-improvement'
                        };
                    @endphp
                    <span class="status-badge {{ $badgeClass }}">
                        <span class="status-dot"></span> {{ $leave->status }}
                    </span>
                </td>
                <td>
                    <button class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">Review</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 60px; color: var(--color-text-muted); font-weight: 600;">No leave requests found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
