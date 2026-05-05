@extends('layouts.app')

@section('title', 'Employees')

@section('content')

<div class="section-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Employees Directory</h2>
        <p style="color: var(--color-text-muted); font-weight: 600; font-size: 14px;">Total: {{ $employees->count() }} active team members</p>
    </div>
    <div class="nav-right">
        <a href="{{ route('sync.run') }}" class="btn btn-outline">
            🔄 Sync Directory
        </a>
    </div>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Employee Code</th>
                <th>Department</th>
                <th>Performance Stage</th>
                <th>Today's Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $emp)
            @php
                $todayLog = $todayLogs->firstWhere('emp_code', $emp->emp_code);
                $badgeClass = match($emp->performance_stage) {
                    'Star' => 'badge-star',
                    'On Track' => 'badge-ontrack',
                    'Needs Improvement' => 'badge-improvement',
                    'At Risk' => 'badge-atrisk',
                    default => 'badge-ontrack'
                };
            @endphp
            <tr>
                <td>
                    <div class="emp-profile">
                        <div class="emp-avatar">{{ strtoupper(substr($emp->first_name ?? $emp->emp_code, 0, 1)) }}</div>
                        <span style="font-weight: 700;">{{ $emp->first_name }} {{ $emp->last_name }}</span>
                    </div>
                </td>
                <td>{{ $emp->emp_code }}</td>
                <td>{{ $emp->department ?? 'Operations' }}</td>
                <td>
                    <span class="status-badge {{ $badgeClass }}">
                        <span class="status-dot"></span> {{ $emp->performance_stage ?? 'On Track' }}
                    </span>
                </td>
                <td>
                    @if($todayLog)
                        <span class="status-badge badge-ontrack">
                            <span class="status-dot"></span> Present
                        </span>
                    @else
                        <span class="status-badge badge-atrisk">
                            <span class="status-dot"></span> Absent
                        </span>
                    @endif
                </td>
                <td>
                    <button class="btn btn-outline" 
                            style="padding: 6px 12px; font-size: 12px;"
                            onclick="editEmployee({
                                id: '{{ $emp->id }}',
                                name: '{{ $emp->first_name }} {{ $emp->last_name }}',
                                code: '{{ $emp->emp_code }}',
                                department: '{{ $emp->department }}',
                                stage: '{{ $emp->performance_stage }}',
                                kpi_score: '{{ $emp->kpi_score }}',
                                kpi_notes: '{{ addslashes($emp->kpi_notes) }}'
                            })">
                        View Profile
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
