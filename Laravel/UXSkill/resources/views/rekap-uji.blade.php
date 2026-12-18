<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Rekap Uji Kebergunaan – Top-up E-Wallet (PRD + UX Skill)</title>
<style>
:root{--bg:#f4f6f9;--card:#fff;--ink:#1c2430;--mut:#5f6b7c;--line:#d8dde5;--pri:#1d5fd1;--soft:#e8f0fd;--ok:#1b8a4b;--bad:#c0392b}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:14px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
.w{max-width:960px;margin:0 auto;padding:20px 16px 60px}
h1{font-size:22px;margin:0 0 4px}h2{font-size:18px;margin:28px 0 10px;padding-top:6px;border-top:2px solid var(--line)}h3{font-size:15px;margin:0 0 6px}
.mut{color:var(--mut)}.tabs{display:flex;gap:8px;margin:14px 0;flex-wrap:wrap}.tabs a{padding:8px 14px;border-radius:10px;background:var(--card);border:1px solid var(--line);color:var(--ink);text-decoration:none;font-weight:600}
.kpi{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;margin:12px 0}
.kpi div{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:12px}.kpi b{display:block;font-size:22px}
.c{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:14px;margin:0 0 10px;break-inside:avoid}
.bar{display:flex;align-items:center;gap:8px;margin:3px 0}.bar span:first-child{flex:0 0 44%;}.bar i{display:block;height:12px;background:var(--pri);border-radius:6px;min-width:2px}
.bar em{font-style:normal;color:var(--mut);white-space:nowrap}
table{width:100%;border-collapse:collapse;font-size:13px}th,td{border-bottom:1px solid var(--line);padding:6px 8px;text-align:left;vertical-align:top}th{background:var(--soft)}
ul.ls{margin:4px 0 0;padding-left:18px}ul.ls li{margin:3px 0}
.ya{color:var(--ok);font-weight:700}.tdk{color:var(--bad);font-weight:700}
.resp{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:16px;margin:0 0 16px;break-inside:avoid-page}
.resp h3{font-size:17px}.qa{margin:8px 0}.qa .q{color:var(--mut);font-size:13px}.qa .a{font-weight:600}
.pill{display:inline-block;padding:2px 8px;border-radius:999px;background:var(--soft);font-size:12px;margin:2px 4px 2px 0}
.noprint{}@media print{.noprint{display:none}body{background:#fff}.w{padding:0}h2{break-before:page}h2:first-of-type{break-before:auto}}
</style>
</head>
<body>
<div class="w">
@php
    $fmt = function ($v) {
        if (is_bool($v)) return $v ? 'Ya' : 'Tidak';
        if (is_array($v)) return implode(', ', $v);
        if ($v === null || $v === '') return '–';
        return $v;
    };
    $layar = fn ($s) => collect(explode('>', (string) $s))->map(fn ($x) => $K::NAMA_LAYAR[$x] ?? $x)->implode(' → ');
@endphp
<h1>Rekap Uji Kebergunaan</h1>
<p class="mut">Purwarupa Top-up E-Wallet Mobile Banking (PRD + UX Skill, versi Laravel) · uji tanpa moderator di <b>{{ url('/uji') }}</b> · dibuat {{ now()->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</p>
<div class="tabs noprint"><a href="#ringkasan">Ringkasan</a><a href="#responden">Per responden ({{ $n }})</a><a href="javascript:print()">Cetak / Simpan PDF</a></div>

@if (! $n)
<div class="c">Belum ada responden yang menyelesaikan uji.</div>
@else
<section id="ringkasan">
<div class="kpi">
 <div><span class="mut">Responden</span><b>{{ $n }}</b></div>
 <div><span class="mut">Rata-rata skor SUS</span><b>{{ $susRata }}</b><span class="mut">min {{ $susMin }} · maks {{ $susMax }}</span></div>
 @foreach ($tugas as $i => $T)
 <div><span class="mut">Tugas {{ $i + 1 }} berhasil</span><b>{{ $T['berhasil'] }}/{{ $n }}</b><span class="mut">rata-rata {{ $T['durasi'] }} dtk</span></div>
 @endforeach
</div>
<p class="mut">Skor SUS 0–100; acuan umum: di atas 68 dianggap di atas rata-rata. "Berhasil menurut sistem" dihitung otomatis dari layar yang dicapai peserta.</p>

<h2>Profil responden</h2>
@foreach ($profil as $pid => $p)
@continue($pid === 'inisial')
<div class="c"><h3>{{ $p['teks'] }}</h3>
 @include('partials.rekap-isi', ['r' => $p, 'n' => $n])
</div>
@endforeach
<div class="c"><h3>Perangkat (tercatat otomatis)</h3>@include('partials.rekap-isi', ['r' => $perangkat, 'n' => $n])</div>

@foreach ($tugas as $i => $T)
<h2>{{ $T['judul'] }}</h2>
<div class="c"><p style="margin:0"><b>Instruksi:</b> {{ $T['instruksi'] }}<br><b>Kriteria berhasil:</b> {{ $T['kriteria'] }}</p></div>
<div class="kpi">
 <div><span class="mut">Berhasil (sistem)</span><b>{{ $T['berhasil'] }}/{{ $n }}</b></div>
 <div><span class="mut">Menyerah</span><b>{{ $T['menyerah'] }}</b></div>
 <div><span class="mut">Rata-rata durasi</span><b>{{ $T['durasi'] }} dtk</b></div>
 <div><span class="mut">Rata-rata ketukan</span><b>{{ $T['ketukan'] }}</b></div>
</div>
@if (count($T['pilihan']['isi']))
<div class="c"><h3>Pilihan saat peringatan muncul (tercatat otomatis)</h3>@include('partials.rekap-isi', ['r' => $T['pilihan'], 'n' => $n])</div>
@endif
@foreach ($T['q'] as $q)
<div class="c"><h3>{{ $q['teks'] }}</h3>@include('partials.rekap-isi', ['r' => $q, 'n' => $n])</div>
@endforeach
@endforeach

<h2>System Usability Scale (SUS)</h2>
<div class="c"><table><thead><tr><th>Pernyataan</th><th>Rata-rata</th>@for ($s = 1; $s <= 5; $s++)<th>{{ $s }}</th>@endfor</tr></thead><tbody>
@foreach ($sus as $s)<tr><td>{{ $s['teks'] }}</td><td><b>{{ $s['rata'] }}</b></td>@foreach ($s['isi'] as $c)<td>{{ $c }}</td>@endforeach</tr>@endforeach
</tbody></table><p class="mut" style="margin:8px 0 0">1 = sangat tidak setuju, 5 = sangat setuju. Butir genap bernada negatif (nilai rendah = baik).</p></div>

<h2>Masukan akhir</h2>
@foreach ($masukan as $q)
<div class="c"><h3>{{ $q['teks'] }}</h3>@include('partials.rekap-isi', ['r' => $q, 'n' => $n])</div>
@endforeach
</section>

<section id="responden">
<h2>Jawaban per responden</h2>
@foreach ($data as $h)
<div class="resp">
 <h3>{{ $loop->iteration }}. {{ $h->profil['inisial'] ?? '-' }} <span class="mut" style="font-weight:400;font-size:13px">· {{ $h->kode_sesi }} · {{ $h->perangkat }} · {{ $h->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }} · SUS {{ $h->skor_sus }}</span></h3>
 <div>@foreach ($K::PROFIL as $id => [$teks, $tipe])@if ($id !== 'inisial')<span class="pill">{{ $teks }}: <b>{{ $fmt($h->profil[$id] ?? null) }}</b></span>@endif @endforeach</div>
 @foreach ($K::TUGAS as $i => $T)
  @php $m = $h->tugas[$i]['metrik'] ?? []; $j = $h->tugas[$i]['jawaban'] ?? []; @endphp
  <div class="c" style="margin-top:10px"><h3>{{ $T['judul'] }}</h3>
   <table><tbody>
    <tr><th colspan="2">Tercatat otomatis</th></tr>
    @foreach ($K::METRIK as $mk => $ml)
     @if (array_key_exists($mk, $m))<tr><td>{{ $ml }}</td><td>@if ($mk === 'layar'){{ $layar($m[$mk]) }}@elseif (is_bool($m[$mk]))<span class="{{ $m[$mk] ? 'ya' : 'tdk' }}">{{ $fmt($m[$mk]) }}</span>@else{{ $fmt($m[$mk]) }}@endif</td></tr>@endif
    @endforeach
    <tr><th colspan="2">Jawaban responden</th></tr>
    @foreach ($T['q'] as $id => [$teks, $tipe])<tr><td>{{ $teks }}</td><td><b>{{ $fmt($j[$id] ?? null) }}</b></td></tr>@endforeach
   </tbody></table>
  </div>
 @endforeach
 <div class="c"><h3>SUS (skor {{ $h->skor_sus }})</h3><table><tbody>
  @foreach ($K::SUS as $s => $teks)<tr><td>{{ $s + 1 }}. {{ $teks }}</td><td><b>{{ $h->sus[$s] ?? '–' }}</b></td></tr>@endforeach
 </tbody></table></div>
 <div class="c"><h3>Masukan akhir</h3>
  @foreach ($K::MASUKAN as $id => $teks)<div class="qa"><div class="q">{{ $teks }}</div><div class="a">{{ $fmt($h->masukan[$id] ?? null) }}</div></div>@endforeach
 </div>
</div>
@endforeach
</section>
@endif
</div>
</body>
</html>
