<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'division_id',
        'priority',
        'assignment_date',
        'deadline',
        'status',
        'created_by',
    ];

    protected $casts = [
        'assignment_date' => 'date',
        'deadline' => 'date',
    ];

    // Relasi: Satu penugasan milik satu divisi
    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    // Relasi: Satu penugasan dibuat oleh satu user (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi: Satu penugasan memiliki banyak anggota
    public function members()
    {
        return $this->hasMany(AssignmentMember::class);
    }

    // Relasi: Satu penugasan memiliki banyak log status
    public function statusLogs()
    {
        return $this->hasMany(AssignmentStatusLog::class);
    }

    // Relasi: Satu penugasan memiliki banyak output
    public function outputs()
    {
        return $this->hasMany(AssignmentOutput::class);
    }

    public function histories()
    {
        return $this->hasMany(AssignmentHistory::class);
    }

    // Helper method: Status dalam bahasa Indonesia
    public function getStatusTextAttribute()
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

        return $statuses[$this->status] ?? $this->status;
    }

    // Helper method: Prioritas dalam bahasa Indonesia
    public function getPriorityTextAttribute()
    {
        $priorities = [
            'low' => 'Rendah',
            'medium' => 'Sedang',
            'high' => 'Tinggi',
        ];

        return $priorities[$this->priority] ?? $this->priority;
    }

    // Helper method: Warna berdasarkan status
    public function getStatusColorAttribute()
    {
        $colors = [
            'created' => 'secondary',
            'assigned' => 'info',
            'shooting' => 'warning',
            'editing' => 'primary',
            'revision' => 'danger',
            'ready_to_air' => 'success',
            'on_air' => 'success',
            'completed' => 'dark',
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    // Helper method: Warna berdasarkan prioritas
    public function getPriorityColorAttribute()
    {
        $colors = [
            'low' => 'success',
            'medium' => 'warning',
            'high' => 'danger',
        ];

        return $colors[$this->priority] ?? 'secondary';
    }

    // Scope: Tugas yang aktif (belum selesai)
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['completed', 'on_air']);
    }

    // Scope: Tugas yang terlambat
    public function scopeOverdue($query)
    {
        return $query->where('deadline', '<', now())
            ->whereNotIn('status', ['completed', 'on_air']);
    }

    public static function getStatusText($status)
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
