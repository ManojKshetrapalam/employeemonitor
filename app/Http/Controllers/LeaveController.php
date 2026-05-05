<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveController extends Controller
{
    public function index()
    {
        // Simple leave tracking (can be expanded later)
        $leaves = DB::table('leaves')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $employees = Employee::all()->keyBy('emp_code');
        
        $stats = [
            'pending' => DB::table('leaves')->where('status', 'Pending')->count(),
            'approved' => DB::table('leaves')->where('status', 'Approved')->count(),
            'rejected' => DB::table('leaves')->where('status', 'Rejected')->count(),
        ];

        return view('dashboard.leaves', compact('leaves', 'employees', 'stats'));
    }
}
