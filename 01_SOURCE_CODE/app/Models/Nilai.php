<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    public const BOBOT_TUGAS = 0.30;
    public const BOBOT_UTS = 0.30;
    public const BOBOT_UAS = 0.40;

    protected $table = 'nilai';

    protected $fillable = ['siswa_id', 'pengajaran_id', 'nilai_tugas', 'nilai_uts', 'nilai_uas'];

    protected function casts(): array
    {
        return [
            'nilai_tugas' => 'float',
            'nilai_uts' => 'float',
            'nilai_uas' => 'float',
            'nilai_akhir' => 'float',
        ];
    }

    /** Nilai akhir = 30% tugas + 30% UTS + 40% UAS (FR-08), dibulatkan 2 desimal. */
    public static function hitungAkhir(float $tugas, float $uts, float $uas): float
    {
        return round(self::BOBOT_TUGAS * $tugas + self::BOBOT_UTS * $uts + self::BOBOT_UAS * $uas, 2);
    }

    /** Nilai akhir selalu dihitung ulang dari komponennya, tidak pernah diisi manual. */
    protected static function booted(): void
    {
        static::saving(function (Nilai $nilai) {
            $nilai->nilai_akhir = self::hitungAkhir($nilai->nilai_tugas, $nilai->nilai_uts, $nilai->nilai_uas);
        });
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function pengajaran(): BelongsTo
    {
        return $this->belongsTo(Pengajaran::class);
    }

    /** Tuntas bila nilai akhir ≥ KKM mapel (FR-09). */
    public function tuntas(int $kkm): bool
    {
        return $this->nilai_akhir >= $kkm;
    }
}
