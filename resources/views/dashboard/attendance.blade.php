@extends('layouts.app')

@section('title', 'Attendance Logs')

@section('content')

<div class="dashboard-header">
    <div>
        <h2>Attendance Intelligence</h2>
        <p style="color: var(--color-text-muted); font-weight: 600;">Real-time punch records from biometric system</p>
    </div>
    <div class="nav-right">
        <a href="{{ route('attendance.export', ['filename' => 'attendance_' . (request('date') ?: today()->format('Y-m-d'))] + request()->all()) }}" class="btn btn-outline btn-sm">
            <span class="icon">⬇</span> Export Data
        </a>
    </div>
</div>

<div class="card" style="margin-bottom: 32px; padding: 24px;">
    <form method="GET" action="{{ route('attendance.index') }}" style="display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end;">
        <div style="display:flex; flex-direction:column; gap:8px;">
            <label style="font-size:12px; font-weight:700; color:var(--color-text-muted);">DATE</label>
            <input type="date" name="date" value="{{ request('date', today()->format('Y-m-d')) }}" style="padding:10px; border-radius:10px; border:1px solid var(--color-border); font-weight:600;">
        </div>
        <div style="display:flex; flex-direction:column; gap:8px;">
            <label style="font-size:12px; font-weight:700; color:var(--color-text-muted);">EMPLOYEE CODE</label>
            <input type="text" name="emp_code" value="{{ request('emp_code') }}" placeholder="Search ID..." style="padding:10px; border-radius:10px; border:1px solid var(--color-border); font-weight:600;">
        </div>
        <div style="display:flex; flex-direction:column; gap:8px;">
            <label style="font-size:12px; font-weight:700; color:var(--color-text-muted);">PUNCH TYPE</label>
            <select name="punch_state" style="padding:10px; border-radius:10px; border:1px solid var(--color-border); font-weight:600; min-width:140px;">
                <option value="">All Types</option>
                <option value="0" {{ request('punch_state') == '0' ? 'selected' : '' }}>Check In</option>
                <option value="1" {{ request('punch_state') == '1' ? 'selected' : '' }}>Check Out</option>
            </select>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Filter Results</button>
            <a href="{{ route('attendance.index') }}" class="btn btn-outline">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Punch Time</th>
                <th>Department</th>
                <th>Status</th>
                <th>Terminal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                @php $emp = $employees->get($log->emp_code); @endphp
                <tr>
                    <td>
                        <div class="emp-profile">
                            <div class="emp-avatar">{{ strtoupper(substr($emp->first_name ?? $log->emp_code, 0, 1)) }}</div>
                            <div>
                                <span>{{ $emp->first_name ?? 'Unknown' }} {{ $emp->last_name ?? '' }}</span>
                                <div style="font-size:11px; color:var(--color-text-muted);">ID: {{ $log->emp_code }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:700;">{{ \Carbon\Carbon::parse($log->punch_time)->format('h:i A') }}</div>
                        <div style="font-size:12px; color:var(--color-text-muted);">{{ \Carbon\Carbon::parse($log->punch_time)->format('d M Y') }}</div>
                    </td>
                    <td>{{ $emp->department ?? 'General' }}</td>
                    <td>
                        @if($log->punch_state == '0')
                            <span class="status-badge badge-star" style="background: #E6FFF5; color: #05CD99;">
                                <span>▶</span> Check In
                            </span>
                        @elseif($log->punch_state == '1')
                            <span class="status-badge badge-atrisk" style="background: #FFF5F5; color: #EE5D50;">
                                <span>◀</span> Check Out
                            </span>
                        @else
                            <span class="status-badge badge-ontrack" style="background: #F4F7FE; color: #4318FF;">
                                <span>—</span> Break
                            </span>
                        @endif
                    </td>
                    <td style="color:var(--color-text-muted); font-size:13px;">{{ $log->terminal_alias ?? 'Terminal 1' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; padding:60px; color:var(--color-text-muted); font-weight:600;">No attendance records found.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($logs->hasPages())
    <div style="padding:24px; border-top:1px solid var(--color-border); display:flex; justify-content:center; gap:8px;">
        {{ $logs->appends(request()->all())->links() }}
    </div>
    @endif
</div>

@endsection
