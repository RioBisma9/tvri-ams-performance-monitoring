<?php

namespace App\Http\Controllers\KepalaDivisi;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $divisionId = Auth::user()->division_id;

        $totalAssignments = Assignment::where('division_id', $divisionId)->count();

        $activeAssignments = Assignment::where('division_id', $divisionId)
            ->whereNotIn('status', ['completed', 'on_air'])
            ->count();

        $completedAssignments = Assignment::where('division_id', $divisionId)
            ->where('status', 'completed')
            ->count();

        $overdueAssignments = Assignment::where('division_id', $divisionId)
            ->whereDate('deadline', '<', now())
            ->whereNotIn('status', ['completed', 'on_air'])
            ->count();

        $totalStaff = User::where('division_id', $divisionId)
            ->where('role', 'staff')
            ->count();

        $latestAssignments = Assignment::with('creator')
            ->where('division_id', $divisionId)
            ->latest()
            ->take(5)
            ->get();

        $upcomingDeadlines = Assignment::where('division_id', $divisionId)
            ->whereNotIn('status', ['completed', 'on_air'])
            ->whereDate('deadline', '>=', now())
            ->orderBy('deadline')
            ->take(5)
            ->get();

        $statusSummary = [
            'created' => Assignment::where('division_id', $divisionId)->where('status', 'created')->count(),
            'assigned' => Assignment::where('division_id', $divisionId)->where('status', 'assigned')->count(),
            'shooting' => Assignment::where('division_id', $divisionId)->where('status', 'shooting')->count(),
            'editing' => Assignment::where('division_id', $divisionId)->where('status', 'editing')->count(),
            'revision' => Assignment::where('division_id', $divisionId)->where('status', 'revision')->count(),
            'ready_to_air' => Assignment::where('division_id', $divisionId)->where('status', 'ready_to_air')->count(),
            'on_air' => Assignment::where('division_id', $divisionId)->where('status', 'on_air')->count(),
            'completed' => Assignment::where('division_id', $divisionId)->where('status', 'completed')->count(),
        ];

        return view('kepala_divisi.dashboard', compact(
            'totalAssignments',
            'activeAssignments',
            'completedAssignments',
            'overdueAssignments',
            'totalStaff',
            'latestAssignments',
            'statusSummary',
            'upcomingDeadlines'
        ));
    }
}
