<?php

/**
 * Bahçem - motor (2026-12-25)
 * Oyun kurallarının tarayıcıdaki karşılığı.
 * Oyun kodu parçası; gelistirme/bahcem/build.py üretir, elle değiştirme. Gerekir: Bahçem çekirdeği.
 */
add_filter( 'adc_bh_js', function( $p ) {
    $p[10] = <<<'ADCJS'
/* BAHÇEM motoru: sunucudaki kurallar snippet'inin birebir JavaScript karşılığı (parite.js ile karşılaştırılır). */
(function(){
  var BH = window.BH = window.BH || {};
  var V = null, TZ = 10800;
  var div = function(a, b){ return Math.floor(a / b); };
  var gun = function(t){ return div(t + TZ, 86400); };
  var hafta = function(t){ return div(gun(t) + 3, 7); };
  var havaGun = function(g){ var h = (g * 7919 + 13) % 100; return h < 22 ? 'yagmur' : (h < 40 ? 'ruzgar' : 'gunes'); };
  var gozde = function(t){ var k = Object.keys(V.ekin); return k[(hafta(t) * 7) % k.length]; };
  var rng = function(tohum, n){ return (tohum * 131 + n * 7919 + ((n * n) % 9973) * 31) % 10007; };
  var zar = function(s){ s.sayac++; return rng(s.tohum, s.sayac); };
  var esik = function(l){ var n = l - 1; return 2 * n * n * n + 20 * n * n + 30 * n; };
  var sevy = function(xp){ var l = 1; while (xp >= esik(l + 1)) l++; return l; };
  var var_ = function(o, k){ return Object.prototype.hasOwnProperty.call(o, k); };
  var say = function(s, k, n){ n = n === undefined ? 1 : n; s.n[k] = (s.n[k] || 0) + n; s.g.c[k] = (s.g.c[k] || 0) + n; };
  var env = function(s, k, n){ s.env[k] = (s.env[k] || 0) + n; if (s.env[k] <= 0) delete s.env[k]; };
  var dolu = function(s){ var n = 0; for (var k in s.env) if (!(V.urun[k] && V.urun[k].malzeme)) n += s.env[k]; return n; };
  var kap = function(s){ return V.ambar[s.alet.sepet]; };
  var deger = function(id){ return var_(V.ekin, id) ? V.ekin[id].deger : (var_(V.urun, id) ? V.urun[id].deger : 0); };
  function guzel(s){
    var g = V.ev[s.ev].guzel;
    s.sus.forEach(function(id){ if (id && var_(V.sus, id)) g += V.sus[id].guzel; });
    return g;
  }
  function carpan(s, id, t){
    var m = 100 + Math.min(25, div(guzel(s), 40));
    if (id === gozde(t)) m += 50;
    var u = s.usta[id] || 0;
    if (u >= 400) m += 20; else if (u >= 25) m += 10;
    return m;
  }
  function gerek(s, id){ var sure = V.ekin[id].sure; return (s.usta[id] || 0) >= 100 ? div(sure * 9, 10) : sure; }
  function suSure(s, id){
    var sure = V.ekin[id].sure, d = sure <= 180 ? sure + 60 : div(sure, 2) + 60;
    return div(d * (10 + 4 * s.alet.ibrik), 10);
  }
  function ilerleme(s, i, t){
    var p = s.plot[i];
    if (p.d !== 3) return 0;
    var k = p.k, ek = 0;
    if (i < s.fiskiye) ek = Math.max(0, t - k);
    else if (t > k) {
      var son = gun(t);
      for (var d = Math.max(gun(k), son - 40); d <= son; d++) {
        var bas = d * 86400 - TZ, a = Math.max(k, bas), b = Math.min(t, bas + 86400);
        if (havaGun(d) === 'yagmur') ek += Math.max(0, b - a); else ek += Math.max(0, Math.min(b, p.u) - a);
      }
    }
    return Math.min(gerek(s, p.e), p.p + ek);
  }
  function oturt(s, i, t){ s.plot[i].p = ilerleme(s, i, t); s.plot[i].k = t; }
  function siparis(s, yuva){
    var sev = sevy(s.xp), havuz = [], id;
    for (id in V.ekin) if (V.ekin[id].sev <= sev) havuz.push(id);
    for (id in V.hayvan) if (s.hayvan[id] && s.hayvan[id].length) havuz.push(V.hayvan[id].urun);
    for (id in V.tarif) {
      var tr = V.tarif[id];
      if (!s.ist[tr.yer]) continue;
      var olur = true;
      for (var g in tr.girdi) if (havuz.indexOf(g) < 0) olur = false;
      if (olur) havuz.push(id);
    }
    s.sipno++;
    var no = s.sipno, h = rng(s.tohum, no * 13 + yuva), len = havuz.length;
    var adet = Math.min(len, 1 + h % 3);
    if (no <= 3) adet = 1;
    var ist = {}, toplam = 0;
    for (var j = 0; j < adet; j++) {
      var z = rng(s.tohum, no * 131 + yuva * 17 + j * 53 + 7), x = z % len;
      if (j === 0 && len > 4 && h % 3 === 0) x = div(len, 2) + z % (len - div(len, 2));
      if (no <= 3) x = z % Math.min(3, len);
      id = havuz[x];
      if (var_(ist, id)) continue;
      var d = deger(id), r = rng(s.tohum, no * 31 + j);
      var q = d > 1000 ? 1 : (d > 300 ? 1 + r % 2 : (d > 60 ? 2 + r % 4 : 4 + r % 7));
      ist[id] = q;
      toplam += d * q;
    }
    return {no: no, ist: ist, akce: div(toplam * 175, 100) + 10, xp: div(toplam, 12) + 5, cig: no % 6 === 0 ? 2 : 0, kim: h % V.musteri.length, bekle: 0};
  }
  function hazirla(s, t){
    var g = gun(t);
    if ((s.g.gun || 0) !== g) s.g = {gun: g, c: {}, al: {}, hediye: {}, gelen: 0, kedi: 0, kelebek: 0, kt: 0};
    for (var i = 0; i < 3; i++) if (!s.sip[i] || (s.sip[i].bekle && t >= s.sip[i].bekle)) s.sip[i] = siparis(s, i);
  }
  function gorevler(s, t){
    var h = V.gorev, g = gun(t), sev = sevy(s.xp), l = [];
    for (var i = 0; i < 3; i++) { var x = h[(g + i * 2) % h.length]; l.push({k: x[0], hedef: x[1] + x[2] * sev, ad: x[3]}); }
    return l;
  }
  function hedef(s, h){
    if (h[0] === 'n') return s.n[h[1]] || 0;
    if (h[0] === 'sev') return sevy(s.xp);
    if (h[0] === 'hayvan') return (s.hayvan[h[1]] || []).length;
    if (h[0] === 'atolye') return s.ist[h[1]] ? 1 : 0;
    return guzel(s);
  }
  function ode(s, akce, cig, odun, tas){
    cig = cig || 0; odun = odun || 0; tas = tas || 0;
    if (s.akce < akce || s.cig < cig || (s.env.odun || 0) < odun || (s.env.tas || 0) < tas) return false;
    s.akce -= akce; s.cig -= cig;
    if (odun) env(s, 'odun', -odun);
    if (tas) env(s, 'tas', -tas);
    return true;
  }
  function kazan(s, akce){ s.akce += akce; s.kazanc += akce; say(s, 'para', akce); }
  var kalanCig = function(k){ return 1 + div(k, 1800); };
  var yeterli = function(s, girdi){ for (var k in girdi) if ((s.env[k] || 0) < girdi[k]) return false; return true; };
  var tuket = function(s, girdi){ for (var k in girdi) env(s, k, -girdi[k]); };
  var bos = function(){ return {d: 0, e: '', p: 0, u: 0, k: 0, g: 0}; };

  function uygula(s, a, t){
    var ok = hamle(s, a, t), l = sevy(s.xp);
    if (l > s.sevson) { s.cig += 2 * (l - s.sevson); s.sevson = l; }
    return ok;
  }
  function hamle(s, a, t){
    s.t = t;
    hazirla(s, t);
    var op = a[0], x = a.length > 1 ? a[1] : 0, y = a.length > 2 ? a[2] : 0;
    var i = (typeof x === 'number') ? x : -1;
    var sx = typeof x === 'string' ? x : '', sy = typeof y === 'string' ? y : '';
    var sev = sevy(s.xp), plot = s.plot[i] || null, e, h, k, j, m;
    switch (op) {
    case 'temizle':
      if (!plot || plot.d !== 0) return false;
      plot.d = 1;
      m = zar(s) % 2 ? 'odun' : 'tas';
      env(s, m, 1 + s.alet.capa);
      s.xp += 2; say(s, 'temizle'); return true;
    case 'sur':
      if (!plot || plot.d !== 1) return false;
      plot.d = 2; s.xp += 1; say(s, 'sur'); return true;
    case 'ek':
      if (!plot || plot.d !== 2 || !var_(V.ekin, sy)) return false;
      e = V.ekin[sy];
      if (e.sev > sev || !ode(s, sy === 'turp' ? Math.min(e.tohum, s.akce) : e.tohum)) return false;
      s.plot[i] = {d: 3, e: sy, p: 0, u: 0, k: t, g: 0};
      say(s, 'ek'); return true;
    case 'sula':
      if (!plot || plot.d !== 3 || i < s.fiskiye) return false;
      oturt(s, i, t);
      if (plot.p >= gerek(s, plot.e) || plot.u - t > div(suSure(s, plot.e), 2) || havaGun(gun(t)) === 'yagmur') return false;
      plot.u = t + suSure(s, plot.e);
      say(s, 'sula'); return true;
    case 'gubre':
      if (!plot || plot.d !== 3 || plot.g || !s.env.gubre) return false;
      env(s, 'gubre', -1); plot.g = 1; return true;
    case 'hasat': {
      if (!plot || plot.d !== 3 || ilerleme(s, i, t) < gerek(s, plot.e)) return false;
      var id = plot.e; e = V.ekin[id];
      var usta = s.usta[id] || 0;
      if (dolu(s) + 1 > kap(s)) return false;
      var q = 1 + plot.g;
      if (zar(s) % 100 < s.alet.orak * 12) q++;
      q = Math.min(q, kap(s) - dolu(s));
      env(s, id, q);
      if (zar(s) % 100 < (usta >= 400 ? 10 : 5)) { kazan(s, e.deger * 5); say(s, 'altin'); }
      if (zar(s) % 100 < 10) env(s, 'gubre', 1);
      s.xp += e.xp;
      s.usta[id] = usta + 1;
      say(s, 'hasat'); say(s, 'h_' + id);
      var d = zar(s) % 100 < 12 ? 0 : 1;
      s.plot[i] = {d: d, e: '', p: 0, u: 0, k: 0, g: 0};
      return true;
    }
    case 'sat': {
      var n = y | 0;
      if (n < 1 || (s.env[sx] || 0) < n || deger(sx) < 1) return false;
      var tut = div(deger(sx) * n * carpan(s, sx, t), 100);
      env(s, sx, -n); kazan(s, tut); say(s, 'satis', tut); return true;
    }
    case 'parsel':
      k = s.plot.length - 6;
      if (k >= 30 || !ode(s, V.parsel[k])) return false;
      s.plot.push(bos()); say(s, 'parsel'); return true;
    case 'alet': {
      if (!var_(V.alet, sx)) return false;
      var al = V.alet[sx], l = s.alet[sx];
      if (l >= al.fiyat.length || al.sev[l] > sev || !ode(s, al.fiyat[l])) return false;
      s.alet[sx] = l + 1; return true;
    }
    case 'fiskiye': {
      var f = V.fiskiye;
      if (s.fiskiye >= s.plot.length || f.sev > sev || !ode(s, f.taban + f.artis * s.fiskiye)) return false;
      if (s.plot[s.fiskiye].d === 3) oturt(s, s.fiskiye, t);
      s.fiskiye++; return true;
    }
    case 'hayvan': {
      if (!var_(V.hayvan, sx)) return false;
      h = V.hayvan[sx];
      var c = (s.hayvan[sx] || []).length;
      if (h.sev > sev || c >= h.max || !ode(s, h.fiyat * (1 + c))) return false;
      (s.hayvan[sx] = s.hayvan[sx] || []).push(0); return true;
    }
    case 'yem':
      j = y | 0;
      if (!var_(V.hayvan, sx) || !s.hayvan[sx] || s.hayvan[sx][j] === undefined || s.hayvan[sx][j]) return false;
      if (!yeterli(s, V.hayvan[sx].yem)) return false;
      tuket(s, V.hayvan[sx].yem); s.hayvan[sx][j] = t; return true;
    case 'topla': {
      j = y | 0;
      if (!var_(V.hayvan, sx) || !s.hayvan[sx] || s.hayvan[sx][j] === undefined) return false;
      h = V.hayvan[sx]; var b = s.hayvan[sx][j];
      if (!b || t - b < h.sure || dolu(s) + 1 > kap(s)) return false;
      env(s, h.urun, 1); s.hayvan[sx][j] = 0; s.xp += h.xp;
      say(s, 'hayvanc'); say(s, 'h_' + h.urun); return true;
    }
    case 'kur': {
      if (!var_(V.atolye, sx) || s.ist[sx]) return false;
      var at = V.atolye[sx];
      if (at.sev > sev || !ode(s, at.fiyat, 0, at.odun, at.tas)) return false;
      s.ist[sx] = {t: 0, r: ''}; return true;
    }
    case 'uret':
      if (!var_(V.tarif, sy) || !s.ist[sx] || V.tarif[sy].yer !== sx || s.ist[sx].t) return false;
      if (!yeterli(s, V.tarif[sy].girdi)) return false;
      tuket(s, V.tarif[sy].girdi); s.ist[sx] = {t: t, r: sy}; return true;
    case 'al': {
      if (!s.ist[sx] || !s.ist[sx].t) return false;
      var r = s.ist[sx].r, tr = V.tarif[r];
      if (t - s.ist[sx].t < tr.sure || dolu(s) + 1 > kap(s)) return false;
      env(s, r, 1); s.ist[sx] = {t: 0, r: ''}; s.xp += tr.xp;
      say(s, 'uret'); say(s, 'h_' + r); return true;
    }
    case 'hiz':
      if (sx === 'p') {
        j = y | 0;
        if (!s.plot[j] || s.plot[j].d !== 3) return false;
        var g = gerek(s, s.plot[j].e), kalan = g - ilerleme(s, j, t);
        if (kalan <= 0 || !ode(s, 0, kalanCig(kalan))) return false;
        s.plot[j].p = g; s.plot[j].k = t; return true;
      }
      if (sx === 'ist' && s.ist[sy] && s.ist[sy].t) {
        var sure = V.tarif[s.ist[sy].r].sure, kl = sure - (t - s.ist[sy].t);
        if (kl <= 0 || !ode(s, 0, kalanCig(kl))) return false;
        s.ist[sy].t = t - sure; return true;
      }
      return false;
    case 'teslim': {
      if (i < 0 || i > 2 || s.sip[i].bekle) return false;
      var sp = s.sip[i];
      if (!yeterli(s, sp.ist)) return false;
      tuket(s, sp.ist);
      kazan(s, div(sp.akce * (100 + Math.min(25, div(guzel(s), 40))), 100));
      s.xp += sp.xp; s.cig += sp.cig; say(s, 'teslim');
      s.sip[i] = siparis(s, i); return true;
    }
    case 'gec':
      if (i < 0 || i > 2 || s.sip[i].bekle) return false;
      s.sip[i].bekle = t + 300; return true;
    case 'gorev': {
      var gl = gorevler(s, t);
      if (!gl[i] || s.g.al['g' + i] || (s.g.c[gl[i].k] || 0) < gl[i].hedef) return false;
      s.g.al['g' + i] = 1;
      kazan(s, 30 + 20 * sev); s.cig += 1; s.xp += 10 + 3 * sev;
      if (Object.keys(s.g.al).length >= 3) { s.cig += 3; say(s, 'gorevgun'); }
      return true;
    }
    case 'gunluk':
      if (s.g.gelen) return false;
      s.g.gelen = 1;
      k = s.gunsay % 7; s.gunsay++;
      if (k === 0) kazan(s, 40 + 10 * sev);
      else if (k === 1) env(s, 'gubre', 3);
      else if (k === 2) s.cig += 2;
      else if (k === 3) { env(s, 'odun', 4); env(s, 'tas', 4); }
      else if (k === 4) kazan(s, 100 + 25 * sev);
      else if (k === 5) env(s, 'gubre', 5);
      else s.cig += 8;
      return true;
    case 'hediye':
      if (!var_(V.npc, sx) || s.g.hediye[sx] || !s.env[sy] || deger(sy) < 1) return false;
      env(s, sy, -1); s.g.hediye[sx] = 1;
      s.dost[sx] = (s.dost[sx] || 0) + (V.npc[sx].sever.indexOf(sy) >= 0 ? 15 : 6);
      s.xp += 5; say(s, 'hediye'); return true;
    case 'dost':
      k = y | 0;
      if (!var_(V.npc, sx) || [1, 3, 5].indexOf(k) < 0 || s.dostal[sx + k] || div(s.dost[sx] || 0, 30) < k) return false;
      s.dostal[sx + k] = 1;
      if (k === 1) { kazan(s, 150); env(s, 'gubre', 3); }
      else if (k === 3) s.cig += 8;
      else s.depo['h_' + sx] = (s.depo['h_' + sx] || 0) + 1;
      return true;
    case 'bolum': {
      var bl = V.bolum[s.bolum];
      if (!bl) return false;
      for (j = 0; j < bl.hedef.length; j++) if (hedef(s, bl.hedef[j]) < bl.hedef[j][2]) return false;
      kazan(s, bl.akce); s.cig += bl.cig; s.bolum++; return true;
    }
    case 'basar':
      if (!var_(V.basar, sx)) return false;
      k = s.basar[sx] || 0;
      if (k >= 3 || (s.n[sx] || 0) < V.basar[sx][k]) return false;
      s.basar[sx] = k + 1; s.cig += V.basar_cig[k]; return true;
    case 'susal':
      if (!var_(V.sus, sx) || V.sus[sx].ozel) return false;
      if (!ode(s, V.sus[sx].akce || 0, V.sus[sx].cig || 0)) return false;
      s.depo[sx] = (s.depo[sx] || 0) + 1; return true;
    case 'koy': {
      if (i < 0 || i > 23) return false;
      if (sy !== '' && !s.depo[sy]) return false;
      var eski = s.sus[i];
      if (sy === '' && eski === '') return false;
      if (eski) s.depo[eski] = (s.depo[eski] || 0) + 1;
      if (sy) { s.depo[sy]--; if (s.depo[sy] <= 0) delete s.depo[sy]; }
      s.sus[i] = sy; return true;
    }
    case 'ev': {
      var nx = s.ev + 1, ev = V.ev[nx];
      if (!ev || !ode(s, ev.akce, 0, ev.odun, ev.tas)) return false;
      s.ev = nx; return true;
    }
    case 'tuccar': {
      var hg = (gun(t) + 4) % 7;
      if (hg !== 0 && hg !== 6) return false;
      if (sx === 'gubre') { if (!ode(s, 0, 4)) return false; env(s, 'gubre', 8); return true; }
      if (sx === 'malzeme') { if (!ode(s, 0, 6)) return false; env(s, 'odun', 10); env(s, 'tas', 10); return true; }
      if (sx === 'kristal') { if (!ode(s, 0, V.sus.kristal.cig)) return false; s.depo.kristal = (s.depo.kristal || 0) + 1; return true; }
      return false;
    }
    case 'kedi':
      if (s.g.kedi) return false;
      s.g.kedi = 1; kazan(s, 10 + 3 * sev); s.xp += 3; return true;
    case 'kelebek':
      if (s.g.kelebek >= 20 || t - s.g.kt < 60) return false;
      s.g.kelebek++; s.g.kt = t; kazan(s, 5 + 2 * sev); s.xp += 2;
      if (zar(s) % 100 < 8) s.cig += 1;
      return true;
    }
    return false;
  }

  /* PHP boş sözlükleri [] olarak gönderir; nesneye çevir */
  function duzelt(s){
    var n = function(o){ return (!o || Array.isArray(o)) ? Object.assign({}, o || {}) : o; };
    ['env','alet','hayvan','ist','depo','usta','n','g','dost','dostal','basar'].forEach(function(k){ s[k] = n(s[k]); });
    ['c','al','hediye'].forEach(function(k){ if (s.g[k] !== undefined) s.g[k] = n(s.g[k]); });
    s.sip.forEach(function(p){ p.ist = n(p.ist); });
    return s;
  }
  function yeni(tohum, t){
    var plot = [];
    for (var i = 0; i < 6; i++) { var p = bos(); p.d = i < 2 ? 1 : 0; plot.push(p); }
    var sus = []; for (var j = 0; j < 24; j++) sus.push('');
    return {akce: 60, cig: 3, xp: 0, kazanc: 0, t: t, tohum: tohum, sayac: 0, plot: plot, env: {}, alet: {ibrik: 0, capa: 0, orak: 0, sepet: 0}, fiskiye: 0,
      hayvan: {}, ist: {}, sus: sus, depo: {}, ev: 0, sip: [], sipno: 0, usta: {}, n: {}, g: {gun: 0}, gunsay: 0, dost: {}, dostal: {}, bolum: 0, basar: {}, sevson: 1};
  }

  BH.kur = function(veri){ V = veri; BH.V = veri; };
  BH.M = {uygula: uygula, yeni: yeni, duzelt: duzelt, hazirla: hazirla, gun: gun, hafta: hafta, havaGun: havaGun, gozde: gozde, esik: esik, sev: sevy,
    dolu: dolu, kap: kap, deger: deger, guzel: guzel, carpan: carpan, gerek: gerek, suSure: suSure, ilerleme: ilerleme, gorevler: gorevler, hedef: hedef, kalanCig: kalanCig, yeterli: yeterli};
})();
ADCJS;
    return $p;
} );
