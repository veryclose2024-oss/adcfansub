// Basit bir oyuncu botu: günde 4 kez 8'er dakika oynar. İlerleme hızını gösterir. Kullanım: node denge.js [gün]
const { execFileSync } = require('child_process');
global.window = {};
require('./motor.js');
const BH = window.BH;
const V = JSON.parse(execFileSync('php', ['-r', 'function apply_filters($a,$v){return $v;} require "' + __dirname + '/veri.php"; echo json_encode(adc_bh_veri());']));
BH.kur(V); const M = BH.M;
const GUN = +(process.argv[2] || 30);
let t = 1800000000; const s = M.yeni(4242, t); const Y = a => M.uygula(s, a, t);
const ilk = {}; const not_ = (k, d) => { if (!ilk[k]) ilk[k] = d; };
for (let d = 1; d <= GUN; d++) {
  for (let o = 0; o < 4; o++) {
    t = 1800000000 + d * 86400 + o * 4 * 3600;
    const son = t + 480;
    for (; t < son; t += 6) {
      M.hazirla(s, t);
      const sv = M.sev(s.xp);
      Y(['gunluk']); for (let i = 0; i < 3; i++) { Y(['gorev', i]); Y(['teslim', i]); }
      if (t % 300 < 6) for (let i = 0; i < 3; i++) if (!s.sip[i].bekle && !M.yeterli(s, s.sip[i].ist)) Y(['gec', i]);
      for (const n in V.npc) { const k = Object.keys(s.env).find(k => !V.urun[k] || !V.urun[k].malzeme); if (k) Y(['hediye', n, k]); Y(['dost', n, 1]); Y(['dost', n, 3]); Y(['dost', n, 5]); }
      Y(['kedi']); Y(['kelebek']); if (Y(['bolum'])) not_('bolum' + s.bolum, d);
      for (const k in V.basar) Y(['basar', k]);
      for (const h in V.hayvan) { Y(['hayvan', h]); (s.hayvan[h] || []).forEach((_, j) => { Y(['topla', h, j]); Y(['yem', h, j]); }); }
      for (const a in V.atolye) { if (Y(['kur', a])) not_(a, d); Y(['al', a]); if (s.ist[a] && !s.ist[a].t) { const r = Object.keys(V.tarif).filter(r => V.tarif[r].yer === a).reverse(); for (const x of r) if (Y(['uret', a, x])) break; } }
      for (const a in V.alet) Y(['alet', a]);
      if (Y(['ev'])) not_('ev' + s.ev, d);
      if (s.plot.length < 36 && s.akce > V.parsel[s.plot.length - 6] * 1.5) Y(['parsel']);
      if (s.akce > 3000) Y(['fiskiye']);
      for (const id in V.sus) if (s.akce > (V.sus[id].akce || 1e12) * 4 && s.sus.filter(x => x === id).length < 2 && Y(['susal', id])) { const bos = s.sus.indexOf(''); if (bos >= 0) Y(['koy', bos, id]); }
      // hasat / ek / sula: tur başına en çok 12 dokunuş
      let dok = 0;
      const sec = () => { const l = Object.keys(V.ekin).filter(e => V.ekin[e].sev <= sv && V.ekin[e].tohum <= s.akce); const uzun = t + 60 >= son; const ihtiyac = [].concat(...s.sip.map(p => Object.keys(p.ist))).filter(k => l.includes(k) && (s.env[k] || 0) < 8); if (!uzun && ihtiyac.length) return ihtiyac[dok % ihtiyac.length]; return uzun ? l[l.length - 1] : l.filter(e => V.ekin[e].sure <= 600).pop() || 'turp'; };
      for (let i = 0; i < s.plot.length && dok < 12; i++) {
        const p = s.plot[i];
        if (p.d === 3 && M.ilerleme(s, i, t) >= M.gerek(s, p.e)) { if (Y(['hasat', i])) dok++; }
        else if (p.d === 0) { Y(['temizle', i]); dok++; }
        else if (p.d === 1) { Y(['sur', i]); dok++; }
        else if (p.d === 2) { if (Y(['ek', i, sec()])) dok++; }
        else if (p.u - t <= 0) { if (Y(['sula', i])) dok++; }
      }
      // ambarı boşalt: sipariş ve tarifler için biraz sakla
      if (M.dolu(s) > M.kap(s) * 0.7 || s.akce < 50) for (const k in s.env) { if (V.urun[k] && V.urun[k].malzeme) continue; const tut = s.akce < 50 ? 0 : 6; if (s.env[k] > tut) Y(['sat', k, s.env[k] - tut]); }
    }
  }
  if ([1, 2, 3, 5, 7, 14, 21, 30, 45, 60].includes(d)) console.log('gün', d, 'sv', M.sev(s.xp), 'akçe', s.akce, 'kazanç', s.kazanc, 'çiğ', s.cig, 'parsel', s.plot.length, 'bölüm', s.bolum, 'güzellik', M.guzel(s), 'teslim', s.n.teslim || 0, 'odun/taş', s.env.odun || 0, s.env.tas || 0);
}
console.log(ilk);
