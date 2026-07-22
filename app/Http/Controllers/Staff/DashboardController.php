<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil tugas di mana user adalah anggota
        $assignmentIds = AssignmentMember::where('user_id', $user->id)
            ->pluck('assignment_id');

        // Ambil tugas yang dibuat oleh user (jika creator)
        $createdAssignments = Assignment::where('created_by', $user->id)->pluck('id');

        // Gabungkan
        $allAssignmentIds = $assignmentIds->merge($createdAssignments)->unique();

        // Hitung statistik
        $stats = [
            'myAssignments' => Assignment::whereIn('id', $allAssignmentIds)->count(),
            'activeAssignments' => Assignment::whereIn('id', $allAssignmentIds)
                ->whereNotIn('status', ['completed', 'on_air'])
                ->count(),
            'overdueAssignments' => Assignment::whereIn('id', $allAssignmentIds)
                ->where('deadline', '<', now())
                ->whereNotIn('status', ['completed', 'on_air'])
                ->count(),
            'needRevision' => Assignment::whereIn('id', $allAssignmentIds)
                ->where('status', 'revision')
                ->count(),
        ];

        // Tugas terbaru untuk user ini
        $recentAssignments = Assignment::whereIn('id', $allAssignmentIds)
            ->with(['division', 'creator'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('staff.dashboard', compact('stats', 'recentAssignments'));
    }
}