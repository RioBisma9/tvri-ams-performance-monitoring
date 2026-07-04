<?php

namespace App\Http\Controllers\KepalaDivisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assignment;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assignments = Assignment::with('members.user')
            ->where('division_id', auth()->user()->division_id)
            ->get();

        return view('kepala_divisi.assignments.index', compact('assignments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $staffs = \App\Models\User::where('role', 'staff')
            ->where('division_id', auth()->user()->division_id)
            ->orderBy('name')
            ->get();

        return view('kepala_divisi.assignments.create', compact('staffs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'priority' => 'required',
            'deadline' => 'required|date',
        ]);

        $assignment = Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'division_id' => auth()->user()->division_id,
            'priority' => $request->priority,
            'assignment_date' => now(),
            'deadline' => $request->deadline,
            'status' => 'created',
            'created_by' => auth()->id(),
        ]);

        $assignment->histories()->create([
            'user_id' => auth()->id(),
            'status' => 'created',
        ]);

        if ($request->filled('members')) {

            foreach ($request->members as $memberId) {

                \App\Models\AssignmentMember::create([
                    'assignment_id' => $assignment->id,
                    'user_id' => $memberId,
                    'role_in_assignment' => 'Reporter',
                ]);
            }
        }

        return redirect()
            ->route('kepala_divisi.assignments.index')
            ->with('success', 'Penugasan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $assignment = Assignment::with([
            'members.user',
            'histories.user',
            'outputs.uploadedBy'
        ])
            ->where('division_id', auth()->user()->division_id)
            ->findOrFail($id);

        return view(
            'kepala_divisi.assignments.show',
            compact('assignment')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $assignment = Assignment::with('members')
            ->where('division_id', auth()->user()->division_id)
            ->findOrFail($id);

        $staffs = \App\Models\User::where('role', 'staff')
            ->where('division_id', auth()->user()->division_id)
            ->orderBy('name')
            ->get();

        return view(
            'kepala_divisi.assignments.edit',
            compact('assignment', 'staffs')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'priority' => 'required',
            'deadline' => 'required|date',
        ]);

        $assignment = Assignment::where(
            'division_id',
            auth()->user()->division_id
        )->findOrFail($id);

        $assignment->update([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
        ]);

        // Hapus semua anggota lama
        $assignment->members()->delete();

        // Simpan anggota yang dipilih
        if ($request->filled('members')) {

            foreach ($request->members as $memberId) {

                \App\Models\AssignmentMember::create([
                    'assignment_id' => $assignment->id,
                    'user_id' => $memberId,
                    'role_in_assignment' => 'Reporter',
                ]);
            }
        }

        return redirect()
            ->route('kepala_divisi.assignments.show', $assignment->id)
            ->with('success', 'Penugasan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Assignment $assignment)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $assignment->update([
            'status' => $request->status
        ]);

        $assignment->histories()->create([
            'user_id' => auth()->id(),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('kepala_divisi.assignments.show', $assignment)
            ->with('success', 'Status penugasan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $assignment = Assignment::where(
            'division_id',
            auth()->user()->division_id
        )->findOrFail($id);

        // Hapus seluruh anggota penugasan
        $assignment->members()->delete();

        // Hapus penugasan
        $assignment->delete();

        return redirect()
            ->route('kepala_divisi.assignments.index')
            ->with('success', 'Penugasan berhasil dihapus.');
    }
}
