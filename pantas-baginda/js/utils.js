/* ===== 2. UTIL ===== */
const $=s=>document.querySelector(s),esc=s=>String(s??'').replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const rp=n=>'Rp '+Number(n||0).toLocaleString('id-ID'),tg=d=>d?new Date(d).toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'}):'-';
const tag=s=>`<span class="tag t-${s}">${ST[s]}</span>`,bar=p=>`<div class="bar"><i style="width:${p}%"></i></div>`;
function toast(m){const t=$('#toast');t.textContent=m;t.style.display='block';setTimeout(()=>t.style.display='none',2200)}
function openM(h){$('#mb').innerHTML=h;$('#modal').classList.add('on')}function closeM(){$('#modal').classList.remove('on')}
const byId=i=>D.find(x=>x.id==i);
function match(p,f){const q=f.q.toLowerCase();return(!q||(p.nama+p.lokasi+p.kat).toLowerCase().includes(q))&&(!f.st||p.status===f.st)&&(!f.kt||p.kat===f.kt)&&(!f.th||p.mulai.slice(0,4)===f.th)}
const opts=(a,sel,all)=>(all?`<option value="">${all}</option>`:'')+a.map(x=>{const[v,l]=Array.isArray(x)?x:[x,x];return`<option value="${v}" ${v==sel?'selected':''}>${esc(l)}</option>`}).join('');
const stOpts=Object.entries(ST),years=()=>[...new Set(D.map(p=>p.mulai.slice(0,4)))].sort();

