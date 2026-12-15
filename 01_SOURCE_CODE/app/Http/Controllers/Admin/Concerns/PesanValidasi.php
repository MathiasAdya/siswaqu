<?php

namespace App\Http\Controllers\Admin\Concerns;

/**
 * Pesan validasi berbahasa Indonesia yang dipakai semua controller Paket B.
 */
trait PesanValidasi
{
    protected function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique'   => ':attribute sudah dipakai, gunakan yang lain.',
            'max'      => ':attribute maksimal :max karakter.',
            'min'      => ':attribute minimal :min.',
            'in'       => ':attribute tidak valid.',
            'integer'  => ':attribute harus berupa angka.',
            'between'  => ':attribute harus di antara :min dan :max.',
            'date'     => ':attribute harus berupa tanggal yang valid.',
            'before'   => ':attribute harus sebelum hari ini.',
            'email'    => ':attribute harus berupa alamat email yang valid.',
            'exists'   => ':attribute yang dipilih tidak ditemukan.',
            'regex'    => 'Format :attribute tidak valid.',
            'digits_between' => ':attribute harus :min sampai :max digit angka.',
        ];
    }
}
