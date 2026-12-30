/* ===== 3. NAVIGASI ===== */
const NAV={dashboard:['Dashboard','▦'],profil:['Profil Desa','⌂'],data:['Data Pembangunan','☰'],tambah:['Tambah / Edit','＋'],dokumentasi:['Dokumentasi','▣'],laporan:['Laporan','▤'],publik:['Informasi Publik','◎']};
function go(r){location.hash=r;$('#side').classList.remove('open')}
function render(){let r=location.hash.slice(1);if(!NAV[r])r='dashboard';if(!admin&&r!=='profil')r='publik';
 if(edit&&!byId(edit))edit=null;
 const keys=admin?Object.keys(NAV):['publik','profil'];
 $('#side').innerHTML=`<div class="brand">PANTAS BAGINDA<small>Sistem Monitoring Pembangunan Desa</small></div><div style="height:14px"></div>`+keys.map(k=>`<a class="${k===r?'on':''}" onclick="go('${k}')">${NAV[k][1]}&nbsp; ${NAV[k][0]}</a>`).join('')+`<div class="sp"></div>`+(admin?`<a onclick="logout()">⎋ Keluar</a>`:`<a onclick="loginM()">🔒 Masuk Admin</a>`);
 $('#ttl').textContent=NAV[r][0];$('#who').textContent=admin?'Admin Desa':'Masyarakat';
 $('#view').innerHTML=V[r]();if(r==='data')listData();if(r==='laporan')listLap();if(r==='publik')listPub();
 if(loadErr&&r!=='profil')$('#view').insertAdjacentHTML('afterbegin',`<div class="card" style="border-color:#dc2626;margin-bottom:14px"><h3>Tidak dapat memuat data</h3><p style="margin:0">${esc(loadErr)}</p></div>`);
 window.scrollTo(0,0)}


function loginM(){openM(`<h3>Masuk Admin Desa</h3><input id="lu" placeholder="Username" autocomplete="username" style="margin-bottom:8px"><input type="password" id="pw" placeholder="Kata sandi" autocomplete="current-password" onkeydown="if(event.key===\'Enter\')login()"><div class="row" style="margin-top:12px"><button class="btn p" onclick="login()">Masuk</button><button class="btn" onclick="closeM()">Batal</button></div>`)}
async function login(){try{const j=await Api.json('auth.php?aksi=login','POST',{username:$('#lu').value.trim(),password:$('#pw').value});
 if(!j.token)throw new Error('Server tidak mengirim token. Perbarui file backend.');Token.set(j.token);await reload();
 if(!admin)throw new Error('Token ditolak server. Periksa penerusan header Authorization.');
 closeM();go('dashboard');render();toast('Berhasil masuk sebagai Admin')}catch(e){toast(e.message)}}
async function logout(){let gagal=false;try{await Api.json('auth.php?aksi=logout','POST',{})}catch(e){gagal=true}
 Token.set('');edit=null;try{await reload()}catch(e){}go('publik');render();toast(gagal?'Keluar di perangkat ini; server tidak dapat dihubungi':'Anda telah keluar')}

/* ===== INISIALISASI ===== */
window.addEventListener('hashchange',render);
if(location.hash==='#profil')render(); /* halaman statis tampil tanpa menunggu server */
reload().then(render,render);
