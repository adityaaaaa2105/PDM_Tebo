/* ===== DATA: ganti sesuai kondisi sebenarnya ===== */
const WA="6280000000000"; // ganti nomor WA sekretariat (format 62...)
const MJ=[["Majelis Tarjih dan Tajdid","Kajian keagamaan, fatwa, dan pembinaan ibadah."],["Majelis Tabligh","Dakwah, kajian rutin, dan pembinaan mubaligh."],["Majelis Pendidikan Dasar, Menengah, dan Nonformal","Pembinaan sekolah dan madrasah Muhammadiyah."],["Majelis Pembinaan Kesehatan Umum","Klinik, layanan kesehatan, dan edukasi masyarakat."],["Majelis Pemberdayaan Masyarakat","Pendampingan petani, nelayan, dan komunitas."],["Majelis Ekonomi dan Kewirausahaan","Koperasi, UMKM, dan usaha jamaah."],["Majelis Wakaf dan Kehartabendaan","Tanah wakaf, sertifikasi, dan aset persyarikatan."],["Majelis Pustaka, Informasi, dan Digitalisasi","Media, publikasi, dan data organisasi."],["Majelis Pembinaan Kader dan SDI","Perkaderan dan pengembangan sumber daya insani."],["Lembaga Amil Zakat Infak dan Sedekah","Penghimpunan dan penyaluran zakat, infak, sedekah."],["Lembaga Penanggulangan Bencana","Tanggap darurat dan mitigasi bencana."],["Lembaga Pengembangan Cabang dan Ranting","Penguatan struktur dan pembinaan AUM."]];
const OT={"Aisyiyah":"Gerakan perempuan Muhammadiyah di bidang dakwah, sosial, dan pendidikan.","Pemuda Muhammadiyah":"Kader pemuda dalam dakwah, kepemimpinan, dan kewirausahaan.","Nasyiatul Aisyiyah":"Kader putri muda: keluarga, anak, dan perempuan berkemajuan.","Ikatan Pelajar Muhammadiyah":"Wadah pelajar tingkat menengah.","Ikatan Mahasiswa Muhammadiyah":"Wadah mahasiswa dan intelektual muda.","Hizbul Wathan":"Kepanduan dan pembentukan karakter.","Tapak Suci":"Seni bela diri dan pembinaan akhlak."};
const AUM={"Pendidikan":[["SD/MI Muhammadiyah","Pendidikan dasar berkarakter Islami."],["SMP/MTs Muhammadiyah","Pendidikan menengah pertama."],["SMA/SMK/MA Muhammadiyah","Pendidikan menengah atas dan kejuruan."],["TK ABA","Pendidikan anak usia dini Aisyiyah."]],"Kesehatan":[["Klinik Muhammadiyah","Layanan kesehatan dasar."],["Posyandu dan layanan ibu anak","Pembinaan kesehatan keluarga."]],"Sosial":[["Panti asuhan","Pengasuhan dan pendidikan anak yatim."],["LazisMu Tebo","Zakat, infak, dan program bantuan."]],"Ekonomi":[["Koperasi dan BUMM","Usaha mikro jamaah."]]};
const BN=[["Kajian","2026-10-05","Pengajian Ahad pagi bahas keluarga sakinah","Pimpinan Daerah mengundang seluruh cabang menghadiri kajian rutin bulanan."],["Pendidikan","2026-09-28","Musyawarah guru sekolah Muhammadiyah se-Tebo","Guru berbagi praktik mengajar dan merumuskan program mutu semester ini."],["Sosial","2026-09-20","Bantuan untuk warga terdampak banjir","LazisMu dan tim bencana menyalurkan logistik ke desa terdampak."],["Organisasi","2026-09-12","Rapat kerja daerah menyusun program tahunan","Majelis dan lembaga memaparkan rencana kerja dan anggaran."],["Kesehatan","2026-09-02","Cek kesehatan gratis di masjid cabang","Layanan tekanan darah, gula darah, dan konsultasi dokter."]];
/* ================================================= */
const $=s=>document.querySelector(s),E=(t,h,c)=>{const e=document.createElement(t);e.innerHTML=h;if(c)e.className=c;return e};
const ray=()=>{let s="";for(let i=0;i<12;i++){const a=i*30*Math.PI/180;s+=`<line x1="${Math.sin(a)*24}" y1="${-Math.cos(a)*24}" x2="${Math.sin(a)*44}" y2="${-Math.cos(a)*44}"/>`}return s};

$("#r2").innerHTML=[...Array(12)].map((_,i)=>{const a=i*Math.PI/6;return `<line x1="${Math.sin(a)*58}" y1="${-Math.cos(a)*58}" x2="${Math.sin(a)*92}" y2="${-Math.cos(a)*92}"/>`}).join("");
MJ.forEach(m=>$("#mj").append(E("div",`<h3>${m[0]}</h3><p>${m[1]}</p>`,"card")));
function tabs(box,keys,cb){box.innerHTML="";keys.forEach((k,i)=>{const b=E("button",k,"tab");b.setAttribute("aria-pressed",i==0);b.onclick=()=>{box.querySelectorAll(".tab").forEach(x=>x.setAttribute("aria-pressed",x==b));cb(k)};box.append(b)});cb(keys[0])}
const otShow=document.createElement("div");otShow.className="card";otShow.style.marginTop="14px";$("#ot").after(otShow);
tabs($("#ot"),Object.keys(OT),k=>otShow.innerHTML=`<h3>${k}</h3><p>${OT[k]}</p>`);
tabs($("#at"),Object.keys(AUM),k=>{$("#ag").innerHTML="";AUM[k].forEach(a=>$("#ag").append(E("div",`<h3>${a[0]}</h3><p>${a[1]}</p>`,"card")))});
const fmt=d=>new Date(d).toLocaleDateString("id-ID",{day:"numeric",month:"long",year:"numeric"});
const cats=["Semua",...new Set(BN.map(b=>b[0]))];$("#ct").innerHTML=cats.map(c=>`<option>${c}</option>`).join("");
function bn(){const q=$("#q").value.toLowerCase(),c=$("#ct").value;const r=BN.filter(b=>(c=="Semua"||b[0]==c)&&(b[2]+b[3]).toLowerCase().includes(q));
$("#bn").innerHTML="";r.forEach(b=>$("#bn").append(E("div",`<span class="tag">${b[0]}</span><h3>${b[2]}</h3><p>${b[3]}</p><p style="margin-top:8px;font-size:12px">${fmt(b[1])}</p>`,"card")));$("#em").hidden=r.length>0}
$("#q").oninput=bn;$("#ct").onchange=bn;bn();
$("#fm").onsubmit=e=>{e.preventDefault();const t=`Assalamu'alaikum. Saya ${$("#fn").value}. Keperluan: ${$("#fk").value}. ${$("#fp").value}`;window.open(`https://wa.me/${WA}?text=${encodeURIComponent(t)}`,"_blank")};
const QK={profil:"Visi, misi, dan sejarah singkat persyarikatan.",pimpinan:"Susunan Pimpinan Daerah periode berjalan.",majelis:"Majelis, lembaga, dan organisasi otonom.",aum:"Sekolah, kesehatan, dan layanan sosial.",berita:"Kabar dan kajian terbaru.",agenda:"Jadwal kegiatan terdekat.",unduh:"Formulir dan pedoman.",kontak:"Kirim pesan ke sekretariat.",sistem:"Kelola data organisasi, kegiatan, dan administrasi."};
document.querySelectorAll("main>section").forEach(s=>s.dataset.pg=s.id);
document.querySelectorAll("#nv li:not(:first-child) a").forEach(a=>{const k=a.getAttribute("href").slice(1),c=E("a",`<h3>${a.textContent}</h3><p>${QK[k]||""}</p>`,"card");c.href="#"+k;$("#qk").append(c)});
function route(){let h=location.hash.slice(1)||"beranda";if(h!=="beranda"&&!document.querySelector(`main>section#${h}`))h="beranda";
document.querySelectorAll("main>[data-pg]").forEach(e=>e.classList.toggle("on",e.dataset.pg===h));
document.querySelectorAll("#nv a").forEach(a=>a.getAttribute("href")==="#"+h?a.setAttribute("aria-current","page"):a.removeAttribute("aria-current"));
document.querySelectorAll("main>.on .card,main>.on .ag").forEach((e,i)=>e.style.animationDelay=Math.min(i,14)*55+"ms");scrollTo(0,0);document.title=(h==="beranda"?"":h.charAt(0).toUpperCase()+h.slice(1)+" | ")+"PDM Tebo"}
addEventListener("hashchange",route);route();
$("#mb").onclick=()=>$("#nv").classList.toggle("open");$("#nv").onclick=()=>$("#nv").classList.remove("open");
$("#th").onclick=()=>{const r=document.documentElement,d=(r.dataset.theme||(matchMedia("(prefers-color-scheme:dark)").matches?"dark":"light"))=="dark";r.dataset.theme=d?"light":"dark"};

/* ===== SISTEM INFORMASI (prototipe: data disimpan di localStorage) ===== */
const K="pdmtebo_db_v1",USER={u:"admin",p:"pdm2026"};
const esc=s=>String(s??"").replace(/[&<>"]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));
const sum=(a,f)=>a.reduce((s,r)=>s+(+r[f]||0),0);
const SEED={
pimpinan:[["Nama Ketua","Ketua"],["Nama Wakil","Wakil Ketua"],["Nama Wakil","Wakil Ketua"],["Nama Sekretaris","Sekretaris"],["Nama Wakil","Wakil Sekretaris"],["Nama Bendahara","Bendahara"]].map(a=>({nama:a[0],jabatan:a[1]})),
cabang:[{nama:"Cabang Contoh A",kecamatan:"Kecamatan A",ketua:"Nama Ketua",ranting:5,anggota:120},{nama:"Cabang Contoh B",kecamatan:"Kecamatan B",ketua:"Nama Ketua",ranting:4,anggota:95},{nama:"Cabang Contoh C",kecamatan:"Kecamatan C",ketua:"Nama Ketua",ranting:3,anggota:70}],
kegiatan:[{judul:"Pengajian Ahad Pagi",tanggal:"2026-11-15",lokasi:"Masjid [nama]",penyelenggara:"Majelis Tabligh",status:"Rencana"},{judul:"Milad Muhammadiyah ke-114",tanggal:"2026-11-18",lokasi:"Aula [nama]",penyelenggara:"Pimpinan Daerah",status:"Rencana"},{judul:"Musyawarah Cabang",tanggal:"2026-11-29",lokasi:"[Lokasi]",penyelenggara:"Pimpinan Daerah",status:"Rencana"},{judul:"Baitul Arqam kader",tanggal:"2026-12-06",lokasi:"[Lokasi]",penyelenggara:"Majelis Pembinaan Kader dan SDI",status:"Rencana"}],
surat:[{jenis:"Masuk",nomor:"001/MSK/XI/2026",tanggal:"2026-11-02",perihal:"Undangan rapat koordinasi",pihak:"PWM Jambi",status:"Diproses"},{jenis:"Keluar",nomor:"002/KLR/XI/2026",tanggal:"2026-11-05",perihal:"Pemberitahuan musyawarah cabang",pihak:"Seluruh Cabang",status:"Selesai"}]};
const MOD={dashboard:{t:"Dashboard"},
pimpinan:{t:"Pimpinan",f:[["nama","Nama"],["jabatan","Jabatan",["Ketua","Wakil Ketua","Sekretaris","Wakil Sekretaris","Bendahara","Anggota"]]]},
cabang:{t:"Cabang",f:[["nama","Nama cabang"],["kecamatan","Kecamatan"],["ketua","Ketua"],["ranting","Jumlah ranting","number"],["anggota","Jumlah anggota","number"]]},
kegiatan:{t:"Kegiatan",f:[["judul","Judul"],["tanggal","Tanggal","date"],["lokasi","Lokasi"],["penyelenggara","Penyelenggara",["Pimpinan Daerah",...MJ.map(m=>m[0])]],["status","Status",["Rencana","Berlangsung","Selesai"]]]},
surat:{t:"Surat",f:[["jenis","Jenis",["Masuk","Keluar"]],["nomor","Nomor surat"],["tanggal","Tanggal","date"],["perihal","Perihal"],["pihak","Asal/tujuan"],["status","Status",["Diproses","Selesai"]]]}};
let DB,AUTH=false;
try{DB=JSON.parse(localStorage.getItem(K))}catch(e){}
if(!DB)DB=JSON.parse(JSON.stringify(SEED));
try{AUTH=sessionStorage.getItem("pdm_auth")==="1"}catch(e){}
function save(){try{localStorage.setItem(K,JSON.stringify(DB))}catch(e){}renderPub()}
function renderPub(){
$("#st").innerHTML=[["Cabang",DB.cabang.length],["Ranting",sum(DB.cabang,"ranting")],["Anggota",sum(DB.cabang,"anggota")],["Kegiatan",DB.kegiatan.length]].map(s=>`<div><b>${s[1]}</b><span>${s[0]}</span></div>`).join("");
$("#pp").innerHTML=DB.pimpinan.map(p=>`<div class="card"><div class="av">${esc((String(p.nama).replace(/[^A-Za-z]/g,"")[0]||"P").toUpperCase())}</div><b>${esc(p.nama)}</b><br><span style="color:var(--mu);font-size:14px">${esc(p.jabatan)}</span></div>`).join("");
$("#ad").innerHTML=[...DB.kegiatan].sort((a,b)=>a.tanggal.localeCompare(b.tanggal)).map(a=>{const d=new Date(a.tanggal);return `<div class="ag"><div class="dt">${d.getDate()}<small>${d.toLocaleDateString("id-ID",{month:"short"})}</small></div><div><b>${esc(a.judul)}</b> <span class="bd">${esc(a.status)}</span><br><span style="color:var(--mu);font-size:14px">${esc(a.lokasi)} · ${esc(a.penyelenggara)}</span></div></div>`}).join("")}
function dash(){const t=new Date().toISOString().slice(0,10);
const nx=DB.kegiatan.filter(r=>r.tanggal>=t&&r.status!=="Selesai").sort((a,b)=>a.tanggal.localeCompare(b.tanggal)).slice(0,4);
$("#mv").innerHTML=`<div class="dsh">${[["Cabang",DB.cabang.length],["Ranting",sum(DB.cabang,"ranting")],["Anggota",sum(DB.cabang,"anggota")],["Kegiatan",DB.kegiatan.length],["Surat diproses",DB.surat.filter(r=>r.status==="Diproses").length]].map(x=>`<div class="card"><b>${x[1]}</b><p>${x[0]}</p></div>`).join("")}</div><div class="g2"><div class="card"><h3>Kegiatan mendatang</h3>${nx.map(r=>`<p>${fmt(r.tanggal)} · ${esc(r.judul)}</p>`).join("")||"<p>Belum ada.</p>"}</div><div class="card"><h3>Surat terbaru</h3>${DB.surat.slice(-4).reverse().map(r=>`<p>${esc(r.nomor)} · ${esc(r.perihal)} <span class="bd">${esc(r.status)}</span></p>`).join("")||"<p>Belum ada.</p>"}</div></div><p style="margin-top:16px"><button class="btn o" id="rs">Reset data demo</button></p><p class="note">Data tersimpan di browser ini (localStorage) sebagai prototipe. Untuk dipakai bersama, hubungkan ke basis data di server.</p>`;
$("#rs").onclick=function(){if(this.dataset.s){DB=JSON.parse(JSON.stringify(SEED));save();dash()}else{this.dataset.s=1;this.textContent="Yakin reset?"}}}
function show(k){if(k==="dashboard")return dash();const m=MOD[k];
$("#mv").innerHTML=`<div class="tb"><input id="sq" type="search" placeholder="Cari ${m.t.toLowerCase()}..." aria-label="Cari"><button class="btn" id="ab">+ Tambah</button></div><div style="overflow-x:auto"><table><thead><tr>${m.f.map(f=>`<th>${f[1]}</th>`).join("")}<th></th></tr></thead><tbody id="tr"></tbody></table></div>`;
$("#sq").oninput=()=>rows(k);$("#ab").onclick=()=>edit(k);rows(k)}
function rows(k){const m=MOD[k],q=$("#sq").value.toLowerCase();
$("#tr").innerHTML=DB[k].map((r,i)=>[r,i]).filter(([r])=>Object.values(r).join(" ").toLowerCase().includes(q)).map(([r,i])=>`<tr>${m.f.map(f=>`<td>${esc(r[f[0]])}</td>`).join("")}<td class="ac"><button data-e="${i}">Ubah</button><button data-d="${i}">Hapus</button></td></tr>`).join("")||`<tr><td colspan="9">Belum ada data.</td></tr>`;
$("#tr").querySelectorAll("[data-e]").forEach(b=>b.onclick=()=>edit(k,+b.dataset.e));
$("#tr").querySelectorAll("[data-d]").forEach(b=>b.onclick=()=>{if(b.dataset.s){DB[k].splice(+b.dataset.d,1);save();rows(k)}else{b.dataset.s=1;b.textContent="Yakin?"}})}
function edit(k,i){const m=MOD[k],r=i==null?{}:DB[k][i];
$("#df").innerHTML=`<h3>${i==null?"Tambah":"Ubah"} ${m.t.toLowerCase()}</h3>`+m.f.map(([n,l,o])=>`<label>${l}`+(Array.isArray(o)?`<select name="${n}">${o.map(x=>`<option${x==r[n]?" selected":""}>${esc(x)}</option>`).join("")}</select>`:`<input name="${n}" type="${o||"text"}" value="${esc(r[n])}" required>`)+`</label>`).join("")+`<div style="display:flex;gap:8px;justify-content:flex-end"><button type="button" class="btn o" id="cx">Batal</button><button class="btn">Simpan</button></div>`;
$("#cx").onclick=()=>$("#dg").close();
$("#df").onsubmit=e=>{e.preventDefault();const d=Object.fromEntries(new FormData(e.target));m.f.forEach(f=>{if(f[2]==="number")d[f[0]]=+d[f[0]]||0});i==null?DB[k].push(d):DB[k][i]=d;save();$("#dg").close();show(k)};
$("#dg").showModal()}
function gate(){$("#lg").hidden=AUTH;$("#app").hidden=!AUTH;if(AUTH&&!$("#mt").children.length){const KS=Object.keys(MOD);tabs($("#mt"),KS.map(k=>MOD[k].t),t=>show(KS.find(k=>MOD[k].t===t)))}}
$("#lf").onsubmit=e=>{e.preventDefault();if($("#lu").value===USER.u&&$("#lpw").value===USER.p){AUTH=true;try{sessionStorage.setItem("pdm_auth","1")}catch(x){}$("#le").hidden=true;gate()}else $("#le").hidden=false};
$("#lo").onclick=()=>{AUTH=false;try{sessionStorage.removeItem("pdm_auth")}catch(x){}$("#mt").innerHTML="";gate()};
renderPub();gate();
