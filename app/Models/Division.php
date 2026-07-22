<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
    ];

    // Relasi: satu divisi memiliki banyak user
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Relasi: satu divisi memiliki banyak penugasan
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}