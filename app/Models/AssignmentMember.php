<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentMember extends Model
{
    use HasFactory;

    protected $table = 'assignment_members';

    protected $fillable = [
        'assignment_id',
        'user_id',
        'role_in_assignment',
    ];

    // Relasi: Satu anggota penugasan milik satu penugasan
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    // Relasi: Satu anggota penugasan adalah satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper method: Format role dalam penugasan
    public function getRoleTextAttribute()
    {
        $roles = [
            'reporter' => 'Reporter',
            'cameraman' => 'Kameraman',
            'editor' => 'Editor',
            'producer' => 'Produser',
            'driver' => 'Sopir',
            'technician' => 'Teknisi',
        ];

        return $roles[strtolower($this->role_in_assignment)] ?? $this->role_in_assignment;
    }
}