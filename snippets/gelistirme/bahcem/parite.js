// Rastgele hamle dizilerini hem PHP hem JS motorunda oynatır, sonuçlar birebir aynı olmalı. Kullanım: node parite.js [senaryo sayısı]
const { execFileSync } = require('child_process');
global.window = {};
require('./motor.js');
const BH = window.BH;
const V = JSON.parse(execFileSync('php', ['-r', 'function apply_filters($a,$v){return $v;} require "' + __dirname + '/veri.php"; echo json_encode(adc_bh_veri());']));
BH.kur(V);
const M = BH.M;
let seed = 12345;
const R = n => { seed = (seed * 48271) % 2147483647; return seed % n; };
const P = a => a[R(a.length)];
const ekin = Object.keys(V.ekin), urun = Object.keys(V.urun), tum = ekin.concat(urun);
function hamle(s) {
  const i = R(Math.min(36, s.plot.length + 1));
  const p = s.plot[i];
  if (p && R(100) < 55) {
    if (p.d === 0) return ['temizle', i];
    if (p.d === 1) return ['sur', i];
    if (p.d === 2) return ['ek', i, R(3) ? P(ekin.filter(e => V.ekin[e].sev <= M.sev(s.xp))) : P(ekin)];
    return P([['sula', i], ['hasat', i], ['hasat', i], ['gubre', i], ['hiz', 'p', i]]);
  }
  const var_ = Object.keys(s.env), id = var_.length && R(5) ? P(var_) : P(tum);
  return P([
    ['sat', id, 1 + R(3)], ['parsel'], ['alet', P(Object.keys(V.alet))], ['fiskiye'], ['hayvan', P(Object.keys(V.hayvan))],
    ['yem', P(Object.keys(V.hayvan)), R(3)], ['topla', P(Object.keys(V.hayvan)), R(3)], ['kur', P(Object.keys(V.atolye))],
    ...[0, 1, 2, 3].map(() => { const r = P(Object.keys(V.tarif)); return ['uret', V.tarif[r].yer, r]; }),
    ['al', P(Object.keys(V.atolye))], ['al', P(Object.keys(V.atolye))], ['hiz', 'ist', P(Object.keys(V.atolye))],
    ['teslim', R(3)], ['teslim', R(3)], ['gec', R(3)], ['gorev', R(3)], ['gunluk'], ['hediye', P(Object.keys(V.npc)), id], ['dost', P(Object.keys(V.npc)), P([1, 3, 5])],
    ['bolum'], ['basar', P(Object.keys(V.basar))], ['susal', P(Object.keys(V.sus))], ['koy', R(25), R(3) ? P(Object.keys(s.depo).concat(['cit', ''])) : ''],
    ['ev'], ['tuccar', P(['gubre', 'malzeme', 'kristal'])], ['kedi'], ['kelebek'], ['sacma', 1]
  ]);
}
const N = +(process.argv[2] || 300);
const senaryolar = [], beklenen = [];
const kopya = o => JSON.parse(JSON.stringify(o));
for (let n = 0; n < N; n++) {
  const t0 = 1800000000 + R(4000000), tohum = 1 + R(90000);
  let t = t0; const s = M.yeni(tohum, t0); M.hazirla(s, t0);
  const h = []; let r = '';
  for (let k = 0; k < 600; k++) {
    if (R(60) === 0) {
      const ver = R(2) ? { xp: R(4000), akce: R(30000), cig: R(20) } : { [P(tum)]: 1 + R(12), odun: R(40), tas: R(40) };
      h.push({ ver });
      for (const [a, q] of Object.entries(ver)) { if (a === 'xp' || a === 'akce' || a === 'cig') s[a] += q; else { s.env[a] = (s.env[a] || 0) + q; if (s.env[a] <= 0) delete s.env[a]; } }
      continue;
    }
    const z = R(100);
    t += z < 80 ? R(5) : z < 93 ? R(400) : z < 99 ? R(9000) : R(200000);
    const a = hamle(s);
    h.push({ a: kopya(a), t });
    r += M.uygula(s, a, t) ? '1' : '0';
  }
  senaryolar.push({ tohum, t0, h }); beklenen.push({ s, r });
}
const php = JSON.parse(execFileSync('php', [__dirname + '/parite.php'], { input: JSON.stringify(senaryolar), maxBuffer: 1 << 29 }));
const sirala = o => Array.isArray(o) ? o.map(sirala) : (o && typeof o === 'object') ? Object.fromEntries(Object.keys(o).sort().map(k => [k, sirala(o[k])])) : o;
let fark = 0, basari = {};
for (let n = 0; n < N; n++) {
  const a = sirala(beklenen[n].s), b = sirala(M.duzelt(php[n].s));
  if (JSON.stringify(a) !== JSON.stringify(b) || beklenen[n].r !== php[n].r) {
    fark++;
    if (fark < 3) {
      const i = [...php[n].r].findIndex((c, i) => c !== beklenen[n].r[i]);
      console.log('senaryo', n, 'ilk farklı hamle', i, i >= 0 ? JSON.stringify(senaryolar[n].h.filter(x => x.a)[i]) : '');
      for (const k in a) if (JSON.stringify(a[k]) !== JSON.stringify(b[k])) console.log(' alan', k, JSON.stringify(a[k]).slice(0, 200), '| php', JSON.stringify(b[k]).slice(0, 200));
    }
  }
  senaryolar[n].h.filter(x => x.a).forEach((x, i) => { if (beklenen[n].r[i] === '1') basari[x.a[0]] = (basari[x.a[0]] || 0) + 1; });
}
console.log('senaryo', N, 'fark', fark);
console.log('başarılı hamle türleri', Object.keys(basari).length, JSON.stringify(basari));
