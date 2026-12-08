<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'nip', 'jurusan_id', 'no_telp', 'foto',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke Jurusan (Khusus K3 atau Guru Kejuruan)
    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    // Relasi jika user bertugas sebagai Wali Kelas
    public function kelasWali(): HasOne
    {
        return $this->hasOne(Kelas::class, 'walikelas_id');
    }

    // Relasi ke Jadwal Mengajar Guru
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'guru_id');
    }

    // Relasi ke Jurnal yang Diisi Guru
    public function jurnals(): HasMany
    {
        return $this->hasMany(Jurnal::class, 'guru_id');
    }

    // Helper pengecekan peran sederhana & cepat
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }
}
