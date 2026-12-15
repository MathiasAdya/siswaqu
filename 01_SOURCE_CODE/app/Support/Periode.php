<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/** Satu periode akademik: tahun ajaran + semester (mis. 2026/2027 ganjil). */
final class Periode
{
    public function __construct(
        public readonly string $tahunAjaran,
        public readonly string $semester,
    ) {}

    public function key(): string
    {
        return $this->tahunAjaran.'|'.$this->semester;
    }

    public function label(): string
    {
        return $this->tahunAjaran.' '.ucfirst($this->semester);
    }

    /** Bagian nama file, mis. "2026-2027_Ganjil". */
    public function slug(): string
    {
        return str_replace('/', '-', $this->tahunAjaran).'_'.ucfirst($this->semester);
    }

    /** Batasi query pengajaran (atau join ke tabel pengajaran) ke periode ini. */
    public function terapkan(Builder|\Illuminate\Database\Query\Builder $query, string $tabel = 'pengajaran'): Builder|\Illuminate\Database\Query\Builder
    {
        return $query->where("$tabel.tahun_ajaran", $this->tahunAjaran)->where("$tabel.semester", $this->semester);
    }

    /**
     * Periode yang ada pada query pengajaran, terbaru dulu.
     *
     * @param  Builder<\App\Models\Pengajaran>  $pengajaran
     * @return Collection<int, Periode>
     */
    public static function tersedia(Builder $pengajaran): Collection
    {
        return $pengajaran->toBase()
            ->select('tahun_ajaran', 'semester')
            ->distinct()
            ->orderByDesc('tahun_ajaran')
            ->orderByRaw("CASE semester WHEN 'genap' THEN 0 ELSE 1 END")
            ->get()
            ->map(fn ($row) => new self($row->tahun_ajaran, $row->semester));
    }

    /** Periode yang diminta lewat ?periode=..., atau yang terbaru bila tidak ada/tidak valid. */
    public static function pilih(?string $key, Collection $tersedia): ?self
    {
        return $tersedia->first(fn (self $p) => $p->key() === $key) ?? $tersedia->first();
    }
}
