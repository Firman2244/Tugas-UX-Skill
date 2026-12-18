<?php

namespace App\Http\Controllers;

use App\Models\Rekening;
use App\Models\TransaksiTopup;
use App\Models\TujuanTopup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TopupController extends Controller
{
    public function index(): View
    {
        $rekening = Rekening::firstOrFail();
        $tujuan = TujuanTopup::orderBy('urutan')->get();

        return view('topup', [
            'rekening' => $rekening,
            'saldoBisaDigunakan' => $rekening->saldoBisaDigunakan(),
            'eWallets' => $tujuan->where('jenis', TujuanTopup::JENIS_EWALLET)->pluck('nama')->values(),
            'virtualAccount' => optional($tujuan->firstWhere('jenis', TujuanTopup::JENIS_VA))->nama,
        ]);
    }

    /**
     * Memproses top-up setelah PIN (R4, R5).
     * Validasi nominal diulang di server: nominal di atas saldo yang bisa digunakan dicatat
     * sebagai gagal dengan dana tidak terpotong (jalur "Tetap lanjutkan").
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tujuan' => ['required', 'string', Rule::exists('tujuan_topup', 'nama')],
            'nomor_tujuan' => ['required', 'regex:/^[0-9]{8,20}$/'],
            'nominal' => ['required', 'integer', 'min:1'],
            'pin' => ['required', 'digits:6'],
            'kode_sesi' => ['nullable', 'alpha_num', 'max:20'],
        ]);

        $rekening = Rekening::firstOrFail();
        $maks = $rekening->saldoBisaDigunakan();
        $nominal = (int) $data['nominal'];
        $gagal = $nominal > $maks;

        $transaksi = TransaksiTopup::create([
            'rekening_id' => $rekening->id,
            'tujuan' => $data['tujuan'],
            'nomor_tujuan' => $data['nomor_tujuan'],
            'nominal' => $nominal,
            'biaya_admin' => $rekening->biaya_admin,
            'status' => $gagal ? 'gagal' : 'berhasil',
            'status_dana' => $gagal ? 'tidak_terpotong' : 'terpotong',
            'penyebab' => $gagal ? 'Nominal melebihi saldo yang bisa digunakan.' : null,
            'kode_sesi' => $data['kode_sesi'] ?? null,
        ]);

        if (! $gagal) {
            $transaksi->update(['no_referensi' => 'TU'.now()->format('ymd').str_pad((string) $transaksi->id, 4, '0', STR_PAD_LEFT)]);
        }

        return response()->json([
            'status' => $transaksi->status,
            'status_dana' => $transaksi->status_dana,
            'penyebab' => $transaksi->penyebab,
            'no_referensi' => $transaksi->no_referensi,
            'nominal' => $nominal,
            'saldo_bisa_digunakan' => $maks,
            'sisa_saldo' => $gagal ? null : $rekening->total_saldo - $nominal - $rekening->biaya_admin,
        ]);
    }

    /**
     * Riwayat top-up dari database, terbaru di atas. Dipakai layar Mutasi (R7).
     * Dengan ?sesi=KODE hanya transaksi sesi uji itu yang ditampilkan; tanpa parameter,
     * transaksi dari sesi uji tidak ikut ditampilkan.
     */
    public function riwayat(Request $request): JsonResponse
    {
        $sesi = $request->query('sesi');

        return response()->json(
            TransaksiTopup::query()
                ->when($sesi, fn ($q) => $q->where('kode_sesi', $sesi), fn ($q) => $q->whereNull('kode_sesi'))
                ->latest('id')->get(['id', 'tujuan', 'nomor_tujuan', 'nominal', 'biaya_admin', 'status', 'status_dana', 'penyebab', 'no_referensi', 'created_at'])
        );
    }
}
