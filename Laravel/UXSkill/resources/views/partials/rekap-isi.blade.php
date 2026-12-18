@if ($r['tipe'] === 'hitung')
 @forelse ($r['isi'] as $label => $jml)
  <div class="bar"><span>{{ $label }}</span><i style="width:{{ $n ? round($jml / $n * 50) : 0 }}%"></i><em>{{ $jml }} ({{ $n ? round($jml / $n * 100) : 0 }}%)</em></div>
 @empty <span class="mut">Belum ada jawaban.</span> @endforelse
@elseif ($r['tipe'] === 'skala')
 <p style="margin:0 0 6px">Rata-rata: <b>{{ $r['rata'] ?? '–' }}</b> dari 5</p>
 @foreach ($r['isi'] as $nilai => $jml)
  <div class="bar"><span>{{ $nilai }}</span><i style="width:{{ $n ? round($jml / $n * 50) : 0 }}%"></i><em>{{ $jml }}</em></div>
 @endforeach
@else
 @if (count($r['isi']))
  <ul class="ls">@foreach ($r['isi'] as [$siapa, $isi])<li><b>{{ $siapa }}:</b> {{ is_array($isi) ? implode(', ', $isi) : $isi }}</li>@endforeach</ul>
 @else <span class="mut">Tidak ada jawaban.</span> @endif
@endif
