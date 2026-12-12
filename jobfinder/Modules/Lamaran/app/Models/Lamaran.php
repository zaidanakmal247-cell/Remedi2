<?php

namespace Modules\Lamaran\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Lowongan\Models\Lowongan;

class Lamaran extends Model
{
    // user_id tidak fillable: selalu diambil dari user yang sedang login.
    protected $fillable = ['lowongan_id', 'deskripsi_lamaran', 'cv_file', 'nama_cv'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class);
    }
}
