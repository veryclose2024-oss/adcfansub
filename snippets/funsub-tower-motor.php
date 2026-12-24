<?php

/**
 * Funsub Tower - motor (2026-12-23)
 * Oyunun kuralları: dalgalar, savaş, hedefleme, yetenekler.
 * Oyun kodu parçası; gelistirme/funsub-tower/build.py üretir, elle değiştirme. Gerekir: Funsub Tower çekirdeği.
 */
add_filter( 'adc_ft_js', function( $p ) {
    $p[20] = <<<'ADCJS'
/* FUNSUB TOWER motoru: ekrandan bağımsız benzetim (kare birimi) */
var FT = window.FT = window.FT || {};
(function(){
  var G_EN = 9, G_BOY = 13;
  FT.EN = G_EN; FT.BOY = G_BOY;

  function rasgele(t){ return function(){ t = (t + 0x6D2B79F5) | 0; var x = Math.imul(t ^ (t >>> 15), 1 | t); x ^= x + Math.imul(x ^ (x >>> 7), 61 | x); return ((x ^ (x >>> 14)) >>> 0) / 4294967296; }; }
  FT.rasgele = rasgele;

  function yolHazirla(k){
    var p = [], L = 0, i;
    for (i = 0; i < k.length; i++) p.push({x:k[i][0]+.5, y:k[i][1]+.5, s:0});
    for (i = 1; i < p.length; i++) { L += Math.abs(p[i].x-p[i-1].x) + Math.abs(p[i].y-p[i-1].y); p[i].s = L; }
    return {p:p, L:L};
  }
  function nokta(y, s){
    var p = y.p, i = 1;
    if (s <= 0) return {x:p[0].x, y:p[0].y, dx:p[1].x-p[0].x, dy:p[1].y-p[0].y};
    while (i < p.length-1 && p[i].s < s) i++;
    var a = p[i-1], b = p[i], o = Math.min(1, (s-a.s)/((b.s-a.s)||1));
    return {x:a.x+(b.x-a.x)*o, y:a.y+(b.y-a.y)*o, dx:b.x-a.x, dy:b.y-a.y};
  }
  FT.nokta = nokta;

  /* opt: bolum (dizin), mod ('bolum'|'sonsuz'|'gunluk'), tohum, atolye {} */
  FT.yeni = function(opt){
    var B = FT.BOLUM[opt.bolum], z = opt.mod === 'bolum' ? (opt.zorluk == null ? 1 : opt.zorluk) : 1, a = opt.mod === 'bolum' ? (opt.atolye || {}) : {};
    var G = { z:z, zk:[.68,1,1.3][z], opt:opt, mod:opt.mod, B:B, a:a, yollar:B.yol.map(yolHazirla),
      dalgaSay: opt.mod === 'sonsuz' ? 1e9 : (opt.mod === 'gunluk' ? 12 : B.dalga),
      altin: (opt.mod === 'bolum' ? B.altin : 320) + 25*(a.altin||0), can: 20 + 3*(a.kale||0),
      dalga:0, birim:[], dusman:[], mermi:[], asker:[], olay:[], kuyruk:[], t:0, sayac:-1, oldurulen:0, bitti:0, no:1, bek:{}, dolu:{} };
    G.canMax = G.can;
    var i, x, y;
    for (i = 0; i < G.yollar.length; i++) {
      var yl = G.yollar[i];
      for (var s = 0; s <= yl.L; s += .25) { var n = nokta(yl, s); G.dolu[Math.floor(n.x)+','+Math.floor(n.y)] = 'yol'; }
    }
    var son = B.yol[0][B.yol[0].length-1];
    G.kale = {x:son[0]+.5, y:son[1]+.5};
    for (x = son[0]-1; x <= son[0]+1; x++) for (y = son[1]; y <= son[1]+1; y++) G.dolu[x+','+y] = G.dolu[x+','+y] || 'kale';
    var rr = rasgele(opt.bolum*97 + 11), bos = [];
    for (x = 0; x < G_EN; x++) for (y = 0; y < G_BOY; y++) if (!G.dolu[x+','+y] && !(Math.abs(x-son[0]) <= 1 && y >= son[1]-1)) bos.push([x,y]);
    G.susler = [];
    for (i = 0; i < 9 && bos.length; i++) { var j = Math.floor(rr()*bos.length), h = bos.splice(j,1)[0]; G.dolu[h[0]+','+h[1]] = 'sus'; G.susler.push({x:h[0], y:h[1], tur:Math.floor(rr()*3)}); }
    FT.YETENEK.forEach(function(q){ G.bek[q.id] = 0; });
    G.sonraki = FT.dalgaUret(G, 1);
    return G;
  };

  FT.acik = function(G, tur){ return G.mod !== 'bolum' || FT.BIRIM[tur].acilis <= G.opt.bolum+1; };
  FT.yetenekAcik = function(G, q){ return G.mod !== 'bolum' || q.acilis <= G.opt.bolum+1; };

  /* Dalga: tohumlu, böylece ön izleme ile gelen aynı */
  FT.dalgaUret = function(G, n){
    var B = G.B, lv = G.opt.bolum, r = rasgele((G.opt.tohum || (lv*1009+7)) + n*7919);
    var havuz = B.havuz, butce, hpK, grup = [];
    if (G.mod === 'bolum') { butce = 8 + lv*1.1 + (n-1)*(3.2 + lv*.3); hpK = (1 + lv*.07) * (1 + (n-1)*.082); }
    else {
      butce = 9 + n*4.5 + n*n*.14; hpK = 1 + (n-1)*.13 + (n-1)*(n-1)*.025;
      var hepsi = ['bot','kosucu','popup','trol','hayalet','virus','hacker','lag'];
      havuz = hepsi.slice(0, Math.min(8, 1 + Math.ceil(n*.8)));
    }
    var yeni = havuz[havuz.length-1];
    var a = havuz[Math.floor(r()*havuz.length)], b = havuz[Math.floor(r()*havuz.length)];
    if (G.mod === 'bolum') { yeni = lv === 0 ? 'bot' : ({1:'kosucu',2:'popup',3:'trol',5:'hayalet',6:'virus',7:'hacker',8:'lag'})[lv] || a; if (n === 3 || n === 5) a = yeni; if (n === 1) { a = havuz[0]; b = havuz[0]; } if (n === 2) b = havuz[0]; }
    function ekle(tur, pay){
      var d = FT.DUSMAN[tur], adet = Math.max(1, Math.round(pay / d.d));
      var onceki = grup.filter(function(g){ return g.tur === tur; })[0];
      if (onceki) onceki.adet += adet; else grup.push({tur:tur, adet:adet});
    }
    ekle(a, butce*.6); ekle(b, butce*.4);
    var sonDalga = G.mod !== 'sonsuz' && n === G.dalgaSay;
    if (sonDalga) ekle(havuz[Math.floor(r()*havuz.length)], butce*.35);
    var boss = null;
    if (G.mod === 'bolum' && sonDalga && B.boss) boss = B.boss;
    if (G.mod === 'sonsuz' && n % 10 === 0) boss = ['popkral','trolkral','dortyuzdort'][(n/10-1)%3];
    if (boss) grup.push({tur:boss, adet:1});
    return {n:n, grup:grup, hpK:hpK, boss:boss};
  };

  FT.dalgaCagir = function(G){
    if (G.bitti || G.kuyruk.length || G.dalga >= G.dalgaSay) return 0;
    var bonus = 0;
    if (G.sayac > 0) { bonus = Math.round(G.sayac*2); G.altin += bonus; FT.YETENEK.forEach(function(q){ G.bek[q.id] = Math.max(0, G.bek[q.id]-G.sayac); }); }
    var d = G.sonraki; G.dalga = d.n; G.sayac = -1;
    var t = 0, yi = d.n % G.yollar.length;
    d.grup.forEach(function(g){
      var boss = FT.DUSMAN[g.tur].boss, ara = boss ? 1 : Math.max(.32, Math.min(1.1, 9/g.adet));
      if (boss) t += 2.5;
      for (var i = 0; i < g.adet; i++) { G.kuyruk.push({t:t, tur:g.tur, yol:yi % G.yollar.length, hpK: (boss ? 1 + (G.mod === 'sonsuz' ? (d.n-10)*.14 : 0) : d.hpK) * G.zk}); t += ara; if (i % 4 === 3) yi++; }
      t += 1.2; yi++;
    });
    G.t = 0;
    G.olay.push({o:'dalga', n:d.n, boss:d.boss});
    G.sonraki = d.n < G.dalgaSay ? FT.dalgaUret(G, d.n+1) : null;
    return bonus;
  };

  function dusmanEkle(G, tur, yol, hpK, s){
    var d = FT.DUSMAN[tur], can = Math.round(d.can*hpK);
    var e = {no:G.no++, tur:tur, d:d, yol:yol, s:s||0, can:can, max:can, zirh:d.zirh||0, yavas:0, yavasT:0, don:0, tut:null, faz:(G.no*.37)%6.28, kirilgan:0, cagirT:d.cagirBek||0, susturT:d.sustur||0, atlaT:d.atla||0, vurT:0};
    var n = nokta(G.yollar[yol], e.s); e.x = n.x; e.y = n.y; e.dx = n.dx; e.dy = n.dy;
    G.dusman.push(e);
    return e;
  }

  /* Birimler */
  FT.kurulur = function(G, x, y){ return x >= 0 && y >= 0 && x < G_EN && y < G_BOY && !G.dolu[x+','+y]; };
  FT.deger = function(b){ var v = FT.BIRIM[b.tur], s = b.ozel >= 0 ? v.ozel[b.ozel] : v.sev[b.sev]; return s; };
  FT.kur = function(G, x, y, tur){
    var v = FT.BIRIM[tur];
    if (!FT.kurulur(G,x,y) || !FT.acik(G,tur) || G.altin < v.fiyat || G.bitti) return null;
    G.altin -= v.fiyat;
    var b = {no:G.no++, tur:tur, x:x+.5, y:y+.5, sev:0, ozel:-1, t:0, hedef:'ilk', aci:-1.57, atis:0, sustu:0, harcanan:v.fiyat, donT:3};
    G.birim.push(b); G.dolu[x+','+y] = b;
    if (tur === 'nobet') { toplanmaBul(G, b); askerKur(G, b); }
    G.olay.push({o:'kur', x:b.x, y:b.y});
    return b;
  };
  FT.yukselt = function(G, b, ozel){
    var v = FT.BIRIM[b.tur], s;
    if (b.ozel >= 0 || G.bitti) return false;
    if (b.sev < 2) s = v.sev[b.sev+1]; else if (ozel === 0 || ozel === 1) s = v.ozel[ozel]; else return false;
    if (G.altin < s.fiyat) return false;
    G.altin -= s.fiyat; b.harcanan += s.fiyat;
    if (b.sev < 2) b.sev++; else b.ozel = ozel;
    if (b.tur === 'nobet') askerKur(G, b);
    G.olay.push({o:'yukselt', x:b.x, y:b.y});
    return true;
  };
  FT.satisFiyati = function(G, b){ return Math.round(b.harcanan * (G.dalga === 0 ? 1 : .7)); };
  FT.sat = function(G, b){
    var i = G.birim.indexOf(b);
    if (i < 0 || G.bitti) return;
    G.altin += FT.satisFiyati(G,b); G.birim.splice(i,1); delete G.dolu[Math.floor(b.x)+','+Math.floor(b.y)];
    G.asker = G.asker.filter(function(a){ if (a.sahip !== b) return true; birak(a); return false; });
    G.olay.push({o:'sat', x:b.x, y:b.y});
  };

  /* Nöbetçi: askerlerin toplanma yeri, menzildeki en yakın yol noktası */
  function yakinYol(G, x, y){
    var en = null, ed = 1e9;
    G.yollar.forEach(function(yl){
      for (var s = 0; s <= yl.L; s += .2) { var n = nokta(yl,s), d = Math.hypot(n.x-x, n.y-y); if (n.y > 0 && n.x > 0 && n.x < G_EN && d < ed) { ed = d; en = {x:n.x, y:n.y}; } }
    });
    return {p:en, d:ed};
  }
  function toplanmaBul(G, b){ b.top = yakinYol(G, b.x, b.y).p; }
  FT.bayrak = function(G, b, x, y){
    var y2 = yakinYol(G, x, y);
    if (y2.d > 1 || Math.hypot(y2.p.x-b.x, y2.p.y-b.y) > FT.deger(b).menzil + .3) return false;
    b.top = y2.p;
    G.asker.forEach(function(a){ if (a.sahip === b) { birak(a); yerlestir(a, b.top); } });
    return true;
  };
  function yerlestir(a, top){ var o = [[-.2,-.12],[.2,.02],[-.02,.2]][a.i%3]; a.hx = top.x+o[0]; a.hy = top.y+o[1]; }
  function birak(a){ if (a.tut) { a.tut.tut = null; a.tut = null; } }
  function askerKur(G, b){
    var v = FT.deger(b);
    G.asker = G.asker.filter(function(a){ if (a.sahip !== b) return true; birak(a); return false; });
    for (var i = 0; i < v.adet; i++) { var a = {sahip:b, i:i, x:b.x, y:b.y, can:v.can, max:v.can, has:v.has, bek:v.bek, zirhli:v.zirhli||0, t:0, olu:0, tut:null, omur:0}; yerlestir(a, b.top); G.asker.push(a); }
  }

  FT.yetenek = function(G, id, x, y){
    var q = FT.YETENEK.filter(function(z){ return z.id === id; })[0];
    if (!q || G.bitti || G.bek[id] > 0 || !FT.yetenekAcik(G,q) || !G.dalga) return false;
    if (id === 'yagmur') {
      var has = 90 + G.dalga*14 + (G.mod === 'bolum' ? G.opt.bolum*8 : 0);
      G.dusman.slice().forEach(function(e){ if (Math.hypot(e.x-x, e.y-y) <= 1.5) vur(G, e, has, 1, 0); });
    } else if (id === 'filtre') {
      G.dusman.forEach(function(e){ e.don = e.d.boss ? 1.5 : 3; });
    } else {
      var p = yakinYol(G, x, y).p;
      for (var i = 0; i < 3; i++) { var a = {sahip:null, i:i, x:p.x, y:p.y, can:150+G.dalga*15, max:150+G.dalga*15, has:14+G.dalga*2, bek:.8, zirhli:0, t:0, olu:0, tut:null, omur:15}; yerlestir(a, p); G.asker.push(a); }
    }
    G.bek[id] = q.bek * (1 - .1*(G.a.yet||0));
    G.olay.push({o:id, x:x, y:y});
    return true;
  };

  /* Hasar: tur 1 = büyü */
  function vur(G, e, has, buyu, del){
    if (e.can <= 0) return;
    var az = buyu ? (e.d.direnc||0) : e.zirh*(1-(del||0));
    has *= (1-az) * (1 + (e.yavasT > 0 ? e.kirilgan : 0));
    e.can -= has; e.vurT = .1;
    if (e.can <= 0) oldur(G, e);
  }
  function oldur(G, e){
    e.can = 0; G.oldurulen++; var al = G.mod === 'sonsuz' ? Math.max(1, Math.round(e.d.altin * Math.max(.35, 1 - G.dalga*.035))) : e.d.altin; G.altin += al; if (e.tut) e.tut.tut = null;
    G.olay.push({o:'olum', x:e.x, y:e.y, tur:e.tur, altin:al});
    if (e.d.boluner) { for (var i = 0; i < 2; i++) dusmanEkle(G, e.d.boluner, e.yol, e.max/e.d.can, Math.max(0, e.s - i*.35)); }
  }

  function hedefSec(G, b, v){
    var en = null, ed = -1e9;
    for (var i = 0; i < G.dusman.length; i++) {
      var e = G.dusman[i];
      if (e.can <= 0 || e.y < 0 || e.x < 0 || e.x > G_EN) continue;
      if (e.d.ucar && (b.tur === 'topcu' || b.tur === 'balyoz')) continue;
      var d = Math.hypot(e.x-b.x, e.y-b.y);
      if (d > v.menzil) continue;
      var kalan = G.yollar[e.yol].L - e.s, p = b.hedef === 'ilk' ? -kalan : b.hedef === 'son' ? kalan : b.hedef === 'guclu' ? e.can : -d;
      if (p > ed) { ed = p; en = e; }
    }
    return en;
  }

  function atesEt(G, b, v){
    var e = hedefSec(G, b, v), i;
    if (b.tur === 'buz') {
      if (!e) return false;
      var firtina = v.don && b.donT <= 0;
      G.dusman.forEach(function(z){
        if (z.can <= 0 || Math.hypot(z.x-b.x, z.y-b.y) > v.menzil) return;
        z.yavas = Math.max(z.yavasT > 0 ? z.yavas : 0, v.yavas*(z.d.boss ? .5 : 1)); z.yavasT = 1.5;
        z.kirilgan = Math.max(z.kirilgan, v.kirilgan||0);
        if (firtina) z.don = z.d.boss ? .4 : v.don;
        vur(G, z, v.has, 1, 0);
      });
      if (firtina) b.donT = 6;
      G.olay.push({o:firtina?'firtina':'buz', x:b.x, y:b.y, r:v.menzil});
      return true;
    }
    if (!e) return false;
    b.aci = Math.atan2(e.y-b.y, e.x-b.x); b.atis = .18;
    var has = v.has;
    if (b.tur === 'okcu') has *= 1 + .08*(G.a.ok||0);
    if (b.tur === 'buyucu') has *= 1 + .08*(G.a.buyu||0);
    if (b.tur === 'balyoz') {
      G.dusman.slice().forEach(function(z){
        if (z.can <= 0 || z.d.ucar || Math.hypot(z.x-b.x, z.y-b.y) > v.menzil) return;
        if (!z.d.boss) z.don = Math.max(z.don, v.sers);
        if (v.ban && !z.d.boss && z.can <= z.max*v.ban) { G.olay.push({o:'ban', x:z.x, y:z.y}); oldur(G,z); } else vur(G, z, has, 0, 0);
      });
      G.olay.push({o:'balyoz', x:b.x, y:b.y, r:v.menzil});
      return true;
    }
    if (b.tur === 'buyucu' && (v.zincir || v.kir)) {
      var zin = [e];
      if (v.zincir) for (i = 1; i < v.zincir; i++) {
        var son = zin[i-1], yak = null, yd = 1.7;
        G.dusman.forEach(function(z){ var d = Math.hypot(z.x-son.x, z.y-son.y); if (z.can > 0 && zin.indexOf(z) < 0 && d < yd) { yd = d; yak = z; } });
        if (!yak) break; zin.push(yak);
      }
      G.olay.push({o: v.kir ? 'isin' : 'simsek', x:b.x, y:b.y, n:zin.map(function(z){ return [z.x, z.y]; })});
      zin.forEach(function(z, k){ if (v.kir) z.zirh = 0; vur(G, z, has*Math.pow(.8,k), 1, 0); });
      return true;
    }
    var hiz = b.tur === 'topcu' ? 5.5 : b.tur === 'buyucu' ? 7 : 11;
    G.mermi.push({tur:b.tur, x:b.x, y:b.y-.25, x0:b.x, y0:b.y-.25, hedef:e, tx:e.x, ty:e.y, hiz:hiz, has:has, buyu:v.buyu||0, del:v.del||0, alan:(v.alan||0)*(1+.07*(G.a.top||0)), sers:v.sers||0, buyuk:b.ozel === 0, p:0, sure:Math.max(.08, Math.hypot(e.x-b.x,e.y-b.y)/hiz)});
    G.olay.push({o:'atis', tur:b.tur});
    return true;
  }

  function mermiAdim(G, m, dt){
    if (m.hedef.can > 0) { m.tx = m.hedef.x; m.ty = m.hedef.y; }
    m.p += dt/m.sure;
    if (m.p < 1) { m.x = m.x0+(m.tx-m.x0)*m.p; m.y = m.y0+(m.ty-m.y0)*m.p; return true; }
    if (m.alan) {
      G.dusman.slice().forEach(function(e){ if (!e.d.ucar && Math.hypot(e.x-m.tx, e.y-m.ty) <= m.alan) { vur(G, e, m.has, 0, 0); if (m.sers && !e.d.boss) e.don = Math.max(e.don, m.sers); } });
      G.olay.push({o:'patla', x:m.tx, y:m.ty, r:m.alan});
    } else if (m.hedef.can > 0) { vur(G, m.hedef, m.has, m.buyu, m.del); G.olay.push({o:'isabet', x:m.tx, y:m.ty, buyu:m.buyu}); }
    return false;
  }

  FT.adim = function(G, dt){
    if (G.bitti) return;
    var i, e, k;
    G.t += dt;
    for (k in G.bek) if (G.bek[k] > 0) G.bek[k] = Math.max(0, G.bek[k]-dt);
    while (G.kuyruk.length && G.kuyruk[0].t <= G.t) { var q = G.kuyruk.shift(); dusmanEkle(G, q.tur, q.yol, q.hpK); }

    var laglar = G.dusman.filter(function(z){ return z.d.lag && z.can > 0; });
    var n0 = G.dusman.length;
    for (i = 0; i < n0; i++) {
      e = G.dusman[i];
      if (e.can <= 0) continue;
      if (e.vurT > 0) e.vurT -= dt;
      if (e.yavasT > 0) { e.yavasT -= dt; if (e.yavasT <= 0) { e.yavas = 0; e.kirilgan = 0; } }
      if (e.don > 0) { e.don -= dt; continue; }
      var d = e.d;
      if (d.cagir) { e.cagirT -= dt; if (e.cagirT <= 0) { e.cagirT = d.cagirBek; for (k = 0; k < 2; k++) dusmanEkle(G, d.cagir, e.yol, G.mod === 'bolum' ? 1.2 : 1 + G.dalga*.1, Math.max(0, e.s-.3-k*.4)); G.olay.push({o:'cagir', x:e.x, y:e.y}); } }
      if (d.sustur) { e.susturT -= dt; if (e.susturT <= 0 && e.y > 0) { e.susturT = d.sustur; var yb = null, yd = 3.2; G.birim.forEach(function(b){ var u = Math.hypot(b.x-e.x, b.y-e.y); if (u < yd) { yd = u; yb = b; } }); if (yb) { yb.sustu = 3.5; G.olay.push({o:'sustur', x:yb.x, y:yb.y}); } } }
      if (d.atla) { e.atlaT -= dt; if (e.atlaT <= 0 && e.s + 4 < G.yollar[e.yol].L) { e.atlaT = d.atla; G.olay.push({o:'atla', x:e.x, y:e.y}); if (e.tut) { e.tut.tut = null; e.tut = null; } e.s += 1.6; } }
      if (e.tut) {
        e.savurT = (e.savurT||0) - dt;
        if (e.savurT <= 0) { e.savurT = 1; e.tut.can -= d.vur*(1-e.tut.zirhli)*(G.mod === 'sonsuz' ? 1+G.dalga*.04 : 1); }
        continue;
      }
      e.s += d.hiz*(1-e.yavas)*dt;
      var yl = G.yollar[e.yol], p = nokta(yl, e.s);
      e.x = p.x; e.y = p.y; e.dx = p.dx; e.dy = p.dy;
      if (e.s >= yl.L - .3) { e.can = 0; e.sizdi = 1; G.can -= d.kalp; G.olay.push({o:'sizdi', x:e.x, y:e.y, kalp:d.kalp}); }
    }

    for (i = G.asker.length-1; i >= 0; i--) {
      var a = G.asker[i];
      if (a.omur) { a.omur -= dt; if (a.omur <= 0) { birak(a); G.asker.splice(i,1); continue; } }
      if (a.olu > 0) { a.olu -= dt; if (a.olu <= 0) { a.can = a.max; a.x = a.sahip.x; a.y = a.sahip.y; } continue; }
      if (a.can <= 0) { birak(a); if (a.omur || !a.sahip) G.asker.splice(i,1); else a.olu = 8; continue; }
      if (a.tut && a.tut.can <= 0) a.tut = null;
      if (!a.tut) {
        for (k = 0; k < G.dusman.length; k++) { e = G.dusman[k]; if (e.can > 0 && !e.d.ucar && !e.tut && Math.hypot(e.x-a.hx, e.y-a.hy) < .65) { a.tut = e; e.tut = a; break; } }
      }
      var hx = a.tut ? a.tut.x - .28 : a.hx, hy = a.tut ? a.tut.y + .08 : a.hy, m = Math.hypot(hx-a.x, hy-a.y), git = 2.4*dt;
      if (m > git) { a.x += (hx-a.x)/m*git; a.y += (hy-a.y)/m*git; a.yuru = 1; } else { a.x = hx; a.y = hy; a.yuru = 0; }
      a.t -= dt;
      if (a.tut) { if (a.t <= 0 && m < .5) { a.t = a.bek; a.savur = .2; vur(G, a.tut, a.has, 0, 0); } }
      else if (a.can < a.max) a.can = Math.min(a.max, a.can + a.max*.12*dt);
      if (a.savur > 0) a.savur -= dt;
    }

    for (i = 0; i < G.birim.length; i++) {
      var b = G.birim[i], v = FT.deger(b);
      if (b.atis > 0) b.atis -= dt;
      if (b.donT > 0) b.donT -= dt;
      if (b.sustu > 0) { b.sustu -= dt; continue; }
      if (b.tur === 'nobet') continue;
      var yavas = 1;
      for (k = 0; k < laglar.length; k++) if (Math.hypot(laglar[k].x-b.x, laglar[k].y-b.y) < 1.8) { yavas = .65; break; }
      b.lagli = yavas < 1;
      b.t -= dt*yavas;
      if (b.t <= 0 && atesEt(G, b, v)) b.t = v.bek;
    }
    for (i = G.mermi.length-1; i >= 0; i--) if (!mermiAdim(G, G.mermi[i], dt)) G.mermi.splice(i,1);
    G.dusman = G.dusman.filter(function(z){ return z.can > 0; });

    if (G.can <= 0) { G.can = 0; G.bitti = -1; G.olay.push({o:'yenildi'}); return; }
    if (G.dalga && !G.kuyruk.length && !G.dusman.length && G.sayac < 0) {
      var odul = 22 + G.dalga*3; G.altin += odul;
      if (G.dalga >= G.dalgaSay) { G.bitti = 1; G.olay.push({o:'kazandi'}); }
      else { G.sayac = 15; G.olay.push({o:'temiz', n:G.dalga, altin:odul}); }
    }
    if (G.sayac > 0) { G.sayac -= dt; if (G.sayac <= 0) { G.sayac = 0; FT.dalgaCagir(G); } }
  };

  FT.yildiz = function(G){ var o = G.can/G.canMax, y = o >= .9 ? 3 : o >= .5 ? 2 : 1; return G.z === 0 ? Math.min(2,y) : y; };
  FT.puan = function(G){
    var gecilen = G.bitti === 1 ? G.dalga : Math.max(0, G.dalga-1);
    return gecilen*100 + G.oldurulen*5 + (G.bitti === 1 ? G.can*50 : 0);
  };

  /* Yarıda kalan oyun: dalga aralarında saklanır */
  FT.kaydet = function(G){
    return {o:G.opt, d:G.dalga, a:G.altin, c:G.can, k:G.oldurulen, b:G.birim.map(function(b){ return [Math.floor(b.x), Math.floor(b.y), b.tur, b.sev, b.ozel, b.hedef, b.harcanan, b.top ? [b.top.x,b.top.y] : 0]; })};
  };
  FT.yukle = function(s){
    var G = FT.yeni(s.o);
    G.dalga = s.d; G.altin = s.a; G.can = s.c; G.oldurulen = s.k;
    s.b.forEach(function(r){
      var b = {no:G.no++, tur:r[2], x:r[0]+.5, y:r[1]+.5, sev:r[3], ozel:r[4], hedef:r[5], harcanan:r[6], t:0, aci:-1.57, atis:0, sustu:0, donT:3};
      if (r[7]) b.top = {x:r[7][0], y:r[7][1]};
      G.birim.push(b); G.dolu[r[0]+','+r[1]] = b;
      if (b.tur === 'nobet') { askerKur(G,b); G.asker.forEach(function(a){ if (a.sahip === b) { a.x = a.hx; a.y = a.hy; } }); }
    });
    G.sonraki = FT.dalgaUret(G, G.dalga+1);
    G.sayac = G.dalga ? 15 : -1;
    return G;
  };
})();
ADCJS;
    return $p;
} );
