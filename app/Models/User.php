<?php

namespace App\Models;

// Pastikan ini adalah jalur yang benar untuk model-model terkait
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'division_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi: Satu user milik satu divisi (nullable)
     */
    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    /**
     * Relasi: Satu user bisa membuat banyak penugasan
     */
    public function createdAssignments()
    {
        return $this->hasMany(Assignment::class, 'created_by');
    }

    /**
     * Relasi: Satu user bisa menjadi anggota banyak penugasan
     */
    public function assignmentMembers()
    {
        return $this->hasMany(AssignmentMember::class);
    }

    /**
     * Relasi: Satu user bisa mengubah status banyak penugasan
     */
    public function statusLogs()
    {
        return $this->hasMany(AssignmentStatusLog::class, 'changed_by');
    }

    /**
     * Relasi: Satu user bisa mengupload banyak output
     */
    public function outputs()
    {
        return $this->hasMany(AssignmentOutput::class, 'uploaded_by');
    }

    /**
     * Helper method: Cek apakah user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Helper method: Cek apakah user adalah staff
     */
    public function isStaff()
    {
        return $this->role === 'staff';
    }

    /**
     * Helper method: Cek apakah user adalah viewer
     */
    public function isViewer()
    {
        return $this->role === 'viewer';
    }

    /**
     * Helper method: Cek apakah user adalah kepala divisi
     */
    public function isKepalaDivisi()
    {
        return $this->role === 'kepala_divisi';
    }

    /**
     * Helper method: Dapatkan role dalam bahasa Indonesia
     */
    public function getRoleTextAttribute()
    {
        $roles = [
            'admin' => 'Administrator',
            'staff' => 'Staff',
            'kepala_divisi' => 'Kepala Divisi',
            'viewer' => 'Pimpinan/Viewer',
        ];

        return $roles[$this->role] ?? $this->role;
    }

    /**
     * Helper method: Dapatkan nama divisi atau "Tidak ada divisi"
     */
    public function getDivisionNameAttribute()
    {
        return $this->division ? $this->division->name : 'Tidak ada divisi';
    }

    /**
     * Scope: Filter berdasarkan role
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope: Filter user yang aktif (punya divisi)
     */
    public function scopeHasDivision($query)
    {
        return $query->whereNotNull('division_id');
    }

    /**
     * Helper: Mendapatkan penugasan yang melibatkan user ini
     * (baik sebagai creator maupun anggota)
     */
    public function getRelatedAssignmentsAttribute()
    {
        // Penugasan yang dibuat oleh user ini
        $created = $this->createdAssignments;

        // Penugasan di mana user ini adalah anggota
        $asMember = Assignment::whereHas('members', function ($query) {
            $query->where('user_id', $this->id);
        })->get();

        // Gabungkan dan hapus duplikat
        return $created->merge($asMember)->unique('id');
    }

    /**
     * Helper: Mendapatkan jumlah penugasan aktif
     */
    public function getActiveAssignmentsCountAttribute()
    {
        return $this->relatedAssignments->whereNotIn('status', ['completed', 'on_air'])->count();
    }

    /**
     * Helper: Mendapatkan penugasan yang terlambat
     */
    public function getOverdueAssignmentsAttribute()
    {
        return $this->relatedAssignments->filter(function ($assignment) {
            return $assignment->deadline < now() &&
                !in_array($assignment->status, ['completed', 'on_air']);
        });
    }

    /**
     * Helper: Format nama lengkap dengan role
     */
    public function getFormattedNameAttribute()
    {
        return "{$this->name} ({$this->role_text})";
    }

    /**
     * Helper: Cek apakah user memiliki akses ke suatu divisi
     */
    public function hasAccessToDivision($divisionId)
    {
        // Admin memiliki akses ke semua divisi
        if ($this->isAdmin()) {
            return true;
        }

        // Staff hanya memiliki akses ke divisinya sendiri
        if ($this->isStaff()) {
            return $this->division_id == $divisionId;
        }

        // Viewer memiliki akses terbatas
        return false;
    }
}
