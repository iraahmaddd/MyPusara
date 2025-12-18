<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tempahan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_penempah',
        'ic',
        'telefon',
        'email',
        'tarikh_tempahan',
        'nama_jenazah',
        'kategori',
        'jantina',
        'kubur_id',
        'fee_proses',
        'status',
        'bukti_pembayaran', // baru kalau nak simpan bukti
        'is_paid',          // baru untuk status bayar
    ];

    // ===================== CAST TARIKH =====================
    protected $casts = [
        'tarikh_tempahan' => 'datetime', // jadi Carbon object
        'is_paid' => 'boolean',
        'fee_proses' => 'decimal:2',
    ];

    // ===================== HUBUNGAN KE PENGGUNA (PEMOHON) =====================
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ===================== HUBUNGAN KE KUBUR =====================
    public function kubur()
    {
        return $this->belongsTo(Kubur::class, 'kubur_id');
    }
}
