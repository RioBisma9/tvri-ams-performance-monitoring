<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Division;
use App\Models\User;
use App\Models\AssignmentMember;
use App\Models\AssignmentStatusLog;
use App\Models\AssignmentOutput;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil parameter filter
        $search = $request->input('search');
        $division_id = $request->input('division_id');
        $status = $request->input('status');
        $priority = $request->input('priority');

        // Query assignments
        $assignments = Assignment::with(['division', 'creator', 'members.user'])
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($division_id, function ($query, $division_id) {
                return $query->where('division_id', $division_id);
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($priority, function ($query, $priority) {
                return $query->where('priority', $priority);
            })
            ->latest()
            ->paginate(10);

        // Data untuk filter dropdown
        $divisions = Division::where('is_active', true)->get();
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

        $priorities = [
            'low' => 'Rendah',
            'medium' => 'Sedang',
            'high' => 'Tinggi',
        ];

        return view('admin.assignments.index', compact(
            'assignments',
            'divisions',
            'statuses',
            'priorities',
            'search',
            'division_id',
            'status',
            'priority'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $divisions = Division::where('is_active', true)->get();
        $staffUsers = User::where('role', 'staff')
            ->whereNotNull('division_id')
            ->with('division')
            ->get()
            ->groupBy('division.name');

        return view('admin.assignments.create', compact('divisions', 'staffUsers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'division_id' => 'required|exists:divisions,id',
            'priority' => 'required|in:low,medium,high',
            'assignment_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:assignment_date',
            'members' => 'required|array|min:1',
            'members.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Simpan assignment
        $assignment = Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'division_id' => $request->division_id,
            'priority' => $request->priority,
            'assignment_date' => $request->assignment_date,
            'deadline' => $request->deadline,
            'status' => 'created',
            'created_by' => Auth::id(),
        ]);

        // Simpan anggota penugasan
        foreach ($request->members as $memberId) {
            AssignmentMember::create([
                'assignment_id' => $assignment->id,
                'user_id' => $memberId,
            ]);
        }

        // Buat log status pertama
        AssignmentStatusLog::create([
            'assignment_id' => $assignment->id,
            'old_status' => null,
            'new_status' => 'created',
            'changed_by' => Auth::id(),
            'notes' => 'Penugasan dibuat',
        ]);

        return redirect()->route('admin.assignments.show', $assignment)
            ->with('success', 'Penugasan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Assignment $assignment)
    {
        $assignment->load([
            'division',
            'creator',
            'members.user',
            'statusLogs.changer',
            'outputs.uploadedBy'
        ]);

        return view('admin.assignments.show', compact('assignment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Assignment $assignment)
    {
        $assignment->load('members');
        $divisions = Division::where('is_active', true)->get();
        $staffUsers = User::where('role', 'staff')
            ->whereNotNull('division_id')
            ->with('division')
            ->get()
            ->groupBy('division.name');

        $selectedMembers = $assignment->members->pluck('user_id')->toArray();

        return view('admin.assignments.edit', compact(
            'assignment',
            'divisions',
            'staffUsers',
            'selectedMembers'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Assignment $assignment)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'division_id' => 'required|exists:divisions,id',
            'priority' => 'required|in:low,medium,high',
            'assignment_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:assignment_date',
            'members' => 'required|array|min:1',
            'members.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update assignment
        $assignment->update([
            'title' => $request->title,
            'description' => $request->description,
            'division_id' => $request->division_id,
            'priority' => $request->priority,
            'assignment_date' => $request->assignment_date,
            'deadline' => $request->deadline,
        ]);

        // Update anggota penugasan (hapus yang lama, tambah yang baru)
        AssignmentMember::where('assignment_id', $assignment->id)->delete();
        foreach ($request->members as $memberId) {
            AssignmentMember::create([
                'assignment_id' => $assignment->id,
                'user_id' => $memberId,
                'role_in_assignment' => 'anggota',
            ]);
        }

        return redirect()->route('admin.assignments.show', $assignment)
            ->with('success', 'Penugasan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Assignment $assignment)
    {
        // Hapus semua relasi terlebih dahulu
        AssignmentMember::where('assignment_id', $assignment->id)->delete();
        AssignmentStatusLog::where('assignment_id', $assignment->id)->delete();
        AssignmentOutput::where('assignment_id', $assignment->id)->delete();

        // Hapus assignment
        $assignment->delete();

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Penugasan berhasil dihapus!');
    }

    /**
     * Update status of assignment
     */
    public function updateStatus(Request $request, Assignment $assignment)
    {
        $request->validate([
            'status' => 'required|in:created,assigned,shooting,editing,revision,ready_to_air,on_air,completed',
            'notes' => 'nullable|string|max:500',
        ]);

        $oldStatus = $assignment->status;
        $newStatus = $request->status;

        // Update status assignment
        $assignment->update(['status' => $newStatus]);

        // Buat log status
        AssignmentStatusLog::create([
            'assignment_id' => $assignment->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => Auth::id(),
            'notes' => $request->notes ?? 'Status diperbarui',
        ]);

        return redirect()->back()
            ->with('success', 'Status penugasan berhasil diperbarui!');
    }

    /**
     * Store output for assignment
     */
    public function storeOutput(Request $request, Assignment $assignment)
    {
        $request->validate([
            'type' => 'required|in:file,link',
            'file' => 'required_if:type,file|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,mp4,mov,avi|max:20480', // 20MB
            'link' => 'required_if:type,link|url|max:500',
            'description' => 'nullable|string|max:500',
        ]);

        $outputData = [
            'assignment_id' => $assignment->id,
            'type' => $request->type,
            'description' => $request->description,
            'uploaded_by' => Auth::id(),
        ];

        if ($request->type === 'file') {
            // Simpan file
            $path = $request->file('file')->store('outputs', 'public');
            $outputData['file_path'] = $path;
            $outputData['file_name'] = $request->file('file')->getClientOriginalName();
            $outputData['file_size'] = $request->file('file')->getSize();
        } else {
            // Simpan link
            $outputData['link_url'] = $request->link;
        }

        AssignmentOutput::create($outputData);

        return redirect()->back()
            ->with('success', 'Output berhasil diunggah!');
    }

    /**
     * Delete output
     */
    public function deleteOutput(AssignmentOutput $output)
    {
        // Hapus file jika ada
        if ($output->type === 'file' && $output->file_path) {
            Storage::disk('public')->delete($output->file_path);
        }

        $output->delete();

        return redirect()->back()
            ->with('success', 'Output berhasil dihapus!');
    }
}
