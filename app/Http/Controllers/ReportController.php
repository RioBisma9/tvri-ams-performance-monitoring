<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman pilihan laporan
     */
    public function index()
    {
        $divisions = Division::where('is_active', true)->get();
        return view('reports.index', compact('divisions'));
    }

    /**
     * Laporan 1: Semua Penugasan per Periode
     */
    public function assignmentsByPeriod(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'division_id' => 'nullable|exists:divisions,id',
            'status' => 'nullable|in:created,assigned,shooting,editing,revision,ready_to_air,on_air,completed',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $divisionId = $request->division_id;
        $status = $request->status;

        $query = Assignment::with(['division', 'creator', 'members.user'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($divisionId) {
            $query->where('division_id', $divisionId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $assignments = $query->orderBy('created_at', 'desc')->get();

        // Statistik
        $totalAssignments = $assignments->count();
        $completedCount = $assignments->where('status', 'completed')->count();
        $overdueCount = $assignments->filter(function ($assignment) {
            return $assignment->deadline < now() && !in_array($assignment->status, ['completed', 'on_air']);
        })->count();

        $data = [
            'title' => 'Laporan Penugasan per Periode',
            'period' => $startDate . ' s/d ' . $endDate,
            'division' => $divisionId ? Division::find($divisionId)->name : 'Semua Divisi',
            'status' => $status ? $this->getStatusText($status) : 'Semua Status',
            'assignments' => $assignments,
            'totalAssignments' => $totalAssignments,
            'completedCount' => $completedCount,
            'overdueCount' => $overdueCount,
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        $pdf = PDF::loadView('reports.pdf.assignments_by_period', $data);
        return $pdf->download('laporan-penugasan-' . $startDate . '-sd-' . $endDate . '.pdf');
    }

    /**
     * Laporan 2: Penugasan per Divisi
     */
    public function assignmentsByDivision(Request $request)
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $divisionId = $request->division_id;
        $startDate = $request->start_date ?? now()->subMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');

        $division = Division::with(['assignments' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                  ->with(['creator', 'members.user']);
        }])->find($divisionId);

        // Statistik status
        $statusStats = [];
        $statuses = ['created', 'assigned', 'shooting', 'editing', 'revision', 'ready_to_air', 'on_air', 'completed'];
        
        foreach ($statuses as $status) {
            $statusStats[$status] = $division->assignments->where('status', $status)->count();
        }

        $data = [
            'title' => 'Laporan Penugasan per Divisi',
            'division' => $division,
            'period' => $startDate . ' s/d ' . $endDate,
            'assignments' => $division->assignments,
            'statusStats' => $statusStats,
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        $pdf = PDF::loadView('reports.pdf.assignments_by_division', $data);
        return $pdf->download('laporan-divisi-' . $division->code . '-' . $startDate . '-sd-' . $endDate . '.pdf');
    }

    /**
     * Laporan 3: Kinerja Staff
     */
    public function staffPerformance(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Ambil staff yang memiliki penugasan dalam periode
        $staffs = User::where('role', 'staff')
            ->whereHas('assignmentMembers.assignment', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            })
            ->with(['division', 'assignmentMembers.assignment'])
            ->get()
            ->map(function ($staff) use ($startDate, $endDate) {
                $assignments = $staff->assignmentMembers->filter(function ($member) use ($startDate, $endDate) {
                    return $member->assignment->created_at >= $startDate . ' 00:00:00' 
                        && $member->assignment->created_at <= $endDate . ' 23:59:59';
                });

                $completed = $assignments->where('assignment.status', 'completed')->count();
                $total = $assignments->count();
                $completionRate = $total > 0 ? round(($completed / $total) * 100, 1) : 0;

                $staff->performance_data = [
                    'total_assignments' => $total,
                    'completed_assignments' => $completed,
                    'completion_rate' => $completionRate,
                    'assignments' => $assignments->pluck('assignment')->take(5), // Ambil 5 tugas terbaru
                ];

                return $staff;
            })
            ->sortByDesc(function ($staff) {
                return $staff->performance_data['completion_rate'];
            });

        $data = [
            'title' => 'Laporan Kinerja Staff',
            'period' => $startDate . ' s/d ' . $endDate,
            'staffs' => $staffs,
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        $pdf = PDF::loadView('reports.pdf.staff_performance', $data);
        return $pdf->download('laporan-kinerja-staff-' . $startDate . '-sd-' . $endDate . '.pdf');
    }

    /**
     * Laporan 4: Tugas Terlambat
     */
    public function overdueAssignments(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date ?? now()->subMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');

        $assignments = Assignment::with(['division', 'creator', 'members.user'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('deadline', '<', now())
            ->whereNotIn('status', ['completed', 'on_air'])
            ->orderBy('deadline', 'asc')
            ->get();

        $data = [
            'title' => 'Laporan Tugas Terlambat',
            'period' => $startDate . ' s/d ' . $endDate,
            'assignments' => $assignments,
            'totalOverdue' => $assignments->count(),
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        $pdf = PDF::loadView('reports.pdf.overdue_assignments', $data);
        return $pdf->download('laporan-tugas-terlambat-' . $startDate . '-sd-' . $endDate . '.pdf');
    }

    /**
     * Laporan 5: Tugas Selesai
     */
    public function completedAssignments(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'division_id' => 'nullable|exists:divisions,id',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $divisionId = $request->division_id;

        $query = Assignment::with(['division', 'creator', 'members.user'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'completed');

        if ($divisionId) {
            $query->where('division_id', $divisionId);
        }

        $assignments = $query->orderBy('updated_at', 'desc')->get();

        // Hitung rata-rata waktu penyelesaian
        $totalDays = 0;
        $completedCount = $assignments->count();

        foreach ($assignments as $assignment) {
            $days = $assignment->created_at->diffInDays($assignment->updated_at);
            $totalDays += $days;
        }

        $averageDays = $completedCount > 0 ? round($totalDays / $completedCount, 1) : 0;

        $data = [
            'title' => 'Laporan Tugas Selesai',
            'period' => $startDate . ' s/d ' . $endDate,
            'division' => $divisionId ? Division::find($divisionId)->name : 'Semua Divisi',
            'assignments' => $assignments,
            'totalCompleted' => $completedCount,
            'averageDays' => $averageDays,
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        $pdf = PDF::loadView('reports.pdf.completed_assignments', $data);
        return $pdf->download('laporan-tugas-selesai-' . $startDate . '-sd-' . $endDate . '.pdf');
    }

    /**
     * Helper: Get Status Text
     */
    private function getStatusText($status)
    {
        $statuses = [
            'created' => 'Dibuat',
            'assigned' => 'Ditugaskan',
            'shooting' => 'Proses Liputan/Shooting',
            'editing' => 'Proses Editing',
            'revision' => 'Revisi',
            'ready_to_air' => 'Siap Tayang',
            'on_air' => 'Tayang',
            'completed' => 'Selesai',
        ];

        return $statuses[$status] ?? $status;
    }
}