<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ruang extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'gedung_id'];

    public function gedung(): BelongsTo
    {
        return $this->belongsTo(Gedung::class);
    }
}
