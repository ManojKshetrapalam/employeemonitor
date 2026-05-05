<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variety Vintage — Performance & Appraisal Intelligence</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-bg: #F3F4F6;
            --color-surface: #FFFFFF;
            --color-primary-grad: linear-gradient(135deg, #2563EB 0%, #1E40AF 100%);
            --color-text-primary: #111827;
            --color-text-secondary: #1A202C;
            --color-text-muted: #6B7280;
            --color-border: #E5E7EB;
            
            /* Performance Badges */
            --bg-star: #F0FDF4; --border-star: #BBF7D0; --text-star: #166534;
            --bg-ontrack: #EFF6FF; --border-ontrack: #BFDBFE; --text-ontrack: #1E40AF;
            --bg-improvement: #FEFCE8; --border-improvement: #FEF08A; --text-improvement: #854D0E;
            --bg-atrisk: #FEF2F2; --border-atrisk: #FECACA; --text-atrisk: #991B1B;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: var(--color-bg); color: var(--color-text-primary); font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; }

        .top-nav {
            background: var(--color-surface);
            height: 72px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid var(--color-border);
            padding: 0 40px;
        }

        .nav-container { display: flex; align-items: center; justify-content: space-between; width: 100%; max-width: 1440px; margin: 0 auto; }

        .logo { display: flex; align-items: center; gap: 14px; }
        .logo-icon { 
            width: 44px; height: 44px; 
            background: var(--color-primary-grad); 
            color: white; border-radius: 12px; 
            display: flex; align-items: center; justify-content: center; 
            font-weight: 800; font-size: 20px;
        }
        .logo-text h1 { font-family: 'Playfair Display', serif; font-size: 24px; line-height: 1.1; color: var(--color-text-primary); }
        .logo-text span { font-size: 12px; color: var(--color-text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.02em; }

        .nav-center { display: flex; gap: 32px; }
        .nav-link { 
            text-decoration: none; color: var(--color-text-muted); 
            font-weight: 600; font-size: 15px; transition: all 0.2s; 
            padding: 8px 4px; border-bottom: 2px solid transparent;
        }
        .nav-link:hover, .nav-link.active { color: #2563EB; border-bottom-color: #2563EB; }

        .nav-right { display: flex; align-items: center; gap: 16px; }

        /* Buttons */
        .btn { 
            padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; 
            cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 8px; 
            transition: all 0.2s; text-decoration: none;
        }
        .btn-primary { background: var(--color-primary-grad); color: white; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3); }
        .btn-outline { background: white; border: 1px solid var(--color-border); color: var(--color-text-primary); }
        .btn-outline:hover { background: #F9FAFB; }

        .main-wrapper { padding: 48px 0; }
        .container { max-width: 1440px; margin: 0 auto; padding: 0 40px; }

        /* KPI Cards */
        .kpi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 48px; }
        .kpi-card { 
            background: #F9FAFB; padding: 32px; border-radius: 16px; 
            border: 1px solid var(--color-border); display: flex; align-items: center; gap: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .kpi-icon { 
            width: 64px; height: 64px; border-radius: 16px; 
            background: white; display: flex; align-items: center; justify-content: center; 
            font-size: 28px; border: 1px solid var(--color-border);
        }
        .kpi-info span { font-size: 14px; color: var(--color-text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        .kpi-info h3 { font-size: 32px; font-weight: 800; color: var(--color-text-primary); margin-top: 4px; }

        /* Section Styling */
        .section-header { margin-bottom: 24px; }
        .section-header h2 { font-family: 'Playfair Display', serif; font-size: 28px; color: var(--color-text-primary); }

        .card { background: var(--color-surface); border-radius: 16px; border: 1px solid var(--color-border); overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { 
            background: #F9FAFB; text-align: left; padding: 16px 24px; 
            font-size: 12px; color: var(--color-text-muted); font-weight: 700; 
            text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid var(--color-border);
        }
        .data-table td { padding: 20px 24px; font-size: 15px; color: var(--color-text-primary); border-bottom: 1px solid var(--color-border); vertical-align: middle; }
        .data-table tr:last-child td { border-bottom: none; }

        .emp-profile { display: flex; align-items: center; gap: 14px; }
        .emp-avatar { 
            width: 40px; height: 40px; border-radius: 10px; 
            background: #EFF6FF; color: #2563EB; 
            display: flex; align-items: center; justify-content: center; 
            font-weight: 800; font-size: 15px; border: 1px solid #DBEAFE;
        }

        /* Status Badges - Exact Canva Alignment */
        .status-badge { 
            padding: 6px 14px; border-radius: 9999px; font-size: 12px; font-weight: 700; 
            display: inline-flex; align-items: center; gap: 6px; border: 1px solid transparent;
        }
        .badge-star { background: var(--bg-star); border-color: var(--border-star); color: var(--text-star); }
        .badge-ontrack { background: var(--bg-ontrack); border-color: var(--border-ontrack); color: var(--text-ontrack); }
        .badge-improvement { background: var(--bg-improvement); border-color: var(--border-improvement); color: var(--text-improvement); }
        .badge-atrisk { background: var(--bg-atrisk); border-color: var(--border-atrisk); color: var(--text-atrisk); }

        .status-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

        /* Alerts */
        .alert { padding: 16px 24px; border-radius: 12px; margin-bottom: 32px; font-weight: 600; display: flex; align-items: center; gap: 12px; }
        .alert-success { background: var(--bg-star); border: 1px solid var(--border-star); color: var(--text-star); }
        .alert-error { background: var(--bg-atrisk); border: 1px solid var(--border-atrisk); color: var(--text-atrisk); }

        /* Modal Styles */
        .modal { 
            display: none; position: fixed; z-index: 200; left: 0; top: 0; width: 100%; height: 100%; 
            background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(4px);
        }
        .modal-content { 
            background-color: white; border-radius: 20px; width: 500px; 
            max-width: 90%; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); overflow: hidden;
            animation: modalFade 0.3s ease-out;
        }
        @keyframes modalFade { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        
        .modal-header { padding: 24px 32px; border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center; }
        .modal-header h2 { font-family: 'Playfair Display', serif; font-size: 24px; color: var(--color-text-primary); }
        .close { color: var(--color-text-muted); font-size: 28px; font-weight: bold; cursor: pointer; transition: color 0.2s; }
        .close:hover { color: var(--color-text-primary); }
        
        .modal-body { padding: 32px; }
        .guide-item { display: flex; align-items: flex-start; gap: 20px; padding: 20px; border-radius: 12px; border: 1px solid var(--color-border); margin-bottom: 16px; transition: background 0.2s; }
        .guide-item:hover { background: #F9FAFB; }
        .guide-text strong { display: block; font-size: 14px; color: var(--color-text-primary); margin-bottom: 4px; }
        .guide-text p { font-size: 13px; color: var(--color-text-muted); line-height: 1.5; }

        /* Form Styles */
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 13px; font-weight: 700; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em; }
        .form-group input, .form-group select { 
            padding: 12px 16px; border-radius: 10px; border: 1px solid var(--color-border); 
            font-family: 'Outfit', sans-serif; font-size: 15px; transition: all 0.2s; 
        }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #2563EB; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
    </style>
</head>
<body>

<!-- Top Navigation -->
<header class="top-nav">
    <div class="nav-container">
        <div class="nav-left">
            <div class="logo">
                <span class="logo-icon">VV</span>
                <div class="logo-text">
                    <h1>Variety Vintage</h1>
                    <span>Performance & Appraisal Intelligence</span>
                </div>
            </div>
        </div>

        <nav class="nav-center">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Overview</a>
            <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">Employees</a>
            <a href="{{ route('leaves.index') }}" class="nav-link {{ request()->routeIs('leaves.*') ? 'active' : '' }}">Leaves</a>
            <a href="{{ route('attendance.index') }}" class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">Attendance</a>
            <a href="javascript:void(0)" class="nav-link" id="guideTrigger">Performance Guide</a>
        </nav>

        <div class="nav-right">
            <a href="{{ route('sync.run') }}" class="btn btn-outline">
                🔄 Sync Data
            </a>
            <button class="btn btn-primary" id="addEmpTrigger">
                ➕ Add Employee
            </button>
        </div>
    </div>
</header>

<!-- Performance Guide Modal -->
<div id="guideModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Performance Stages Guide</h2>
            <span class="close" onclick="closeModal('guideModal')">&times;</span>
        </div>
        <div class="modal-body">
            <p style="margin-bottom: 24px; color: var(--color-text-muted);">Understand the 4 key stages of employee performance measurement.</p>
            
            <div class="guide-item">
                <span class="status-badge badge-star"><span class="status-dot"></span> Star</span>
                <div class="guide-text">
                    <strong>85% - 100% Achievement</strong>
                    <p>Exceptional performance exceeding all KPIs and targets. Role model for the team.</p>
                </div>
            </div>

            <div class="guide-item">
                <span class="status-badge badge-ontrack"><span class="status-dot"></span> On Track</span>
                <div class="guide-text">
                    <strong>70% - 84% Achievement</strong>
                    <p>Consistent performance meeting core objectives and expectations.</p>
                </div>
            </div>

            <div class="guide-item">
                <span class="status-badge badge-improvement"><span class="status-dot"></span> Needs Improvement</span>
                <div class="guide-text">
                    <strong>50% - 69% Achievement</strong>
                    <p>Performance is below target in key areas. Requires coaching and focus.</p>
                </div>
            </div>

            <div class="guide-item">
                <span class="status-badge badge-atrisk"><span class="status-dot"></span> At Risk</span>
                <div class="guide-text">
                    <strong>Below 50% Achievement</strong>
                    <p>Critical performance gap. Immediate intervention and PIP required.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Employee Modal -->
<div id="addEmpModal" class="modal">
    <div class="modal-content" style="width: 600px;">
        <div class="modal-header">
            <h2>Add New Employee</h2>
            <span class="close" onclick="closeModal('addEmpModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form action="{{ route('employees.store') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" required placeholder="e.g. John">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" required placeholder="e.g. Doe">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div class="form-group">
                        <label>Employee Code</label>
                        <input type="text" name="emp_code" required placeholder="e.g. 1042">
                    </div>
                    <div class="form-group">
                        <label>Department</label>
                        <input type="text" name="department" placeholder="e.g. Operations">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <div class="form-group">
                        <label>Position</label>
                        <input type="text" name="position" placeholder="e.g. Senior Associate">
                    </div>
                    <div class="form-group">
                        <label>Initial Performance Stage</label>
                        <select name="performance_stage">
                            <option value="Star">Star</option>
                            <option value="On Track" selected>On Track</option>
                            <option value="Needs Improvement">Needs Improvement</option>
                            <option value="At Risk">At Risk</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addEmpModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Employee Modal -->
<div id="editEmpModal" class="modal">
    <div class="modal-content" style="width: 600px;">
        <div class="modal-header">
            <h2>Edit Employee Profile</h2>
            <span class="close" onclick="closeModal('editEmpModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editEmpForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="emp_id" id="edit_emp_id">
                
                <div style="margin-bottom: 24px; display: flex; align-items: center; gap: 16px; background: #F9FAFB; padding: 16px; border-radius: 12px; border: 1px solid var(--color-border);">
                    <div id="edit_avatar" class="emp-avatar" style="width: 56px; height: 56px; font-size: 24px;"></div>
                    <div>
                        <h3 id="edit_name" style="font-family: 'Playfair Display', serif; font-size: 20px;"></h3>
                        <span id="edit_code" style="font-size: 13px; color: var(--color-text-muted); font-weight: 700;"></span>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div class="form-group">
                        <label>Department</label>
                        <input type="text" name="department" id="edit_department" required>
                    </div>
                    <div class="form-group">
                        <label>Performance Stage</label>
                        <select name="performance_stage" id="edit_performance_stage">
                            <option value="Star">Star</option>
                            <option value="On Track">On Track</option>
                            <option value="Needs Improvement">Needs Improvement</option>
                            <option value="At Risk">At Risk</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label>KPI Score (Month: {{ now()->format('F') }})</label>
                    <input type="number" name="kpi_score" id="edit_kpi_score" min="0" max="100" placeholder="0-100">
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label>Performance Notes</label>
                    <textarea name="kpi_notes" id="edit_kpi_notes" style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid var(--color-border); font-family: 'Outfit', sans-serif; font-size: 14px; min-height: 100px; resize: vertical;" placeholder="Add specific feedback or achievement notes..."></textarea>
                </div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editEmpModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Main content -->
<main class="main-wrapper">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">✗ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</main>

<script>
    function openModal(id) { document.getElementById(id).style.display = "flex"; }
    function closeModal(id) { document.getElementById(id).style.display = "none"; }

    document.getElementById("guideTrigger").onclick = () => openModal('guideModal');
    document.getElementById("addEmpTrigger").onclick = () => openModal('addEmpModal');

    window.onclick = function(event) {
        if (event.target.className === 'modal') {
            event.target.style.display = "none";
        }
    }

    function editEmployee(data) {
        const form = document.getElementById('editEmpForm');
        form.action = `/employees/${data.id}`;
        
        document.getElementById('edit_emp_id').value = data.id;
        document.getElementById('edit_name').innerText = data.name;
        document.getElementById('edit_code').innerText = 'Employee ID: ' + data.code;
        document.getElementById('edit_avatar').innerText = data.name.charAt(0).toUpperCase();
        document.getElementById('edit_department').value = data.department || '';
        document.getElementById('edit_performance_stage').value = data.stage || 'On Track';
        document.getElementById('edit_kpi_score').value = data.kpi_score || 0;
        document.getElementById('edit_kpi_notes').value = data.kpi_notes || '';
        
        openModal('editEmpModal');
    }
</script>

@stack('scripts')
<script>
    // Simple auto-dismiss for alerts
    document.querySelectorAll('[data-auto-dismiss]').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });
</script>
</body>
</html>
