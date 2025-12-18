<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kubur;
use App\Models\Tempahan;
use PDF;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TempahanController extends Controller
{
    // ========================= PAPAR BORANG TEMPAHAN =========================
    public function create()
    {
        $kuburs = Kubur::all();

        if (Auth::user()->role === 'admin') {
            return view('tempahan.create', compact('kuburs')); // admin pilih plot
        }

        return view('pemohon.create'); // pemohon tidak pilih plot
    }

    // ========================= SIMPAN TEMPAHAN BARU =========================

public function store(Request $request)
{
    $user = Auth::user();

    // ====== Jika ADMIN / PENGURUS ======
    if ($user && $user->role === 'admin') {
        $request->validate([
            'nama_penempah' => 'required|string|max:255',
            'ic' => 'required|string|max:20',
            'telefon' => 'required|string|max:20',
            'email' => 'required|email',
            'tarikh_tempahan' => 'required|date',
            'nama_jenazah' => 'required|string|max:255',
            'kategori' => 'required|string',
            'jantina' => 'required|string',
            'kubur_id' => 'required|exists:kuburs,id',
            'plot_no' => 'required|string',
        ]);
    } 
    // ====== Jika PEMOHON BIASA ======
    else {
        $rules = [
            'nama_penempah' => 'required|string|max:255',
            'ic' => 'required|string|max:20',
            'telefon' => 'required|string|max:20',
            'tarikh_tempahan' => 'required|date',
            'nama_jenazah' => 'required|string|max:255',
            'kategori' => 'required|string',
            'jantina' => 'required|string',
        ];

        // Kalau user belum login → wajib isi email
        if (!$user) {
            $rules['email'] = 'required|email';
        }

        $request->validate($rules);
    }

    // ✅ Dapatkan atau cipta user
    $userData = $user ?? User::firstOrCreate(
        ['email' => $request->email],
        [
            'name' => strtoupper($request->nama_penempah),
            'password' => Hash::make('12345678'),
            'role' => 'pemohon',
        ]
    );

    // ✅ Jika pengurus pilih kubur
    if ($user && $user->role === 'admin') {
        $kubur = Kubur::findOrFail($request->kubur_id);
        if ($kubur->is_reserved) {
            return back()->with('error', 'Plot telah ditempah oleh orang lain.');
        }
        $kubur->update(['is_reserved' => true]);
    }

    // ✅ Simpan tempahan baru
    $tempahan = new Tempahan();
    $tempahan->nama_penempah = strtoupper($request->nama_penempah);
    $tempahan->ic = $request->ic;
    $tempahan->telefon = $request->telefon;
    $tempahan->tarikh_tempahan = $request->tarikh_tempahan;
    $tempahan->nama_jenazah = strtoupper($request->nama_jenazah);
    $tempahan->kategori = $request->kategori;
    $tempahan->jantina = $request->jantina;
    $tempahan->fee_proses = 50.00;
    $tempahan->status = ($user && $user->role === 'admin') ? 'Diluluskan' : 'Menunggu Kelulusan';
    $tempahan->plot_no = $request->plot_no ?? null;
    $tempahan->kubur_id = $request->kubur_id ?? null;
    $tempahan->user_id = $userData->id;
    $tempahan->save();

   // ✅ Redirect ikut role
if ($user && $user->role === 'admin') {
    return redirect()
        ->route('tempahan.index')
        ->with('success', 'Tempahan berjaya disimpan dan plot telah ditetapkan.');
} else {
    return redirect()
        ->route('pemohon.tempahan')
        ->with('success', 'Permohonan anda telah dihantar. Sila tunggu kelulusan daripada pengurus kubur. kami akan hubungi anda');
}

}


    // ========================= PAPAR SENARAI TEMPAHAN (ADMIN) =========================
    public function index()
    {
        $tempahans = Tempahan::with('kubur', 'user')->latest()->get();
        return view('tempahan.index', compact('tempahans'));
    }

    // ========================= PAPAR SENARAI TEMPAHAN (PEMOHON) =========================
    public function pemohonTempahan()
    {
        $user = Auth::user();
        $tempahans = Tempahan::where('user_id', $user->id)->latest()->get();
        return view('pemohon.tempahan', compact('tempahans'));
    }

    // ========================= KEMASKINI TEMPAHAN =========================
    public function edit(Tempahan $tempahan)
    {
        $kuburs = Kubur::all();
        return view('tempahan.edit', compact('tempahan', 'kuburs'));
    }

    public function update(Request $request, Tempahan $tempahan)
    {
        $request->validate([
            'nama_penempah'   => 'required|string|max:255',
            'ic'              => 'required|string|max:20',
            'telefon'         => 'required|string|max:20',
            'tarikh_tempahan' => 'required|date',
            'nama_jenazah'    => 'required|string|max:255',
            'kategori'        => 'required|in:Bayi,Kanak-kanak,Dewasa',
            'jantina'         => 'required|in:Lelaki,Perempuan',
            'kubur_id'        => 'required|exists:kuburs,id',
            'fee_proses'      => 'nullable|numeric|min:0',
        ]);

        $kuburBaru = Kubur::find($request->kubur_id);

        if ($tempahan->kubur_id != $kuburBaru->id) {
            $kuburLama = Kubur::find($tempahan->kubur_id);
            if ($kuburLama) $kuburLama->update(['is_reserved' => false]);
            if ($kuburBaru->is_reserved) return back()->with('error', 'Plot baru telah ditempah.');
            $kuburBaru->update(['is_reserved' => true]);
        }

        $tempahan->update([
            'plot_no' => $kuburBaru->plot_no,
            'nama_penempah' => strtoupper($request->nama_penempah),
            'ic' => $request->ic,
            'telefon' => $request->telefon,
            'tarikh_tempahan' => $request->tarikh_tempahan,
            'nama_jenazah' => strtoupper($request->nama_jenazah),
            'kategori' => $request->kategori,
            'jantina' => $request->jantina,
            'kubur_id' => $kuburBaru->id,
            'fee_proses' => $request->fee_proses ?? 0,
        ]);

        return redirect()->route('tempahan.index')->with('success', 'Tempahan berjaya dikemaskini.');
    }

    // ========================= PADAM TEMPAHAN =========================
    public function destroy(Tempahan $tempahan)
    {
        if ($tempahan->kubur_id) {
            $kubur = Kubur::find($tempahan->kubur_id);
            $kubur?->update(['is_reserved' => false]);
        }

        $tempahan->delete();
        return redirect()->route('tempahan.index')->with('success', 'Tempahan berjaya dipadam.');
    }

    // ========================= PADAM TEMPAHAN LAMA =========================
    public function deleteLama()
    {
        $lama = Tempahan::where('created_at', '<', now()->subYear())->get();

        if ($lama->isEmpty()) {
            return redirect()->route('tempahan.index')->with('error', 'Tiada tempahan lama untuk dipadam.');
        }

        foreach ($lama as $t) {
            $t->kubur?->update(['is_reserved' => false]);
            $t->delete();
        }

        return redirect()->route('tempahan.index')->with('success', 'Tempahan lama telah dipadam.');
    }

    // ========================= KEMASKINI STATUS =========================
    public function updateStatus(Request $request, Tempahan $tempahan)
    {
        $request->validate([
            'status' => 'required|in:Dalam Proses,Diluluskan,Ditolak',
        ]);

        $tempahan->update([
            'status' => $request->status,
        ]);

        return redirect()->route('tempahan.index')->with('success', 'Status permohonan berjaya dikemaskini.');
    }

    // ========================= MUAT NAIK BUKTI PEMBAYARAN =========================
    public function uploadBukti(Request $request, Tempahan $tempahan)
    {
        $request->validate([
            'bukti' => 'required|image|max:2048',
        ]);

        $filename = time().'_'.$request->bukti->getClientOriginalName();
        $request->bukti->storeAs('public/bukti', $filename);

        $tempahan->update([
            'bukti_pembayaran' => $filename,
            'is_paid' => true,
            // 'status' => 'Telah Dibayar',
        ]);

        return back()->with('success', 'Bukti pembayaran berjaya dihantar.');
    }

    // ========================= PAPAR BUKTI PEMBAYARAN (ADMIN) =========================
    public function showBukti($id)
    {
        $tempahan = Tempahan::with('kubur', 'user')->findOrFail($id);
        return view('tempahan.bukti', compact('tempahan'));
    }

    // ========================= GENERATE PDF (ADMIN / SEMUA) =========================
    public function generatePdf($id)
    {
        $tempahan = Tempahan::findOrFail($id);

        $pdf = PDF::loadView('tempahan.pdf', compact('tempahan'));
        return $pdf->download('tempahan_'.$tempahan->id.'.pdf');
    }

    public function generateAllPdf()
    {
        $tempahans = Tempahan::all();
        $pdf = PDF::loadView('tempahan.all_pdf', compact('tempahans'));
        return $pdf->download('semua_tempahan.pdf');
    }

    // ========================= GENERATE PDF UNTUK PEMOHON =========================
    public function generatePdfPemohon($id)
    {
        $user = Auth::user();
        $tempahan = Tempahan::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        $pdf = PDF::loadView('pemohon.tempahan_pdf', compact('tempahan'));
        return $pdf->download('tempahan_'.$tempahan->id.'.pdf');
    }

    public function updatePaymentStatus(Request $request, Tempahan $tempahan)
{
    $request->validate([
        'is_paid' => 'required|boolean',
    ]);

    $isPaid = (bool) $request->is_paid;

    $tempahan->update([
        'is_paid' => $isPaid,
        'status'  => $isPaid ? 'Telah Dibayar' : 'Dalam Proses',
    ]);

    return back()->with('success', 'Status bayaran telah dikemaskini.');
}

}
