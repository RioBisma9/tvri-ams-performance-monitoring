<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AssignmentOutput extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'type',
        'file_path',
        'file_name',
        'file_size',
        'link_url',
        'description',
        'uploaded_by',
    ];

    // Relasi: Satu output milik satu penugasan
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    // Relasi: Satu output diupload oleh satu user
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Helper: Mendapatkan URL file
    public function getFileUrlAttribute()
    {
        return $this->file_path ? Storage::url($this->file_path) : null;
    }

    // Helper: Format ukuran file
    public function getFormattedFileSizeAttribute()
    {
        if (!$this->file_size) return null;
        
        $size = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }
        
        return round($size, 2) . ' ' . $units[$i];
    }

    // Helper: Icon berdasarkan tipe file
    public function getFileIconAttribute()
    {
        if ($this->type === 'link') {
            return 'fas fa-link';
        }
        
        if (!$this->file_name) {
            return 'fas fa-file';
        }
        
        $extension = pathinfo($this->file_name, PATHINFO_EXTENSION);
        
        $icons = [
            'jpg' => 'fas fa-image',
            'jpeg' => 'fas fa-image',
            'png' => 'fas fa-image',
            'gif' => 'fas fa-image',
            'pdf' => 'fas fa-file-pdf',
            'doc' => 'fas fa-file-word',
            'docx' => 'fas fa-file-word',
            'xls' => 'fas fa-file-excel',
            'xlsx' => 'fas fa-file-excel',
            'mp4' => 'fas fa-video',
            'mov' => 'fas fa-video',
            'avi' => 'fas fa-video',
        ];
        
        return $icons[$extension] ?? 'fas fa-file';
    }
}