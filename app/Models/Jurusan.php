<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    protected $guarded = ['id'];

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class);
    }

    public function mapels(): HasMany
    {
        return $this->hasMany(Mapel::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
