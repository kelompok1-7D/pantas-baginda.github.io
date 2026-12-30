/* LAPISAN API & STATE. Data dibaca/ditulis lewat API eksternal (alamatnya di js/config.js). */
const API_BASE=String((window.PANTAS_CONFIG||{}).API_BASE_URL||'').trim().replace(/\/+$/,'');
/* Token sesi admin: berlaku per tab, hilang saat tab ditutup */
const Token={k:'pantas_token:'+API_BASE,mem:'',
 get(){try{return sessionStorage.getItem(this.k)||this.mem}catch(e){return this.mem}},
 set(v){this.mem=v;try{v?sessionStorage.setItem(this.k,v):sessionStorage.removeItem(this.k)}catch(e){}}
};
const Api={
 async req(u,o={}){
  if(!API_BASE)throw new Error('Backend belum dikonfigurasi. Data kegiatan, foto, dan login admin memerlukan server API (lihat js/config.js).');
  let r,j;const t=Token.get(),h={...o.headers};if(t)h.Authorization='Bearer '+t;
  try{r=await fetch(API_BASE+'/'+u,{...o,headers:h,credentials:'omit',cache:'no-store'});j=await r.json()}
  catch(e){throw new Error('Tidak dapat terhubung ke server. Periksa koneksi internet, alamat API, dan izin CORS di backend.')}
  if(r.status===401&&t&&!u.startsWith('auth.php')){Token.set('');setTimeout(()=>reload().then(render,render),0);throw new Error('Sesi berakhir. Silakan masuk kembali.')}
  if(!r.ok||j.error)throw new Error(j.error||'Terjadi kesalahan');
  return j},
 json(u,m,b){return this.req(u,{method:m,headers:{'Content-Type':'application/json'},body:JSON.stringify(b)})}
};
let D=[],admin=false,edit=null,loadErr='',F={q:'',st:'',kt:'',th:''},docSel='';
/* Foto disimpan di folder uploads/ yang sejajar dengan api/ di server backend */
const fotoUrl=s=>{try{return new URL(s,new URL('../',new URL(API_BASE+'/',location.href))).href}catch(e){return s}};
/* Muat ulang data (publik: hanya yang dipublikasikan; admin: semua) */
async function reload(){
 try{const j=await Api.req('kegiatan.php');
  if(!Array.isArray(j.data))throw new Error('Respons server tidak sesuai. Periksa API_BASE_URL di js/config.js.');
  D=j.data.map(p=>({...p,foto:(p.foto||[]).map(f=>({...f,src:fotoUrl(f.src)}))}));
  admin=!!j.admin;loadErr='';if(!admin)Token.set('')}
 catch(e){D=[];admin=false;loadErr=e.message;throw e}}
