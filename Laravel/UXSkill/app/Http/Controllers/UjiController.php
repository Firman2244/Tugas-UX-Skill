<?php

namespace App\Http\Controllers;

use App\Models\HasilUji;
use App\Models\Rekening;
use App\Models\TujuanTopup;
use App\Support\KuesionerUji;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Uji kebergunaan tanpa moderator: tugas, kuesioner, dan metrik otomatis
 * (waktu, jumlah ketukan, layar yang dibuka) di halaman yang sama dengan purwarupa.
 */
class UjiController extends Controller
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
            'modeUji' => true,
            'kodeSesi' => 'U'.now()->format('dHi').strtoupper(Str::random(4)),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kode_sesi' => ['required', 'alpha_num', 'max:20'],
            'profil' => ['required', 'array'],
            'tugas' => ['required', 'array', 'size:3'],
            'sus' => ['required', 'array', 'size:10'],
            'sus.*' => ['integer', 'between:1,5'],
            'masukan' => ['nullable', 'array'],
        ]);

        $ua = (string) $request->userAgent();
        $perangkat = Str::contains($ua, ['iPhone', 'iPad']) ? 'iPhone/iPad'
            : (Str::contains($ua, 'Android') ? 'Android' : 'Komputer');

        $hasil = HasilUji::updateOrCreate(
            ['kode_sesi' => $data['kode_sesi']],
            [
                'profil' => $data['profil'],
                'tugas' => $data['tugas'],
                'sus' => array_map('intval', $data['sus']),
                'skor_sus' => HasilUji::hitungSus(array_map('intval', $data['sus'])),
                'masukan' => $data['masukan'] ?? [],
                'perangkat' => $perangkat,
                'user_agent' => Str::limit($ua, 500, ''),
            ]
        );

        return response()->json(['ok' => true, 'kode_sesi' => $hasil->kode_sesi, 'skor_sus' => $hasil->skor_sus]);
    }

    /** Semua hasil uji dalam JSON (untuk analisa). */
    public function hasil(Request $request): JsonResponse
    {
        $this->cekKunci($request);

        return response()->json(HasilUji::orderBy('id')->get());
    }

    /** Hasil uji sebagai CSV: satu baris per peserta, siap dibuka di Excel/Google Sheets. */
    public function csv(Request $request): StreamedResponse
    {
        $this->cekKunci($request);
        $baris = HasilUji::orderBy('id')->get();

        $kolom = ['id', 'waktu', 'kode_sesi', 'perangkat'];
        $data = [];
        foreach ($baris as $h) {
            $r = [
                'id' => $h->id,
                'waktu' => $h->created_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
                'kode_sesi' => $h->kode_sesi,
                'perangkat' => $h->perangkat,
            ];
            foreach ((array) $h->profil as $k => $v) {
                $r['profil_'.$k] = $v;
            }
            foreach ((array) $h->tugas as $i => $t) {
                $n = 't'.($i + 1).'_';
                foreach ((array) ($t['metrik'] ?? []) as $k => $v) {
                    $r[$n.$k] = $v;
                }
                foreach ((array) ($t['jawaban'] ?? []) as $k => $v) {
                    $r[$n.$k] = $v;
                }
            }
            foreach (array_values((array) $h->sus) as $i => $v) {
                $r['sus'.($i + 1)] = $v;
            }
            $r['skor_sus'] = $h->skor_sus;
            foreach ((array) $h->masukan as $k => $v) {
                $r['masukan_'.$k] = $v;
            }
            foreach (array_keys($r) as $k) {
                if (! in_array($k, $kolom, true)) {
                    $kolom[] = $k;
                }
            }
            $data[] = $r;
        }

        return response()->streamDownload(function () use ($kolom, $data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, $kolom);
            foreach ($data as $r) {
                fputcsv($out, array_map(function ($k) use ($r) {
                    $v = $r[$k] ?? '';

                    return is_array($v) ? implode('; ', $v) : (is_bool($v) ? ($v ? 'ya' : 'tidak') : $v);
                }, $kolom));
            }
            fclose($out);
        }, 'hasil-uji-uxskill.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Rekap hasil uji yang mudah dibaca: ringkasan per pertanyaan (seperti tab
     * Responses di Google Form) dan jawaban tiap responden. Bisa dicetak/disimpan PDF.
     */
    public function rekap(Request $request): View
    {
        $this->cekKunci($request);
        $data = HasilUji::orderBy('id')->get();
        $n = $data->count();
        $nama = fn ($h) => $h->profil['inisial'] ?? $h->kode_sesi;

        $ringkas = function (callable $ambil, string $tipe) use ($data, $nama) {
            if (in_array($tipe, ['radio', 'check'], true)) {
                $hit = [];
                foreach ($data as $h) {
                    foreach ((array) $ambil($h) as $v) {
                        if ($v !== null && $v !== '') {
                            $hit[$v] = ($hit[$v] ?? 0) + 1;
                        }
                    }
                }
                arsort($hit);

                return ['tipe' => 'hitung', 'isi' => $hit];
            }
            if ($tipe === 'scale') {
                $nilai = $data->map($ambil)->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v);
                $sebaran = array_fill(1, 5, 0);
                foreach ($nilai as $v) {
                    $sebaran[$v]++;
                }

                return ['tipe' => 'skala', 'rata' => $nilai->count() ? round($nilai->avg(), 2) : null, 'isi' => $sebaran];
            }
            $daftar = [];
            foreach ($data as $h) {
                $v = $ambil($h);
                if ($v !== null && $v !== '') {
                    $daftar[] = [$nama($h), $v];
                }
            }

            return ['tipe' => 'daftar', 'isi' => $daftar];
        };

        $profil = [];
        foreach (KuesionerUji::PROFIL as $id => [$teks, $tipe]) {
            $profil[$id] = ['teks' => $teks] + $ringkas(fn ($h) => $h->profil[$id] ?? null, $tipe);
        }
        $perangkat = $ringkas(fn ($h) => $h->perangkat, 'radio');

        $tugas = [];
        foreach (KuesionerUji::TUGAS as $i => $T) {
            $m = $data->map(fn ($h) => $h->tugas[$i]['metrik'] ?? []);
            $q = [];
            foreach ($T['q'] as $id => [$teks, $tipe]) {
                $q[$id] = ['teks' => $teks] + $ringkas(fn ($h) => $h->tugas[$i]['jawaban'][$id] ?? null, $tipe);
            }
            $tugas[] = [
                'judul' => $T['judul'], 'instruksi' => $T['instruksi'], 'kriteria' => $T['kriteria'],
                'berhasil' => $m->filter(fn ($x) => ! empty($x['berhasil_otomatis']))->count(),
                'menyerah' => $m->filter(fn ($x) => ($x['status'] ?? '') === 'menyerah')->count(),
                'durasi' => $n ? round($m->avg(fn ($x) => (float) ($x['durasi_detik'] ?? 0)), 1) : null,
                'ketukan' => $n ? round($m->avg(fn ($x) => (float) ($x['jumlah_ketukan'] ?? 0)), 1) : null,
                'pilihan' => $ringkas(fn ($h) => $h->tugas[$i]['metrik']['pilihan_peringatan'] ?? null, 'radio'),
                'q' => $q,
            ];
        }

        $sus = [];
        foreach (KuesionerUji::SUS as $j => $teks) {
            $sus[] = ['teks' => ($j + 1).'. '.$teks] + $ringkas(fn ($h) => $h->sus[$j] ?? null, 'scale');
        }
        $masukan = [];
        foreach (KuesionerUji::MASUKAN as $id => $teks) {
            $masukan[$id] = ['teks' => $teks] + $ringkas(fn ($h) => $h->masukan[$id] ?? null, 'para');
        }
        $skor = $data->pluck('skor_sus')->filter(fn ($v) => $v !== null);

        return view('rekap-uji', [
            'data' => $data, 'n' => $n, 'profil' => $profil, 'perangkat' => $perangkat, 'tugas' => $tugas,
            'sus' => $sus, 'masukan' => $masukan,
            'susRata' => $skor->count() ? round($skor->avg(), 1) : null, 'susMin' => $skor->min(), 'susMax' => $skor->max(),
            'K' => KuesionerUji::class,
        ]);
    }

    private function cekKunci(Request $request): void
    {
        $kunci = config('app.uji_key');
        abort_if($kunci && ! hash_equals((string) $kunci, (string) $request->query('key')), 403, 'Kunci salah.');
    }
}
