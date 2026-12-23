const fs=require('fs'), B=require('./bot.js');
let R=12345; const r=n=>{R=(R*48271)%2147483647;return R%n;};
const S={ /* 8x8 şekiller: # = boş */
 tam:['........','........','........','........','........','........','........','........'],
 kose:['#......#','........','........','........','........','........','........','#......#'],
 kalp:['##.##.##','#......#','........','........','........','#......#','##....##','###..###'],
 elmas:['##....##','#......#','........','........','........','........','#......#','##....##'],
 arti:['##....##','##....##','........','........','........','........','##....##','##....##'],
 kum:['........','........','#......#','##....##','##....##','#......#','........','........'],
 ikiz:['........','........','...##...','...##...','...##...','...##...','........','........'],
 halka:['........','........','........','...##...','...##...','........','........','........'],
 yedi:['######..','........','........','........','........','........','........','..######'],
 kavanoz:['##....##','###..###','#......#','........','........','........','........','#......#'],
};
const SEKIL=Object.keys(S);
/* desenler: hangi hücrelere engel konacak (x,y) */
const D={ alt2:(x,y)=>y>=6, alt3:(x,y)=>y>=5, orta:(x,y)=>x>=2&&x<=5&&y>=2&&y<=5, cerceve:(x,y)=>x<1||x>6||y>6,
 serit:(x,y)=>y===4||y===5, capraz:(x,y)=>(x+y)%3===0&&y>2, adalar:(x,y)=>(x%4<2)&&(y%4<2)&&y>1, yan:(x,y)=>(x<2||x>5)&&y>2,
 nokta:(x,y)=>y>=3&&(x+y)%2===0&&x>0&&x<7, v:(x,y)=>Math.abs(x-3.5)+1>=Math.abs(y-7)*0.9&&y>=4&&Math.abs(y-(7-Math.abs(x-3.5)))<1.6 };
const DES=Object.keys(D);
function kur(sekil,kat){ /* kat: [[desen, karakter]] */
  const g=S[sekil].join('').split('');
  for(const [d,h] of kat) for(let i=0;i<64;i++){ if(g[i]==='#'||!D[d](i%8,i>>3)) continue;
    if(h==='k'||h==='K') g[i]=h; else if(g[i]==='k'||g[i]==='K') continue;
    else if((h==='i'&&g[i]==='j')||(h==='j'&&g[i]==='i')) g[i]='b'; else g[i]=h; }
  return g.join('');
}
const say=(m,re)=>(m.match(re)||[]).length;
function tanim(n){ /* n: 1..100 */
  const w=(n-1)/20|0, k=(n-1)%20; let renk=n<=4?4:5, sekil=n<=3?'tam':SEKIL[(n*7+w)%SEKIL.length], kat=[], g={};
  const des=DES[(n*3+w*2)%DES.length], des2=DES[(n*3+w*2+4)%DES.length];
  const topla=(adet,cesit)=>{ const c=[]; const s=r(renk); for(let i=0;i<cesit;i++) c.push([(s+i*2)%renk,adet]); return c; };
  if(w===0){ if(n<=3) g.p=[1200,1800,2600][n-1]; else if(n<=10){ if(n%3===0) g.p=3500+n*150; else g.c=topla(12+n,n<7?1:2); }
    else { const d=['alt2','orta','serit','alt3','cerceve'][(n-11)%5]; if(n%4===0) g.c=topla(24+k,2); else { kat=[[d,'j']]; g.j=1; } } }
  if(w===1){ kat=[[des,'j']]; g.j=1; if(k>=6) kat.push([des2==='cerceve'?'alt2':des2,k%3===0?'J':'j']); if(k%5===4){ kat=[['orta','J']]; } if(k%7===3) g.c=topla(18+k,2); }
  if(w===2){ kat=[[['alt2','serit','nokta','yan','capraz','adalar','v'][k%7], k>=10&&k%3===0?'K':'k']]; g.k=1; if(k%4===2){ kat.unshift(['alt3','j']); g.j=1; } if(k%5===3) g.c=topla(20+k,2); }
  if(w===3){ kat=[[['alt2','orta','adalar','capraz','yan','serit','nokta'][k%7],'i']]; g.i=1; if(k>=5&&k%3===0&&n!==79){ kat.push(['alt2','j']); g.j=1; } if(k%6===4){ kat.push(['nokta','k']); g.k=1; } if(k%5===1) g.c=topla(20+k,2); }
  if(w===4){ const t=k%5; if(t===0){ kat=[[des,'j'],['nokta','k']]; g.j=1; g.k=1; } if(t===1){ kat=[['orta','J'],['yan','i']]; g.j=1; g.i=1; }
    if(t===2){ kat=[['serit','k'],['alt2','i']]; g.k=1; g.i=1; } if(t===3){ g.c=topla(30+k,3); g.p=6000+k*250; }
    if(t===4){ kat=[[des,'j'],[des2,'i'],['alt2','j']]; g.j=1; g.i=1; } }
  let harita=kur(sekil,kat);
  if(g.k && !say(harita,/[kK]/g)) harita=kur('tam',kat);
  if(g.j && !say(harita,/[jJb]/g)) harita=kur('tam',kat);
  if(g.i && !say(harita,/[ib]/g)) harita=kur('tam',kat);
  if(g.k && !say(harita,/[kK]/g)) delete g.k;
  return {m:harita,r:renk,h:90,g};
}
const L=[], rapor=[];
const q=(a,p)=>a[Math.min(a.length-1,Math.floor(a.length*p))];
for(let n=1;n<=100;n++){
  const b=tanim(n);
  const zor=n%10===0, p = n<=5?0.99 : zor?0.70 : n<=20?0.92 : 0.90-0.12*(n-20)/80;
  let N=40, t=[]; for(let s=0;s<N;s++) t.push(B.sure(b,1000+s*7919,55)); t.sort((a,c)=>a-c);
  let h=q(t,p); h=Math.max(n<=5?15:14,Math.min(55,h+2));
  b.h=h;
  const sk=[]; let kaz=0; for(let s=0;s<N;s++){ const g=B.oyna(b,500009+s*104729,55); if(g.kazandi){kaz++; sk.push(g.puan);} } sk.sort((a,c)=>a-c);
  const yv=v=>Math.round(v/100)*100; b.y=[yv(q(sk,0.45)||3000), yv(q(sk,0.80)||5000)]; if(b.y[1]<=b.y[0]) b.y[1]=b.y[0]+500;
  L.push(b); rapor.push([n,h,(kaz/N).toFixed(2),JSON.stringify(b.g),b.y.join('/')].join(' '));
  if(n%10===0){ console.error('...',n); }
}
fs.writeFileSync(__dirname+'/bolumler.json',JSON.stringify(L));
fs.writeFileSync(__dirname+'/bolum-rapor.txt',rapor.join('\n'));
