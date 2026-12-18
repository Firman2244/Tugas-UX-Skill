<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title>Top-up E-Wallet (PRD + UX Skill) – Laravel</title>

<style>
:root{--bg:#eef1f5;--card:#fff;--ink:#1c2430;--mut:#667085;--line:#d0d5dd;--pri:#1d5fd1;--onpri:#fff;--soft:#e8f0fd;--warn:#fff4e0;--warnb:#d98a00;--ok:#e6f6ec;--okb:#1b8a4b;--bad:#fdeaea;--badb:#c0392b;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#10141b;--card:#1b222d;--ink:#eef1f6;--mut:#9aa4b5;--line:#364152;--pri:#6ea0f5;--onpri:#0b1220;--soft:#1f2c47;--warn:#3a2d12;--warnb:#f0b03a;--ok:#12301f;--okb:#58c985;--bad:#3a1818;--badb:#f08a7e}}
:root[data-theme="dark"]{--bg:#10141b;--card:#1b222d;--ink:#eef1f6;--mut:#9aa4b5;--line:#364152;--pri:#6ea0f5;--onpri:#0b1220;--soft:#1f2c47;--warn:#3a2d12;--warnb:#f0b03a;--ok:#12301f;--okb:#58c985;--bad:#3a1818;--badb:#f08a7e}
html{scroll-padding-top:env(safe-area-inset-top,0px)}
[hidden]{display:none!important}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.4 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
.wrap{max-width:420px;margin:0 auto;padding:12px}
h1{font-size:16px;margin:4px 0}.note{font-size:12.5px;color:var(--mut);margin:4px 0}
.sim{display:flex;gap:8px;align-items:flex-start;background:var(--card);border:1px solid var(--line);border-radius:10px;padding:8px 10px;font-size:12.5px;margin:8px 0}
.phone{background:var(--card);border:2px solid var(--line);border-radius:22px;min-height:620px;position:relative;overflow:hidden;display:flex;flex-direction:column}
.scr{flex:1;display:flex;flex-direction:column;padding:14px 16px 16px}.scr[hidden]{display:none}
.top{display:flex;align-items:center;gap:8px;margin-bottom:12px}.top b{font-size:17px}
button{font:inherit;cursor:pointer;border:1px solid var(--line);background:var(--card);color:var(--ink);border-radius:10px;padding:11px 12px;min-height:44px}
button.p{background:var(--pri);color:var(--onpri);border-color:var(--pri);font-weight:600}
button:disabled{opacity:.45;cursor:not-allowed}
.back{padding:6px 10px;min-height:36px}
.box{border:1px solid var(--line);border-radius:12px;padding:12px;margin-bottom:10px}
.soft{background:var(--soft);border-color:transparent}
.big{font-size:20px;font-weight:700}
label{font-size:13px;color:var(--mut)}
input[type=text],input[type=tel]{width:100%;font:inherit;padding:11px;border:1px solid var(--line);border-radius:10px;background:transparent;color:var(--ink);margin-top:4px}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin:8px 0}.chips button{padding:8px 12px;min-height:38px;border-radius:20px;font-size:13px}
.chips button.on{background:var(--soft);border-color:var(--pri);font-weight:600}
.sp{flex:1}.row{display:flex;justify-content:space-between;gap:8px;padding:5px 0;font-size:14px}.row span:first-child{color:var(--mut)}
.nav{display:flex;border-top:1px solid var(--line);margin:0 -16px -16px}.nav button{flex:1;border:0;border-radius:0;font-size:13px}
.menu{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;text-align:center;font-size:12px}.menu button{padding:10px 2px;font-size:12px}
.hint{font-size:12.5px;margin:6px 0}.err{color:var(--badb);font-weight:600}
.sheet{position:absolute;inset:auto 0 0 0;background:var(--card);border-top:2px solid var(--warnb);border-radius:18px 18px 0 0;padding:16px;box-shadow:0 -8px 24px rgba(0,0,0,.25);z-index:5}
.sheet[hidden]{display:none}.dim{position:absolute;inset:0;background:rgba(0,0,0,.4);z-index:4}.dim[hidden]{display:none}
.st{display:flex;gap:10px;align-items:center;border:2px solid;border-radius:12px;padding:12px;margin-bottom:10px;font-weight:700}
.st.ok{background:var(--ok);border-color:var(--okb)}.st.w{background:var(--warn);border-color:var(--warnb)}
.dots{display:flex;gap:12px;justify-content:center;margin:18px 0}.dots i{width:14px;height:14px;border-radius:50%;border:2px solid var(--pri)}.dots i.f{background:var(--pri)}
.pad{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.pad button{font-size:20px;min-height:52px}
.toast{position:absolute;left:16px;right:16px;bottom:70px;background:#222;color:#fff;border-radius:10px;padding:10px 12px;font-size:13px;z-index:9}.toast[hidden]{display:none}
.spin{width:36px;height:36px;border:4px solid var(--line);border-top-color:var(--pri);border-radius:50%;animation:r 1s linear infinite;margin:auto}@keyframes r{to{transform:rotate(360deg)}}
@media (prefers-reduced-motion:reduce){.spin{animation:none}}
.tag{font-size:11px;color:var(--mut);text-align:center;margin-top:8px}
:root{--pri2:#3b82f6}
body{background:radial-gradient(1100px 480px at 50% -10%,var(--soft),var(--bg))}
.wrap{padding:16px 12px 30px}
h1{font-size:15px;text-align:center;margin:6px 0 2px}.note{text-align:center}
.phone{border:0;border-radius:34px;min-height:668px;margin:14px 11px;box-shadow:0 0 0 9px #1b2230,0 0 0 11px var(--line),0 24px 50px rgba(10,20,40,.28)}
.sb{display:flex;justify-content:space-between;padding:12px 24px 0;font-size:12px;font-weight:600;color:var(--mut)}
.scr{padding:10px 18px 18px}.scr:not([hidden]){animation:in .22s ease}
@keyframes in{from{opacity:0;transform:translateX(10px)}}@keyframes up{from{opacity:0;transform:translateY(36px)}}@keyframes pop{from{opacity:0;transform:scale(.4)}}
.top{margin-bottom:14px}.top b{font-size:18px;letter-spacing:-.2px}
button{border-radius:14px;min-height:48px;transition:transform .12s,box-shadow .12s}
button:active:not(:disabled){transform:scale(.97)}
button:focus-visible,input:focus-visible,a:focus-visible{outline:3px solid var(--pri);outline-offset:2px}
button.p{box-shadow:0 6px 14px rgba(29,95,209,.28)}
button.back{min-width:44px;min-height:44px;border-radius:50%;padding:0;font-size:18px}
.box{border-radius:16px}.big{letter-spacing:-.3px;font-variant-numeric:tabular-nums}
.hero{background:linear-gradient(135deg,#1747a6,#2f6fe0);color:#fff;border-radius:20px;padding:18px;margin-bottom:16px;box-shadow:0 10px 22px rgba(23,71,166,.3)}
.hero label{color:rgba(255,255,255,.82)}.hero .big{font-size:28px;margin:4px 0}.hero small{color:rgba(255,255,255,.78);font-size:12px}
.menu{display:grid;grid-template-columns:repeat(4,1fr);gap:6px}.menu button{display:flex;flex-direction:column;align-items:center;gap:6px;padding:8px 2px;font-size:11.5px;line-height:1.2;border:0;background:transparent;min-height:86px}
.menu .ic{width:46px;height:46px;border-radius:14px;background:var(--soft);display:grid;place-items:center;font-size:20px}
.menu button.p{background:transparent;color:var(--ink);box-shadow:none;font-weight:600}.menu button.p .ic{background:var(--pri);box-shadow:0 6px 14px rgba(29,95,209,.3)}
.nav{margin:0 -18px -18px;padding:6px 8px 10px;gap:4px}.nav button{border:0;background:transparent;display:flex;flex-direction:column;align-items:center;gap:2px;font-size:11.5px;color:var(--mut);border-radius:12px;min-height:52px}.nav button span{font-size:18px}.nav button.on{color:var(--pri);font-weight:700;background:var(--soft)}
.amtw{display:flex;align-items:center;gap:8px;border:2px solid var(--line);border-radius:14px;padding:2px 14px;margin-top:4px}.amtw:focus-within{border-color:var(--pri)}.amtw span{font-weight:700;color:var(--mut);font-size:20px}
.amtw input{border:0;margin:0;padding:10px 0;font-size:26px;font-weight:700;outline:0;font-variant-numeric:tabular-nums}
input[type=tel]{border-radius:12px;padding:13px;font-size:16px}
.st{border-radius:16px;padding:14px;font-size:14.5px}
.st>span:first-child{flex:none;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;font-size:18px;background:var(--card);border:2px solid currentColor}
.st.ok>span:first-child{color:var(--okb)}.st.w>span:first-child{color:var(--warnb)}
.okmark{width:78px;height:78px;margin:6px auto 14px;border-radius:50%;background:var(--ok);color:var(--okb);border:3px solid var(--okb);display:grid;place-items:center;font-size:38px;font-weight:700;animation:pop .45s cubic-bezier(.2,1.4,.4,1)}
.row{padding:8px 0;border-bottom:1px dashed var(--line)}.row:last-child{border-bottom:0}
.dots i{transition:background .15s,transform .15s}.dots i.f{transform:scale(1.15)}
.pad button{border-radius:16px;background:var(--soft);border:0;font-weight:600}
.sheet{animation:up .25s ease}.toast{border-radius:999px;text-align:center;box-shadow:0 8px 20px rgba(0,0,0,.3);animation:up .2s ease}
.prog{height:5px;background:var(--line);border-radius:5px;margin:-4px 0 20px;position:relative}.prog i{display:block;height:100%;background:var(--pri);border-radius:5px;transition:width .3s}.prog small{position:absolute;right:0;top:9px;font-size:11px;color:var(--mut)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--pri2:#8bb4ff}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>

</head>
<body>
<div class="wrap">
<h1>Prototipe Top-up E-Wallet (data simulasi) · v0.6.0 Laravel</h1>
<p class="note">Alur utama: Beranda → Pilih tujuan → Input nominal → Peringatan → Konfirmasi → PIN → Gagal → Coba lagi → Berhasil.</p>
<p class="note">Untuk mencoba peringatan dan layar gagal: isi nominal di atas saldo yang bisa digunakan (mis. 1215000), tekan Lanjut, lalu pilih “Tetap lanjutkan”.</p>
<div class="phone" id="ph">
<div class="sb" aria-hidden="true"><span id="clk">09:41</span><span>5G ▮</span></div>

<section class="scr" id="s1">
<div class="top"><b>Beranda</b><span class="sp"></span><button class="back" data-t="Pengaturan ada di ikon profil (di luar alur prototipe)">Profil</button></div>
<div class="hero"><label>Total Saldo Rekening</label><div class="big" id="hTot"></div><small>Rekening Tabungan · •••• 4521</small></div>
<label>Layanan</label>
<div class="menu"><button class="p" data-go="s2"><span class="ic" aria-hidden="true">👛</span>Top-up E-Wallet</button><button data-t="Di luar alur prototipe"><span class="ic" aria-hidden="true">↗</span>Transfer</button><button data-t="Di luar alur prototipe"><span class="ic" aria-hidden="true">▦</span>QRIS</button><button data-t="Di luar alur prototipe"><span class="ic" aria-hidden="true">🧾</span>Tagihan</button></div>
<div class="sp"></div>
<div class="nav"><button class="on" aria-current="page"><span aria-hidden="true">⌂</span>Beranda</button><button data-go="s8"><span aria-hidden="true">☰</span>Mutasi</button><button data-go="s9"><span aria-hidden="true">?</span>Bantuan</button></div>
</section>

<section class="scr" id="s2" hidden>
<div class="top"><button class="back" data-go="s1">←</button><b>Pilih E-Wallet</b></div>
<label>E-wallet tujuan</label>
<div class="chips" id="wal"><?php $__currentLoopData = $eWallets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button><?php echo e($nama); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<?php if($virtualAccount): ?><button id="va" style="margin:4px 0 10px">Atau top-up via <?php echo e($virtualAccount); ?></button><?php endif; ?>
<label for="num" id="ln">Nomor e-wallet</label>
<input type="tel" id="num" value="081234567890" inputmode="numeric">
<div class="box" style="margin-top:14px"><label>Tujuan terakhir</label><p class="note" style="margin:6px 0 0">Belum ada tujuan tersimpan. Setelah top-up pertama, tujuan akan muncul di sini.</p></div>
<div class="sp"></div>
<button class="p" id="b2" disabled>Lanjut</button>
<p class="tag">Pilih e-wallet untuk mengaktifkan tombol Lanjut</p>
</section>

<section class="scr" id="s3" hidden>
<div class="top"><button class="back" data-go="s2">←</button><b id="t3">Top-up</b></div>
<div class="box"><div class="row"><span>Total Saldo</span><b id="tot"></b></div>
<div class="box soft" style="margin:8px 0 0"><label>Saldo yang bisa digunakan</label><div class="big" id="use"></div></div>
<p class="hint" style="color:var(--mut)"><b>Total Saldo</b> adalah seluruh uang di rekening. Rp<?php echo e(number_format($rekening->saldo_minimal, 0, ',', '.')); ?> harus tersisa (saldo minimal) dan ada biaya admin Rp<?php echo e(number_format($rekening->biaya_admin, 0, ',', '.')); ?>, jadi yang bisa dipakai lebih kecil. <a href="#" data-go="s9" style="color:var(--pri)">Baca aturan lengkap</a></p></div>
<label for="amt">Nominal top-up</label>
<div class="amtw"><span aria-hidden="true">Rp</span><input type="text" id="amt" inputmode="numeric" placeholder="0" aria-label="Nominal top-up dalam rupiah"></div>
<div class="hint" id="hint" aria-live="polite"></div>
<button id="mx">Gunakan maksimal</button>
<div class="chips" id="rec"></div>
<div class="sp"></div>
<button class="p" id="b3" disabled>Lanjut</button>
<div class="dim" id="dim" hidden></div>
<div class="sheet" id="warn" hidden role="alertdialog" aria-labelledby="wt">
<div class="st w"><span aria-hidden="true">⚠</span><span id="wt">Nominal melebihi batas</span></div>
<p id="wm" style="margin:0 0 12px"></p>
<button class="p" id="wmax" style="width:100%;margin-bottom:8px"></button>
<button id="wedit" style="width:100%">Ubah nominal</button>
<button id="wgo" style="width:100%;margin-top:8px;border-style:dashed">Tetap lanjutkan (tidak disarankan)</button>
</div>
</section>

<section class="scr" id="s4" hidden>
<div class="top"><button class="back" data-go="s3">←</button><b>Konfirmasi</b></div>
<div class="box">
<div class="row"><span>Tujuan</span><b id="cW"></b></div><div class="row"><span>Nomor</span><b id="cN"></b></div>
<div class="row"><span>Nominal</span><b id="cA"></b></div><div class="row"><span>Biaya admin</span><b>Rp<?php echo e(number_format($rekening->biaya_admin, 0, ',', '.')); ?></b></div>
<div class="row"><span>Total dipotong</span><b id="cT"></b></div><div class="row"><span>Perkiraan sisa saldo</span><b id="cS"></b></div></div>
<div class="sp"></div>
<button class="p" data-go="s5">Konfirmasi &amp; Masukkan PIN</button>
</section>

<section class="scr" id="s5" hidden>
<div class="top"><button class="back" data-go="s4">←</button><b>Masukkan PIN</b></div>
<p class="note" style="text-align:center">Purwarupa: PIN 6 angka apa saja.</p>
<div class="dots" id="dots" aria-label="PIN"></div><div class="sp"></div>
<div class="pad" id="pad"></div>
</section>

<section class="scr" id="s6" hidden>
<div class="top"><b>Top-up Gagal</b></div>
<div class="st ok" role="status"><span aria-hidden="true">✓</span><span>Status dana: uang Anda tidak terpotong</span></div>
<div class="box"><label>Penyebab</label><p id="fWhy" style="margin:4px 0 0">Nominal yang Anda isi melebihi saldo yang bisa digunakan (setelah saldo minimal dan biaya admin), sehingga top-up tidak dapat diproses.</p></div>
<div class="box soft"><label>Nominal maksimal yang diperbolehkan</label><div class="big" id="fMax"></div></div>
<p class="hint" style="color:var(--mut)"><b>Langkah berikutnya:</b> coba lagi dengan nominal maksimal. Jika saldo sempat terpotong, dana kembali otomatis paling lama 1×24 jam (contoh; mengikuti kebijakan bank).</p>
<div class="sp"></div>
<button class="p" id="retry" style="margin-bottom:8px"></button>
<div style="display:flex;gap:8px"><button style="flex:1" data-go="s8">Cek Mutasi</button><button style="flex:1" data-go="s9">Hubungi CS</button></div>
</section>

<section class="scr" id="s7" hidden>
<div class="top"><b>Top-up Berhasil</b></div>
<div class="okmark" aria-hidden="true">✓</div>
<div class="st ok" role="status"><span aria-hidden="true">✓</span><span>Top-up berhasil</span></div>
<div class="box"><div class="row"><span>Tujuan</span><b id="rW"></b></div><div class="row"><span>Nominal</span><b id="rA"></b></div><div class="row"><span>Sisa saldo</span><b id="rS"></b></div><div class="row"><span>No. referensi</span><b id="rRef">-</b></div></div>
<div class="sp"></div>
<button style="margin-bottom:8px" data-t="Bukti disimpan (simulasi)">Simpan bukti</button>
<button class="p" id="done">Selesai</button>
</section>

<section class="scr" id="s8" hidden>
<div class="top"><button class="back" data-back>←</button><b>Mutasi</b></div>
<div id="mut"></div>
</section>

<section class="scr" id="s9" hidden>
<div class="top"><button class="back" data-back>←</button><b>Pusat Bantuan</b></div>
<div class="box"><b>Aturan Saldo Minimum &amp; Biaya Admin</b><p class="hint" style="color:var(--mut)">Sebagian saldo harus tetap tersisa di rekening (saldo minimal, contoh Rp<?php echo e(number_format($rekening->saldo_minimal, 0, ',', '.')); ?>). Setiap top-up dikenai biaya admin (contoh Rp<?php echo e(number_format($rekening->biaya_admin, 0, ',', '.')); ?>). Karena itu nominal yang bisa dipakai lebih kecil dari Total Saldo: Total Saldo − saldo minimal − biaya admin. Nilai ini contoh dan mengikuti ketentuan bank.</p></div>
<button data-t="Menghubungi Layanan Pelanggan (simulasi, di luar alur prototipe)">Hubungi Layanan Pelanggan</button>
</section>

<section class="scr" id="s0" hidden><div class="sp"></div><div class="spin" role="status" aria-label="Memproses"></div><p class="note" style="text-align:center;margin-top:14px">Memproses top-up…</p><div class="sp"></div></section>
<div class="toast" id="toast" hidden></div>
</div>
<p class="tag">Data dan angka hanya ilustrasi; aturan saldo sebenarnya ditetapkan bank.</p>
</div>
<script>
window.APP = <?php echo json_encode(['total' => $rekening->total_saldo, 'maks' => $saldoBisaDigunakan, 'admin' => $rekening->biaya_admin, 'va' => $virtualAccount, 'urlTopup' => route('topup.store'), 'urlRiwayat' => route('topup.riwayat')]); ?>;
</script>

<script>
var TOT=APP.total,MX=APP.maks,ADM=APP.admin,S={w:null,a:0,tot:TOT,mx:MX,pin:"",hist:[]},$=function(i){return document.getElementById(i)};
function rp(n){return "Rp"+n.toLocaleString("id-ID")}
function go(id){var c=document.querySelector(".scr:not([hidden])");if(c&&(id==="s8"||id==="s9"))S.from=c.id;document.querySelectorAll(".scr").forEach(function(e){e.hidden=e.id!==id});
 if(id==="s8")mutasi();if(id==="s1")$("hTot").textContent=rp(S.tot);
 if(id==="s3"){$("t3").textContent="Top-up "+S.w;$("tot").textContent=rp(S.tot);$("use").textContent=rp(S.mx);
  var r=[50000,100000,500000,1000000].filter(function(v){return v<=S.mx});$("rec").innerHTML=r.map(function(v){return '<button data-v="'+v+'">'+rp(v)+'</button>'}).join("");$("amt").value=S.a?S.a.toLocaleString("id-ID"):"";chk()}
 if(id==="s4"){$("cW").textContent=S.w;$("cN").textContent=$("num").value;$("cA").textContent=rp(S.a);$("cT").textContent=rp(S.a+ADM);$("cS").textContent=S.a>S.mx?"Saldo tidak mencukupi":rp(S.tot-S.a-ADM)}
 if(id==="s5"){S.pin="";dots()}
 if(id==="s6"){$("fMax").textContent=rp(S.mx);$("retry").textContent="Coba lagi dengan nominal maksimal ("+rp(S.mx)+")"}
 if(id==="s7"){$("rW").textContent=S.w;$("rA").textContent=rp(S.a);$("rS").textContent=rp(S.tot-S.a-ADM);$("rRef").textContent=S.ref||"-"}}
function mutRow(h){return '<div class="box"><div class="row"><b>Top-up '+h.w+'</b><b>'+rp(h.a)+'</b></div><div class="st '+(h.ok?"ok":"w")+'" style="margin:6px 0 0;font-weight:600"><span aria-hidden="true">'+(h.ok?"✓":"!")+'</span><span>'+(h.ok?"Berhasil":"Gagal, dana tidak terpotong")+'</span></div></div>'}
function mutasi(){var m=$("mut");m.innerHTML='<p class="note" style="text-align:center;margin-top:40px">Memuat riwayat…</p>';
 fetch(APP.urlRiwayat,{headers:{"Accept":"application/json"}}).then(function(r){if(!r.ok)throw new Error(r.status);return r.json()}).then(function(list){
  var all=S.hist.concat(list.map(function(t){return {w:t.tujuan,a:t.nominal,ok:t.status==="berhasil"}}));
  m.innerHTML=all.length?all.map(mutRow).join(""):'<p class="note" style="text-align:center;margin-top:40px">Belum ada transaksi top-up.<br>Transaksi yang dibuat di purwarupa muncul di sini.</p>'})
 .catch(function(){m.innerHTML='<p class="note" style="text-align:center;margin-top:40px">Riwayat tidak dapat dimuat. Coba lagi.</p>'})}
function toast(m){var t=$("toast");t.textContent=m;t.hidden=false;clearTimeout(toast.h);toast.h=setTimeout(function(){t.hidden=true},2200)}
function setAmt(v){S.a=v;$("amt").value=v?v.toLocaleString("id-ID"):"";chk()}
function chk(){var v=S.a,h=$("hint");$("b3").disabled=!v;
 if(v>S.mx){h.innerHTML='<span class="err">Melebihi saldo yang bisa digunakan. Maksimal '+rp(S.mx)+'.</span>'}else if(v){h.textContent="Nominal dapat diproses."}else{h.textContent="Isi nominal atau pilih di bawah."}
 document.querySelectorAll("#rec button").forEach(function(b){b.className=+b.dataset.v===v?"on":""})}
function dots(){$("dots").innerHTML=[0,1,2,3,4,5].map(function(i){return '<i class="'+(i<S.pin.length?"f":"")+'"></i>'}).join("")}
function proc(){go("s0");var t0=Date.now();
 fetch(APP.urlTopup,{method:"POST",headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},
  body:JSON.stringify({tujuan:S.w,nomor_tujuan:$("num").value.replace(/\D/g,""),nominal:S.a,pin:S.pin})})
 .then(function(r){return r.json().then(function(j){if(!r.ok)throw new Error(j.message||"Gagal memproses");return j})})
 .then(function(j){setTimeout(function(){
   if(j.status==="gagal"){S.mx=j.saldo_bisa_digunakan;go("s6")}else{S.ref=j.no_referensi;go("s7")}},Math.max(0,1300-(Date.now()-t0)))})
 .catch(function(e){go("s4");toast("Top-up tidak terkirim: "+e.message)})}
function wal(){var b=document.querySelector("#wal .on");$("b2").disabled=!((b||S.va)&&$("num").value.replace(/\D/g,"").length>=8)}
document.addEventListener("click",function(e){var b=e.target.closest("[data-go],[data-t],[data-v],[data-back],#wal button");if(!b)return;if(b.tagName==="A")e.preventDefault();
 if(b.dataset.t)return toast(b.dataset.t);
 if(b.dataset.back!==undefined)return go(S.from||"s1");
 if(b.dataset.v)return setAmt(+b.dataset.v);
 if(b.parentNode.id==="wal"){document.querySelectorAll("#wal button").forEach(function(x){x.className=""});b.className="on";S.w=b.textContent;return wal()}
 go(b.dataset.go)});
$("num").addEventListener("input",wal);
if($("va"))$("va").onclick=function(){S.va=!S.va;document.querySelectorAll("#wal button").forEach(function(x){x.className=""});$("wal").hidden=S.va;S.w=S.va?APP.va:null;this.textContent=S.va?"Kembali ke e-wallet":"Atau top-up via "+APP.va;$("ln").textContent=S.va?"Nomor Virtual Account":"Nomor e-wallet";wal()};
$("amt").addEventListener("input",function(){setAmt(parseInt(this.value.replace(/\D/g,""),10)||0)});
$("mx").onclick=function(){setAmt(S.mx)};
$("b2").onclick=function(){go("s3")};
$("b3").onclick=function(){if(S.a>S.mx){$("wm").innerHTML="Anda mengisi <b>"+rp(S.a)+"</b>, sedangkan saldo yang bisa digunakan <b>"+rp(S.mx)+"</b>. Layar PIN belum dibuka.";$("wmax").textContent="Gunakan nominal maksimal ("+rp(S.mx)+")";$("warn").hidden=false;$("dim").hidden=false}else go("s4")};
function cw(){$("warn").hidden=true;$("dim").hidden=true}
$("wedit").onclick=function(){cw();$("amt").focus()};$("wgo").onclick=function(){cw();go("s4")};$("dim").onclick=cw;
$("wmax").onclick=function(){cw();setAmt(S.mx)};
$("pad").innerHTML=["1","2","3","4","5","6","7","8","9","","0","⌫"].map(function(k){return k?'<button data-k="'+k+'">'+k+'</button>':"<span></span>"}).join("");
$("pad").onclick=function(e){var k=e.target.dataset.k;if(!k)return;if(k==="⌫")S.pin=S.pin.slice(0,-1);else if(S.pin.length<6)S.pin+=k;dots();if(S.pin.length===6)setTimeout(proc,200)};
$("retry").onclick=function(){S.a=S.mx;go("s4")};
$("done").onclick=function(){S.tot=TOT;S.mx=MX;S.a=0;S.ref=null;$("amt").value="";go("s1")};
var PG={s2:1,s3:2,s4:3,s5:4};Object.keys(PG).forEach(function(k){var t=document.querySelector("#"+k+" .top"),p=document.createElement("div");p.className="prog";p.setAttribute("role","img");p.setAttribute("aria-label","Langkah "+PG[k]+" dari 4");p.innerHTML='<i style="width:'+PG[k]*25+'%"></i><small>Langkah '+PG[k]+' dari 4</small>';t.after(p)});
function clk(){var d=new Date();$("clk").textContent=("0"+d.getHours()).slice(-2)+":"+("0"+d.getMinutes()).slice(-2)}clk();setInterval(clk,30000);
if(/[?&]uji/.test(location.search)){document.querySelectorAll(".wrap>.note").forEach(function(n){n.hidden=true})}
if(/[?&]gagal/.test(location.search)){S.w="GoPay";S.a=1215000;S.hist.unshift({w:"GoPay",a:1215000,ok:0});go("s6")}else go("s1");
</script>

</body>
</html>
<?php /**PATH D:\laragon\www\UXSkill\resources\views/topup.blade.php ENDPATH**/ ?>