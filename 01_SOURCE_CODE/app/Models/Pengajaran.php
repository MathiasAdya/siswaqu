<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Pengajaran extends Model
{
    protected $table = 'pengajaran';

    protected $fillable = ['guru_id', 'kelas_id', 'mapel_id', 'tahun_ajaran', 'semester'];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }

    /** Label periode, mis. "2026/2027 Ganjil". */
    public function getPeriodeAttribute(): string
    {
        return $this->tahun_ajaran.' '.ucfirst($this->semester);
    }

    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderByDesc('tahun_ajaran')->orderByDesc('semester')->orderBy('kelas_id')->orderBy('mapel_id');
    }

    /** Label singkat untuk pilihan/grafik, mis. "X IPA 1 – Matematika". */
    public function getLabelAttribute(): string
    {
        return $this->kelas->nama_kelas.' – '.$this->mapel->nama_mapel;
    }

    /**
     * Semua siswa di kelas pengajaran ini (urut nama). Relasi ->nilai tiap siswa hanya berisi
     * nilai untuk pengajaran ini (0 atau 1 baris).
     */
    public function siswaDenganNilai(): Collection
    {
        return $this->kelas->siswa()
            ->with(['nilai' => fn ($q) => $q->where('pengajaran_id', $this->id)])
            ->orderBy('nama')
            ->get();
    }
}
