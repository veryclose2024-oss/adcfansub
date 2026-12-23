const m=require('./motor.js');
const yeni=m.yeni, cev=b=>Object.assign({},b,{m:b.m.replace(/#/g,'x')});
let R=7; const r=n=>{R=(R*16807)%2147483647;return R%n;};
function klon(g){ return Object.assign({},g,{c:g.c.slice(),o:g.o.slice(),id:g.id.slice(),j:g.j.slice(),buz:g.buz.slice(),kutu:g.kutu.slice(),top:g.top.slice(),hamle:g.hamle}); }
function ilerleme(g){ const h=g.hedef; let v=g.puan/(h.p?20:400);
  let j=0,k=0,b=0; for(let i=0;i<64;i++){j+=g.j[i];k+=g.kutu[i];b+=g.buz[i];}
  if(h.j)v-=j*6; if(h.k)v-=k*6; if(h.i)v-=b*6; if(h.c)for(const [c,n] of h.c)v+=Math.min(g.top[c],n)*3;
  for(let i=0;i<64;i++) if(g.o[i]) v+=[0,3,3,4,7][g.o[i]]; return v; }
/* rahat oyuncu: hamlelerin yarısında en iyiyi seçer, yarısında rastgele */
function sec(g,usta){ const l=m.hamleler(g); if(!l.length) return null; if(r(100)>=usta) return l[r(l.length)];
  let best=-1e9, mv=l[0]; for(const x of l){ const k=klon(g); k.hamle=50; k.hedef=g.hedef; const s0=k.s; m.oyna(k,x,null,true); const v=ilerleme(k); if(v>best){best=v;mv=x;} } return mv; }
/* hedefe kaç hamlede ulaşır */
function sure(b,seed,usta){ const g=yeni(cev(Object.assign({},b,{h:90})),seed); let n=0;
  while(!g.bitti){ const x=sec(g,usta); if(!x) break; m.oyna(g,x,null,false); n++; } return g.kazandi?n:99; }
function oyna(b,seed,usta){ const g=yeni(cev(b),seed); while(!g.bitti){ const x=sec(g,usta); if(!x) break; m.oyna(g,x,null,false);} return g; }
module.exports={sure,oyna,sec,klon};
