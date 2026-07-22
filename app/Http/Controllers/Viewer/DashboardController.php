<?php

namespace App\Http\Controllers\Viewer;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\User;
use App\Models\Division;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalAssignments' => Assignment::count(),
            'activeAssignments' => Assignment::whereNotIn('status', ['completed', 'on_air'])->count(),
            'completedAssignments' => Assignment::where('status', 'completed')->count(),
            'overdueAssignments' => Assignment::where('deadline', '<', now())
                ->whereNotIn('status', ['completed', 'on_air'])
                ->count(),
            'totalUsers' => User::count(),
            'totalDivisions' => Division::count(),
        ];

        $recentAssignments = Assignment::with(['division', 'creator'])
            ->latest()
            ->take(5)
            ->get();

        return view('viewer.dashboard.index', compact('stats', 'recentAssignments'));
    }
}