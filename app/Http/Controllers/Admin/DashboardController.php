<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung statistik untuk admin
        $stats = [
            'totalAssignments' => Assignment::count(),
            'assignmentsToday' => Assignment::whereDate('assignment_date', today())->count(),
            'pendingAssignments' => Assignment::whereNotIn('status', ['completed', 'on_air'])->count(),
            'overdueAssignments' => Assignment::where('deadline', '<', now())
                ->whereNotIn('status', ['completed', 'on_air'])
                ->count(),
            'totalUsers' => User::count(),
            'totalDivisions' => Division::where('is_active', true)->count(),
        ];

        // Tugas terbaru
        $recentAssignments = Assignment::with(['division', 'creator'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentAssignments'
        ));
    }
}