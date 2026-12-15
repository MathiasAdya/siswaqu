<?php

namespace App\Models;

use App\Support\Periode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = ['user_id', 'kelas_id', 'nis', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'alamat'];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }

    /** Periode yang sudah punya nilai untuk siswa ini, terbaru dulu. */
    public function periodeNilai(): Collection
    {
        return Periode::tersedia(Pengajaran::whereHas('nilai', fn ($q) => $q->where('siswa_id', $this->id)));
    }

    /** Nilai siswa pada satu periode, lengkap dengan mapel & guru, urut kode mapel. */
    public function nilaiPeriode(Periode $periode): Collection
    {
        return $this->nilai()
            ->whereHas('pengajaran', fn ($q) => $periode->terapkan($q))
            ->with('pengajaran.mapel', 'pengajaran.guru')
            ->get()
            ->sortBy('pengajaran.mapel.kode_mapel')
            ->values();
    }
}
