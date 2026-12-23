global.window = global; require('./veri.js'); require('./motor.js');
const FT = global.FT;
function kapsama(G,x,y,r){ let s=0; for (const yl of G.yollar) for (let d=0; d<yl.L; d+=.25){ const n=FT.nokta(yl,d); if (n.y>0 && Math.hypot(n.x-x-.5,n.y-y-.5)<=r) s+=1+ d/yl.L*.3; } return s; }
function oyna(lv, strat, mod='bolum', atolye={}, yet=true, zorluk=1){
  const G = FT.yeni({bolum:lv, mod, atolye, zorluk});
  let plan = strat, pi = 0, adim = 0;
  const bak = () => {
    for (let n=0;n<6;n++){
      const acik = plan.filter(t=>FT.acik(G,t));
      const hedefSayi = Math.min(3 + Math.floor(G.dalga*1.1), 16);
      const ust = G.birim.filter(b=>b.ozel<0).sort((a,b)=>a.sev-b.sev || b.kap-a.kap);
      if (G.birim.length < hedefSayi && (G.birim.length < 4 || (ust.length && ust[0].sev>=1) || G.altin>250)) {
        const tur = acik[pi % acik.length], r = FT.BIRIM[tur].sev[0].menzil;
        if (G.altin < FT.BIRIM[tur].fiyat) return;
        let en=null, ed=0;
        for (let x=0;x<9;x++) for (let y=0;y<13;y++) if (FT.kurulur(G,x,y)) { const k=kapsama(G,x,y,r); if (k>ed){ed=k;en=[x,y];} }
        if (!en) return;
        const b=FT.kur(G,en[0],en[1],tur); if(!b) return; b.kap=ed; pi++;
      } else if (ust.length) { if (!FT.yukselt(G,ust[0], ust[0].sev<2?undefined:(ust[0].no%2))) return; }
      else return;
    }
  };
  bak(); FT.dalgaCagir(G);
  while (!G.bitti && adim < 30*60*40) {
    FT.adim(G, 1/30); adim++; G.olay.length=0;
    if (adim%15===0) { bak();
      if (yet && G.dusman.length>6) { const e=G.dusman.reduce((a,b)=>b.s>a.s?b:a); FT.yetenek(G,'yagmur',e.x,e.y); if (e.s > G.yollar[e.yol].L*.6) { FT.yetenek(G,'filtre'); FT.yetenek(G,'cagri',e.x,e.y);} }
      if (G.sayac>0 && G.sayac<8) FT.dalgaCagir(G);
    }
  }
  return {lv:lv+1, sonuc:G.bitti, dalga:G.dalga, can:G.can, altin:G.altin, birim:G.birim.length, sure:Math.round(adim/30), oldurulen:G.oldurulen};
}
const karma = ['okcu','nobet','topcu','okcu','buyucu','buz','okcu','buyucu','balyoz','topcu','nobet','buyucu'];
module.exports = {oyna, karma};
if (require.main === module && process.argv[3]!=='ozet') {
  const mod = process.argv[2] || 'karma';
  for (let lv=0; lv<15; lv++) console.log(mod, JSON.stringify(oyna(lv, mod==='karma'?karma:[mod])));
  if (mod==='karma') { console.log('sonsuz', JSON.stringify(oyna(0,karma,'sonsuz'))); console.log('sonsuz9', JSON.stringify(oyna(8,karma,'sonsuz'))); console.log('gunluk', JSON.stringify(oyna(3,karma,'gunluk'))); }
}

const acemi_=['okcu','okcu','nobet','okcu','topcu'];
if (process.argv[3]==='ozet') { const acemi=['okcu','okcu','nobet','okcu','topcu']; for (const [ad,pl,y] of [['karma',karma,true],['karma-yeteneksiz',karma,false],['acemi',acemi,false],['okcu',['okcu'],false],['topcu',['okcu','topcu','topcu','topcu','topcu','topcu'],false]]) { let o=''; for (let lv=0;lv<15;lv++){const r=oyna(lv,pl,'bolum',{},y); o+=(r.sonuc===1?r.can:'x'+r.dalga)+' ';} console.log(ad.padEnd(18),o); }
 for (const m of [0,3,8,12]) { const r=oyna(m,karma,'sonsuz'); console.log('sonsuz',m+1,r.dalga, r.sure+'s', r.oldurulen); } for (const [ad,z,at] of [['kolay-acemi',0,{}],['zor-karma',2,{}],['zor-atolyeli',2,{ok:3,buyu:3,top:2,altin:2,kale:2,yet:2}]]) { let o=''; for (let lv=0;lv<15;lv++){const r=oyna(lv, z===0?acemi_:karma,'bolum',at,true,z); o+=(r.sonuc===1?r.can:'x'+r.dalga)+' ';} console.log(ad.padEnd(18),o); }
 const g=[0,3,6,9].map(l=>oyna(l,karma,'gunluk')); console.log('gunluk',g.map(r=>r.sonuc===1?r.can:'x'+r.dalga).join(' ')) }
