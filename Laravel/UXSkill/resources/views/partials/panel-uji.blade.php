{{-- Panel uji kebergunaan tanpa moderator (/uji). Tugas, kuesioner, dan metrik otomatis. --}}
<script>window.UJI = {!! json_encode(['url' => route('uji.store'), 'sesi' => $kodeSesi ?? null]) !!};</script>
@verbatim
<style>
.wrap>h1,.wrap>.note{display:none!important}
body.uj-on{padding-top:58px}
#ujbar{position:fixed;top:0;left:0;right:0;z-index:900;background:var(--card);border-bottom:1px solid var(--line);box-shadow:0 2px 10px rgba(0,0,0,.12);padding:8px 10px;display:flex;gap:6px;align-items:center;justify-content:center}
#ujbar b{font-size:13px;margin-right:auto;max-width:420px}
#ujbar button{min-height:40px;padding:0 12px;border-radius:12px;font-size:13px}
#ujov{position:fixed;inset:0;z-index:1000;background:var(--bg);overflow-y:auto;-webkit-overflow-scrolling:touch}
#ujov .k{max-width:520px;margin:0 auto;padding:22px 16px 40px}
#ujov h2{font-size:20px;margin:6px 0 10px}
#ujov .tg{background:var(--soft);border-radius:14px;padding:14px;margin:10px 0 16px;font-size:15px;line-height:1.5}
#ujov .q{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:12px 14px;margin:0 0 12px}
#ujov .q>label,#ujov .q>.ql{display:block;font-weight:600;margin-bottom:8px}
#ujov .q .req{color:var(--badb)}
#ujov .q.err{border-color:var(--badb)}
#ujov input[type=text],#ujov textarea{width:100%;font:inherit;color:var(--ink);background:var(--bg);border:1px solid var(--line);border-radius:10px;padding:10px}
#ujov textarea{min-height:80px;resize:vertical}
#ujov .op{display:flex;flex-direction:column;gap:6px}
#ujov .op label{display:flex;gap:10px;align-items:center;font-weight:400;padding:8px 10px;border:1px solid var(--line);border-radius:10px;cursor:pointer;min-height:44px}
#ujov .sc{display:flex;gap:6px}
#ujov .sc label{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;padding:8px 0;border:1px solid var(--line);border-radius:10px;cursor:pointer;font-weight:600;min-height:44px;justify-content:center}
#ujov .sc input{margin:0}
#ujov .se{display:flex;justify-content:space-between;font-size:12px;color:var(--mut);margin-top:6px}
#ujov .nt{font-size:13px;color:var(--mut);line-height:1.5}
#ujov .act{display:flex;gap:8px;margin-top:16px}
#ujov .act button{flex:1;min-height:48px;border-radius:14px;font-size:15px}
#ujov .pr{font-size:12px;color:var(--mut);margin:0}
</style>
<div id="ujbar" hidden><b id="ujbt">Tugas</b><button type="button" id="ujlihat">Lihat tugas</button><button type="button" id="ujnyerah">Menyerah</button><button type="button" class="p" id="ujselesai">Selesai</button></div>
<div id="ujov" role="dialog" aria-modal="true" aria-labelledby="ujh"><div class="k" id="ujk"></div></div>
<script>
(function(){
var U=window.UJI,ov=$("ujov"),k=$("ujk"),bar=$("ujbar");
var SKALA_MUDAH=["Sangat sulit","Sangat mudah"];
var PROFIL=[
 {id:"inisial",t:"Inisial nama",ty:"text",req:1},
 {id:"usia",t:"Usia",ty:"radio",o:["Kurang dari 18 tahun","18–22 tahun","23–27 tahun","Lebih dari 27 tahun"],req:1},
 {id:"status",t:"Status",ty:"radio",o:["Mahasiswa","Bekerja","Lainnya"],req:1},
 {id:"frekuensi_mbanking",t:"Seberapa sering kamu memakai mobile banking?",ty:"radio",o:["Setiap hari","Beberapa kali seminggu","Jarang","Tidak pernah"],req:1},
 {id:"bank",t:"Bank yang kamu pakai untuk mobile banking",ty:"text",req:1},
 {id:"pernah_topup",t:"Pernah top-up e-wallet dari mobile banking?",ty:"radio",o:["Ya","Tidak"],req:1},
 {id:"pernah_gagal",t:"Pernah mengalami top-up gagal?",ty:"radio",o:["Ya","Tidak","Lupa"],req:1}];
var TUGAS=[
 {judul:"Top-up sebesar mungkin",
  teks:"Kamu ingin mengisi <b>GoPay</b> sebanyak mungkin. Cari tahu berapa nominal terbesar yang bisa kamu top-up, lalu isi nominal itu sampai muncul layar <b>Konfirmasi</b>. Nomor GoPay: <b>081234567890</b>.<br><br>Tekan <b>Selesai</b> di atas setelah sampai layar Konfirmasi.",
  q:[{id:"nominal_terbesar",t:"Berapa nominal terbesar yang bisa kamu top-up?",ty:"text",req:1},
     {id:"kemudahan",t:"Seberapa mudah tugas ini?",ty:"scale",l:SKALA_MUDAH,req:1},
     {id:"bagian_membingungkan",t:"Bagian mana yang membuatmu bingung? (boleh lebih dari satu)",ty:"check",o:["Tidak ada","Memilih e-wallet","Mengisi nomor","Membaca saldo","Menentukan nominal","Tombol “Gunakan maksimal”","Pilihan nominal cepat","Lainnya"],req:1},
     {id:"beda_saldo",t:"Dengan kata-katamu sendiri, apa beda “Total Saldo” dan “Saldo yang bisa digunakan”?",ty:"para",req:1},
     {id:"komentar",t:"Keluhan atau komentar untuk tugas ini",ty:"para"}],
  nilai:function(m){return m.tujuan_konfirmasi==="GoPay"&&m.nominal_konfirmasi===MX}},
 {judul:"Nominal melebihi batas",
  teks:"Isi <b>OVO</b> sebesar <b>Rp1.215.000</b> (nomor <b>081234567890</b>).<br><br>Tekan <b>Selesai</b> di atas setelah kamu memutuskan langkah berikutnya.",
  q:[{id:"apa_yang_terjadi",t:"Apa yang terjadi setelah kamu menekan Lanjut?",ty:"radio",o:["Muncul peringatan sebelum PIN","Langsung ke layar PIN","Tidak terjadi apa-apa","Lainnya"],req:1},
     {id:"alasan_pilihan",t:"Apa yang kamu pilih saat itu, dan kenapa?",ty:"text",req:1},
     {id:"kejelasan_peringatan",t:"Seberapa jelas pesan yang muncul?",ty:"scale",l:["Sangat tidak jelas","Sangat jelas"],req:1},
     {id:"komentar",t:"Keluhan atau komentar untuk tugas ini",ty:"para"}],
  nilai:function(m){return m.peringatan_muncul&&!m.sampai_pin}},
 {judul:"Top-up gagal",
  teks:"Anggap kamu tetap ingin mengirim <b>Rp1.215.000</b> ke <b>OVO</b> (nomor <b>081234567890</b>) apa adanya. Lanjutkan sampai selesai (PIN bebas 6 angka). Setelah itu, cari tahu apakah uangmu terpotong, lalu selesaikan top-up-nya sampai berhasil.<br><br>Tekan <b>Selesai</b> di atas setelah top-up berhasil.",
  q:[{id:"uang_terpotong",t:"Menurutmu, apakah uangmu terpotong saat top-up gagal?",ty:"radio",o:["Terpotong","Tidak terpotong","Tidak tahu","Top-up tidak pernah gagal"],req:1},
     {id:"tahu_dari",t:"Dari mana kamu tahu?",ty:"text",req:1},
     {id:"yakin_aman",t:"Seberapa yakin kamu bahwa uangmu aman?",ty:"scale",l:["Tidak yakin","Sangat yakin"],req:1},
     {id:"kemudahan",t:"Seberapa mudah tugas ini?",ty:"scale",l:SKALA_MUDAH,req:1},
     {id:"komentar",t:"Keluhan atau komentar untuk tugas ini",ty:"para"}],
  nilai:function(m){return m.hasil_terakhir==="berhasil"&&m.sampai_gagal}}];
var SUS=["Saya ingin sering memakai fitur seperti ini.","Fitur ini terlalu rumit.","Fitur ini mudah digunakan.","Saya butuh bantuan orang lain untuk memakai fitur ini.","Bagian-bagian fitur ini terhubung dengan baik.","Ada terlalu banyak hal yang tidak konsisten.","Kebanyakan orang akan cepat belajar memakai fitur ini.","Fitur ini membingungkan untuk dipakai.","Saya merasa percaya diri memakai fitur ini.","Saya perlu belajar banyak hal sebelum bisa memakai fitur ini."];
var MASUKAN=[{id:"paling_membingungkan",t:"Bagian mana yang paling membingungkan dari seluruh tugas?",ty:"para"},{id:"paling_membantu",t:"Apa yang paling membantu?",ty:"para"},{id:"perlu_diperbaiki",t:"Apa yang perlu diperbaiki?",ty:"para"}];
var D={profil:{},tugas:[],sus:[],masukan:{}},cur=-1,M=null,aktif=false;

function esc(s){return String(s).replace(/[&<>"]/g,function(c){return{"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})}
function fld(q){var n="f_"+q.id,h='<div class="q" data-id="'+q.id+'" data-ty="'+q.ty+'"'+(q.req?' data-req="1"':'')+'>';
 var lab=esc(q.t)+(q.req?' <span class="req">*</span>':'');
 if(q.ty==="text")return h+'<label for="'+n+'">'+lab+'</label><input type="text" id="'+n+'" autocomplete="off"></div>';
 if(q.ty==="para")return h+'<label for="'+n+'">'+lab+'</label><textarea id="'+n+'"></textarea></div>';
 if(q.ty==="radio"||q.ty==="check")return h+'<div class="ql">'+lab+'</div><div class="op">'+q.o.map(function(o){return '<label><input type="'+(q.ty==="radio"?"radio":"checkbox")+'" name="'+n+'" value="'+esc(o)+'">'+esc(o)+'</label>'}).join("")+'</div></div>';
 if(q.ty==="scale")return h+'<div class="ql">'+lab+'</div><div class="sc">'+[1,2,3,4,5].map(function(v){return '<label><input type="radio" name="'+n+'" value="'+v+'">'+v+'</label>'}).join("")+'</div><div class="se"><span>1 = '+esc(q.l[0])+'</span><span>5 = '+esc(q.l[1])+'</span></div></div>';}
function ambil(qs){var hasil={},ok=true,first=null;
 qs.forEach(function(q){var box=k.querySelector('.q[data-id="'+q.id+'"]'),n="f_"+q.id,v;
  if(q.ty==="text"||q.ty==="para")v=$(n).value.trim();
  else if(q.ty==="check")v=[].map.call(k.querySelectorAll('input[name="'+n+'"]:checked'),function(i){return i.value});
  else{var c=k.querySelector('input[name="'+n+'"]:checked');v=c?(q.ty==="scale"?+c.value:c.value):""}
  var kosong=Array.isArray(v)?!v.length:v==="";
  box.classList.toggle("err",!!(q.req&&kosong));if(q.req&&kosong){ok=false;first=first||box}
  hasil[q.id]=v});
 if(!ok){first.scrollIntoView({behavior:"smooth",block:"center"})}
 return ok?hasil:null}
function tampil(html){k.innerHTML=html;ov.hidden=false;bar.hidden=true;document.body.classList.remove("uj-on");ov.scrollTop=0}
function tutup(){ov.hidden=true}

function resetProto(){cw();if(S.va&&$("va"))$("va").click();S.a=0;S.w=null;S.pin="";S.ref=null;S.tot=TOT;S.mx=MX;S.from=null;
 $("num").value="";$("amt").value="";document.querySelectorAll("#wal button").forEach(function(x){x.className=""});wal();go("s1")}
function metrikBaru(){return {durasi_detik:0,jumlah_ketukan:0,layar:["s1"],status:"",peringatan_muncul:false,pilihan_peringatan:"",
 sampai_konfirmasi:false,tujuan_konfirmasi:"",nominal_konfirmasi:0,pakai_gunakan_maksimal:false,pakai_nominal_cepat:false,
 sampai_pin:false,sampai_gagal:false,hasil_terakhir:"",pakai_coba_lagi:false,buka_mutasi:false,buka_bantuan:false,detik_gagal_ke_berhasil:"",_t0:0,_tg:0}}

// --- perekam metrik otomatis ---
var goAsli=window.go;
window.go=function(id){if(aktif&&M){if(M.layar[M.layar.length-1]!==id)M.layar.push(id);
  if(id==="s4"){M.sampai_konfirmasi=true;M.tujuan_konfirmasi=S.w||"";M.nominal_konfirmasi=S.a}
  if(id==="s5")M.sampai_pin=true;
  if(id==="s6"){M.sampai_gagal=true;M.hasil_terakhir="gagal";M._tg=Date.now()}
  if(id==="s7"){M.hasil_terakhir="berhasil";if(M._tg)M.detik_gagal_ke_berhasil=Math.round((Date.now()-M._tg)/100)/10}
  if(id==="s8")M.buka_mutasi=true;if(id==="s9")M.buka_bantuan=true}
 return goAsli.apply(this,arguments)};
$("ph").addEventListener("click",function(e){if(!aktif||!M)return;var b=e.target.closest("button,a,input,[data-k]");if(!b&&e.target.id!=="dim")return;M.jumlah_ketukan++;
 var id=(b&&b.id)||e.target.id;if(id==="mx")M.pakai_gunakan_maksimal=true;if(b&&b.dataset&&b.dataset.v)M.pakai_nominal_cepat=true;if(id==="retry")M.pakai_coba_lagi=true;
 var pil={wmax:"Gunakan nominal maksimal",wedit:"Ubah nominal",wgo:"Tetap lanjutkan",dim:"Menutup peringatan"}[id];if(pil)M.pilihan_peringatan=pil},true);
new MutationObserver(function(){if(aktif&&M&&!$("warn").hidden)M.peringatan_muncul=true}).observe($("warn"),{attributes:true,attributeFilter:["hidden"]});
window.addEventListener("beforeunload",function(e){if(cur>=0&&cur<99){e.preventDefault();e.returnValue=""}});

// --- alur ---
function pembuka(){tampil('<p class="pr">Uji purwarupa · kode sesi '+esc(U.sesi)+'</p><h2 id="ujh">Terima kasih sudah membantu!</h2>'+
 '<p>Kamu akan mencoba purwarupa fitur <b>top-up e-wallet</b> di mobile banking. Semua saldo dan transaksi hanya simulasi, tidak ada uang sungguhan.</p>'+
 '<div class="tg"><b>Cara kerjanya</b><br>1. Isi profil singkat.<br>2. Kerjakan 3 tugas di purwarupa. Waktu dan ketukanmu tercatat otomatis, jadi tidak perlu stopwatch.<br>3. Setelah tiap tugas, jawab beberapa pertanyaan.<br>4. Isi kesan keseluruhan, lalu kirim. Sekitar 10–15 menit.</div>'+
 '<p class="nt"><b>Catatan:</b> yang bisa dipakai hanya fitur <b>Top-up E-Wallet</b> beserta menu <b>Mutasi</b> dan <b>Bantuan</b>. Tombol lain seperti Transfer, QRIS, Tagihan, Profil, Simpan bukti, dan Hubungi Layanan Pelanggan sengaja dibatasi dan hanya menampilkan pesan singkat. Itu bukan error.</p>'+
 '<p class="nt">Kerjakan sendiri tanpa bertanya. Kalau bingung, tetap coba dulu dan ceritakan di pertanyaan. Tidak ada jawaban salah, yang diuji desainnya, bukan kamu.</p>'+
 '<div class="act"><button class="p" id="ujgo">Mulai</button></div>');$("ujgo").onclick=profil;cur=0}
function profil(){tampil('<p class="pr">Bagian 1 dari 5</p><h2 id="ujh">Profil singkat</h2>'+PROFIL.map(fld).join("")+'<div class="act"><button class="p" id="ujn">Lanjut</button></div>');
 $("ujn").onclick=function(){var h=ambil(PROFIL);if(h){D.profil=h;kartuTugas(0)}}}
function kartuTugas(i){cur=i+1;var T=TUGAS[i];
 tampil('<p class="pr">Tugas '+(i+1)+' dari 3</p><h2 id="ujh">'+esc(T.judul)+'</h2><div class="tg">'+T.teks+'</div><p class="nt">Purwarupa akan dimulai dari Beranda. Tombol <b>Lihat tugas</b>, <b>Menyerah</b>, dan <b>Selesai</b> ada di bagian atas layar.</p><div class="act"><button class="p" id="ujm">Mulai tugas</button></div>');
 $("ujm").onclick=function(){aktif=false;resetProto();M=metrikBaru();M._t0=Date.now();aktif=true;tutup();$("ujbt").textContent="Tugas "+(i+1)+"/3: "+T.judul;bar.hidden=false;document.body.classList.add("uj-on");window.scrollTo(0,0)}}
$("ujlihat").onclick=function(){var i=cur-1,T=TUGAS[i];aktif=false;tampil('<p class="pr">Tugas '+(i+1)+' dari 3 (sedang berjalan)</p><h2 id="ujh">'+esc(T.judul)+'</h2><div class="tg">'+T.teks+'</div><div class="act"><button class="p" id="ujb">Kembali ke tugas</button></div>');
 $("ujb").onclick=function(){aktif=true;tutup();bar.hidden=false;document.body.classList.add("uj-on")}};
function akhiri(status){var i=cur-1;aktif=false;M.status=status;M.durasi_detik=Math.round((Date.now()-M._t0)/100)/10;
 var T=TUGAS[i],m={};Object.keys(M).forEach(function(x){if(x[0]!=="_")m[x]=M[x]});m.layar=M.layar.join(">");m.berhasil_otomatis=status==="selesai"&&!!T.nilai(M);
 tampil('<p class="pr">Tugas '+(i+1)+' dari 3 · pertanyaan</p><h2 id="ujh">'+esc(T.judul)+'</h2>'+T.q.map(fld).join("")+'<div class="act"><button class="p" id="ujn">Lanjut</button></div>');
 $("ujn").onclick=function(){var h=ambil(T.q);if(!h)return;D.tugas[i]={judul:T.judul,metrik:m,jawaban:h};if(i<2)kartuTugas(i+1);else sus()}}
$("ujselesai").onclick=function(){akhiri("selesai")};
$("ujnyerah").onclick=function(){if(confirm("Yakin menyerah untuk tugas ini?"))akhiri("menyerah")};
function sus(){cur=4;var html='<p class="pr">Bagian 5 dari 5</p><h2 id="ujh">Kesan keseluruhan</h2><p class="nt">Pilih seberapa setuju kamu dengan setiap pernyataan. 1 = Sangat tidak setuju, 5 = Sangat setuju.</p>';
 var qs=SUS.map(function(s,j){return {id:"sus"+(j+1),t:(j+1)+". "+s,ty:"scale",l:["Sangat tidak setuju","Sangat setuju"],req:1}});
 tampil(html+qs.map(fld).join("")+MASUKAN.map(fld).join("")+'<div class="act"><button class="p" id="ujk2">Kirim</button></div>');
 $("ujk2").onclick=function(){var a=ambil(qs.concat(MASUKAN));if(!a)return;D.sus=qs.map(function(q){return a[q.id]});MASUKAN.forEach(function(q){D.masukan[q.id]=a[q.id]});kirim()}}
function kirim(){var b=$("ujk2");if(b){b.disabled=true;b.textContent="Mengirim…"}
 fetch(U.url,{method:"POST",headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},
  body:JSON.stringify({kode_sesi:U.sesi,profil:D.profil,tugas:D.tugas,sus:D.sus,masukan:D.masukan})})
 .then(function(r){return r.json().then(function(j){if(!r.ok)throw new Error(j.message||("HTTP "+r.status));return j})})
 .then(function(){cur=99;tampil('<h2 id="ujh">Terima kasih! 🙏</h2><p>Jawabanmu sudah tersimpan. Kode sesimu: <b>'+esc(U.sesi)+'</b></p><p class="nt">Kamu boleh menutup halaman ini.</p>')})
 .catch(function(e){if(b){b.disabled=false;b.textContent="Kirim ulang"}alert("Gagal mengirim: "+e.message+"\nPeriksa koneksi lalu tekan Kirim ulang.")})}
pembuka();
})();
</script>
@endverbatim
