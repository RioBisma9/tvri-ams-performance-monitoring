<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentOutput;
use App\Models\AssignmentStatusLog;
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
        $user = Auth::user();

        // Ambil parameter filter
        $search = $request->input('search');
        $status = $request->input('status');
        $priority = $request->input('priority');

        // Query assignments untuk staff ini (sebagai anggota)
        $assignments = Assignment::with(['division', 'creator', 'members.user'])
            ->whereHas('members', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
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

        return view('staff.assignments.index', compact(
            'assignments',
            'statuses',
            'priorities',
            'search',
            'status',
            'priority'
        ));
    }

    /**
     * Display the specified resource.
     */
    public function show(Assignment $assignment)
    {
        $user = Auth::user();

        // Pastikan staff hanya bisa melihat tugas yang ditugaskan kepadanya
        if (!$assignment->members->contains('user_id', $user->id)) {
            abort(403, 'Anda tidak memiliki akses ke penugasan ini.');
        }

        $assignment->load([
            'division',
            'creator',
            'members.user',
            'statusLogs.changer',
            'outputs.uploadedBy'
        ]);

        return view('staff.assignments.show', compact('assignment'));
    }

    /**
     * Store output for assignment (untuk staff)
     */
    public function storeOutput(Request $request, Assignment $assignment)
    {
        $user = Auth::user();

        // Pastikan staff hanya bisa upload output untuk tugas yang ditugaskan kepadanya
        if (!$assignment->members->contains('user_id', $user->id)) {
            abort(403, 'Anda tidak memiliki akses ke penugasan ini.');
        }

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
            'uploaded_by' => $user->id,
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
     * Delete output (untuk staff)
     */
    public function deleteOutput(Assignment $assignment, AssignmentOutput $output)
    {
        $user = Auth::user();

        // Pastikan staff hanya bisa menghapus output yang diuploadnya sendiri
        if ($output->uploaded_by !== $user->id) {
            abort(403, 'Anda hanya bisa menghapus output yang Anda upload sendiri.');
        }

        // Pastikan output milik assignment yang benar
        if ($output->assignment_id !== $assignment->id) {
            abort(404, 'Output tidak ditemukan.');
        }

        // Hapus file jika ada
        if ($output->type === 'file' && $output->file_path) {
            Storage::disk('public')->delete($output->file_path);
        }

        $output->delete();

        return redirect()->back()
            ->with('success', 'Output berhasil dihapus!');
    }

    public function updateStatus(Request $request, Assignment $assignment)
    {
    $request->validate([
        'status' => 'required|in:shooting,editing,revision,ready_to_air',
    ]);

    $user = Auth::user();

    if (!$assignment->members->contains('user_id', $user->id)) {
        abort(403, 'Anda tidak memiliki akses ke penugasan ini.');
    }

    $oldStatus = $assignment->status;

    $assignment->update([
    'status' => $request->status,
]);

AssignmentStatusLog::create([
    'assignment_id' => $assignment->id,
    'changed_by' => $user->id,
    'old_status' => $oldStatus,
    'new_status' => $request->status,
    'notes' => null,
]);

return redirect()->back()
    ->with('success', 'Status penugasan berhasil diperbarui.');
}
}