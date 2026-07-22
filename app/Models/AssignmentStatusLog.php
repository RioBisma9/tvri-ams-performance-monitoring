<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentStatusLog extends Model
{
    use HasFactory;

    protected $table = 'assignment_status_logs';

    protected $fillable = [
        'assignment_id',
        'changed_by',
        'old_status',
        'new_status',
        'notes',
    ];

    // Relasi: Satu log milik satu penugasan
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    // Relasi: Satu log diubah oleh satu user
    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    // Helper method: Status lama dalam bahasa Indonesia
    public function getOldStatusTextAttribute()
    {
        return $this->getStatusText($this->old_status);
    }

    // Helper method: Status baru dalam bahasa Indonesia
    public function getNewStatusTextAttribute()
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
    
    return $statuses[$this->new_status] ?? $this->new_status;
}

    // Helper method: Waktu dalam format yang mudah dibaca
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    // Helper method: Format lengkap untuk display
    public function getFormattedLogAttribute()
    {
        $old = $this->old_status ? $this->old_status_text : 'Tidak ada status';
        $new = $this->new_status_text;
        $changer = $this->changer ? $this->changer->name : 'Unknown';
        $time = $this->time_ago;
        
        return "Status berubah dari '{$old}' menjadi '{$new}' oleh {$changer} ({$time})";
    }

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