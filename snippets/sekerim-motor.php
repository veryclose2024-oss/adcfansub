<?php

/**
 * Şekerim - motor (2026-12-23)
 * Oyunun kuralları (tarayıcı tarafı).
 * Oyun kodu parçası; gelistirme/sekerim/build.py üretir, elle değiştirme. Gerekir: Şekerim çekirdeği.
 */
add_filter( 'adc_sk_js', function( $p ) {
    $p[20] = <<<'ADCJS'
/* Şekerim kuralları. PHP karşılığı kurallar.php ile BİREBİR aynı olmalı (sunucu hamleleri yeniden oynatır). */
var SK = window.SK || (window.SK = {});
SK.motor = (function(){
  var N = 8, H = 64;
  /* özel: 0 yok, 1 yatay çizgili (satır siler), 2 dikey çizgili (sütun), 3 paketli, 4 gökkuşağı */
  function yeni(b, tohum, ek){
    var g = {s: (tohum % 2147483646) + 1, renk: b.r, c: [], o: [], j: [], buz: [], kutu: [], bos: [], id: [], sira: 1,
      hamle: b.h + (ek||0), puan: 0, top: [0,0,0,0,0,0], hedef: b.g, bitti: 0, kazandi: 0};
    var i, h, d;
    for (i = 0; i < H; i++) {
      h = b.m.charAt(i);
      g.bos[i] = h === 'x' ? 1 : 0; g.j[i] = (h === 'j' || h === 'b') ? 1 : (h === 'J' ? 2 : 0);
      g.buz[i] = (h === 'i' || h === 'b') ? 1 : 0; g.kutu[i] = h === 'k' ? 1 : (h === 'K' ? 2 : 0);
      g.c[i] = -1; g.o[i] = 0; g.id[i] = 0;
    }
    for (i = 0; i < H; i++) {
      if (g.bos[i] || g.kutu[i]) continue;
      for (d = 0; d < 20; d++) { g.c[i] = rast(g, g.renk); if (!uclu(g, i)) break; }
      g.id[i] = g.sira++;
    }
    if (!hamleVar(g)) karistir(g);
    return g;
  }
  function rast(g, n){ g.s = (g.s * 48271) % 2147483647; return g.s % n; }
  function uclu(g, i){
    var c = g.c[i], x = i % N;
    if (c < 0) return false;
    if (x > 1 && g.c[i-1] === c && g.c[i-2] === c) return true;
    if (i >= 2*N && g.c[i-N] === c && g.c[i-2*N] === c) return true;
    return false;
  }
  function eslesmeler(g){
    var yol = [], y, x, k, c, bas, dik, i, a;
    for (dik = 0; dik < 2; dik++) {
      for (y = 0; y < N; y++) {
        x = 0;
        while (x < N) {
          i = dik ? x*N+y : y*N+x; c = g.c[i]; bas = x; x++;
          while (x < N && c >= 0 && g.c[dik ? x*N+y : y*N+x] === c) x++;
          if (c >= 0 && x - bas >= 3) {
            a = []; for (k = bas; k < x; k++) a.push(dik ? k*N+y : y*N+k);
            yol.push({h: a, dik: dik, c: c});
          }
        }
      }
    }
    return yol;
  }
  /* Kesişen yollar tek grup olur */
  function gruplar(yol){
    var gr = [], n, m, k, ortak, hedef;
    for (n = 0; n < yol.length; n++) {
      var y = yol[n], g1 = {h: y.h.slice(), y: [y], c: y.c};
      for (m = gr.length - 1; m >= 0; m--) {
        ortak = false;
        for (k = 0; k < g1.h.length; k++) if (gr[m].h.indexOf(g1.h[k]) >= 0) { ortak = true; break; }
        if (!ortak) continue;
        hedef = gr.splice(m, 1)[0];
        for (k = 0; k < hedef.h.length; k++) if (g1.h.indexOf(hedef.h[k]) < 0) g1.h.push(hedef.h[k]);
        g1.y = g1.y.concat(hedef.y);
      }
      gr.push(g1);
    }
    return gr;
  }
  function oynar(g, i){ return !g.bos[i] && !g.kutu[i] && !g.buz[i] && g.c[i] !== -1; }
  function komsu(a, b){
    if (a < 0 || b < 0 || a >= H || b >= H) return false;
    var dx = Math.abs(a % N - b % N), dy = Math.abs(((a/N)|0) - ((b/N)|0));
    return dx + dy === 1;
  }
  function degis(g, a, b){
    var t = g.c[a]; g.c[a] = g.c[b]; g.c[b] = t; t = g.o[a]; g.o[a] = g.o[b]; g.o[b] = t; t = g.id[a]; g.id[a] = g.id[b]; g.id[b] = t;
  }
  function gecerli(g, a, b){
    if (!komsu(a, b) || !oynar(g, a) || !oynar(g, b)) return false;
    var oa = g.o[a], ob = g.o[b];
    if (oa === 4 || ob === 4 || (oa && ob)) return true;
    degis(g, a, b); var v = yolVar(g, a) || yolVar(g, b); degis(g, a, b);
    return v;
  }
  function yolVar(g, i){
    var c = g.c[i]; if (c < 0) return false;
    var x = i % N, y = (i/N)|0, n = 1, k;
    for (k = x-1; k >= 0 && g.c[y*N+k] === c; k--) n++;
    for (k = x+1; k < N && g.c[y*N+k] === c; k++) n++;
    if (n >= 3) return true;
    n = 1;
    for (k = y-1; k >= 0 && g.c[k*N+x] === c; k--) n++;
    for (k = y+1; k < N && g.c[k*N+x] === c; k++) n++;
    return n >= 3;
  }
  function hamleler(g, ilk){
    var l = [], i;
    for (i = 0; i < H; i++) {
      if (i % N < N-1 && gecerli(g, i, i+1)) { l.push([i, i+1]); if (ilk) return l; }
      if (i < H-N && gecerli(g, i, i+N)) { l.push([i, i+N]); if (ilk) return l; }
    }
    return l;
  }
  function hamleVar(g){ return hamleler(g, true).length > 0; }
  function karistir(g){
    var yer = [], i, t, n, k, v;
    for (i = 0; i < H; i++) if (oynar(g, i)) yer.push(i);
    for (t = 0; t < 40; t++) {
      for (n = yer.length - 1; n > 0; n--) { k = rast(g, n+1); degis(g, yer[n], yer[k]); }
      if (!eslesmeler(g).length && hamleVar(g)) return;
    }
    for (t = 0; t < 60; t++) {
      for (n = 0; n < yer.length; n++) {
        i = yer[n]; if (g.o[i] === 4) continue;
        for (v = 0; v < 20; v++) { g.c[i] = rast(g, g.renk); if (!uclu(g, i)) break; }
      }
      if (!eslesmeler(g).length && hamleVar(g)) return;
    }
  }
  /* En çok olan renk */
  function cokRenk(g){
    var s = [0,0,0,0,0,0], i, en = 0;
    for (i = 0; i < H; i++) if (g.c[i] >= 0) s[g.c[i]]++;
    for (i = 1; i < 6; i++) if (s[i] > s[en]) en = i;
    return en;
  }
  function alan(l, x, y, r){
    var a, b;
    for (b = y-r; b <= y+r; b++) for (a = x-r; a <= x+r; a++) if (a >= 0 && a < N && b >= 0 && b < N) l.push(b*N+a);
  }
  function satir(l, y){ if (y >= 0 && y < N) for (var k = 0; k < N; k++) l.push(y*N+k); }
  function sutun(l, x){ if (x >= 0 && x < N) for (var k = 0; k < N; k++) l.push(k*N+x); }
  function etki(g, i, o, fx){
    var l = [], x = i % N, y = (i/N)|0, k, r;
    if (o === 1) { satir(l, y); fx.push(['s', i]); }
    else if (o === 2) { sutun(l, x); fx.push(['d', i]); }
    else if (o === 3) { alan(l, x, y, 1); fx.push(['p', i, 1]); }
    else if (o === 4) { r = cokRenk(g); for (k = 0; k < H; k++) if (g.c[k] === r) { l.push(k); fx.push(['z', i, k]); } }
    return l;
  }
  /* Bir patlama adımı: listedeki hücreleri temizler, zincirleme özelleri de. */
  function patlat(g, liste, kat, fx, koru){
    var kuyruk = liste.slice(), bitmis = {}, n = 0, i, o, ek, k, adet = 0;
    while (n < kuyruk.length) {
      i = kuyruk[n++];
      if (g.bos[i] || bitmis[i] || (koru && koru[i])) continue;
      bitmis[i] = 1;
      if (g.kutu[i]) { g.kutu[i]--; g.puan += 40; continue; }
      if (g.buz[i]) { g.buz[i] = 0; g.puan += 30; continue; }
      if (g.c[i] === -1) continue;
      o = g.o[i];
      ek = o ? etki(g, i, o, fx) : null;
      if (g.j[i]) { g.j[i]--; g.puan += 50; }
      if (g.c[i] >= 0) g.top[g.c[i]]++;
      g.c[i] = -1; g.o[i] = 0; g.id[i] = 0; g.puan += 10 * kat; adet++;
      if (ek) for (k = 0; k < ek.length; k++) kuyruk.push(ek[k]);
    }
    return adet;
  }
  function kutuKomsu(g, hucreler){
    var vur = {}, n, i, k, l = [], y;
    for (n = 0; n < hucreler.length; n++) {
      i = hucreler[n];
      y = [i % N > 0 ? i-1 : -1, i % N < N-1 ? i+1 : -1, i-N, i+N];
      for (k = 0; k < 4; k++) if (y[k] >= 0 && y[k] < H && g.kutu[y[k]] && !vur[y[k]]) { vur[y[k]] = 1; l.push(y[k]); }
    }
    for (n = 0; n < l.length; n++) { g.kutu[l[n]]--; g.puan += 40; }
  }
  function dus(g, doldur){
    var x, y, i, k, yer, dolu, yeniSay;
    for (x = 0; x < N; x++) {
      yer = []; dolu = [];
      for (y = N-1; y >= 0; y--) {
        i = y*N+x;
        if (g.bos[i] || g.kutu[i] || g.buz[i]) continue;
        yer.push(i);
        if (g.c[i] !== -1) dolu.push([g.c[i], g.o[i], g.id[i]]);
      }
      for (k = 0; k < yer.length; k++) {
        i = yer[k];
        if (k < dolu.length) { g.c[i] = dolu[k][0]; g.o[i] = dolu[k][1]; g.id[i] = dolu[k][2]; }
        else if (doldur) { g.c[i] = rast(g, g.renk); g.o[i] = 0; g.id[i] = g.sira++; }
        else { g.c[i] = -1; g.o[i] = 0; g.id[i] = 0; }
      }
    }
  }
  function foto(g){ return {bos: g.bos, c: g.c.slice(), o: g.o.slice(), id: g.id.slice(), j: g.j.slice(), buz: g.buz.slice(), kutu: g.kutu.slice(), puan: g.puan, top: g.top.slice(), hamle: g.hamle}; }
  function kaydet(ol, g, t, ek){ if (!ol) return; var f = foto(g), k; f.t = t; if (ek) for (k in ek) f[k] = ek[k]; ol.push(f); }
  /* Eşleşmeler bitene kadar patlat + düşür */
  function akit(g, ol, kaydir, kat){
    var yol, gr, n, m, k, gg, yap, yer, uzun, yatay, dikey, liste, hepsi, fx, adet;
    kat = kat || 1;
    for (var tur = 0; tur < 60; tur++) {
      yol = eslesmeler(g);
      if (!yol.length) break;
      gr = gruplar(yol); yap = []; hepsi = [];
      for (n = 0; n < gr.length; n++) {
        gg = gr[n]; uzun = null; yatay = 0; dikey = 0;
        for (m = 0; m < gg.y.length; m++) { if (!uzun || gg.y[m].h.length > uzun.h.length) uzun = gg.y[m]; if (gg.y[m].dik) dikey = 1; else yatay = 1; }
        var tip = uzun.h.length >= 5 ? 4 : (yatay && dikey ? 3 : (uzun.h.length === 4 ? (uzun.dik ? 1 : 2) : 0));
        if (tip) {
          yer = -1;
          if (kaydir) for (k = 0; k < 2; k++) if (gg.h.indexOf(kaydir[k]) >= 0 && !g.o[kaydir[k]] && !g.buz[kaydir[k]]) { yer = kaydir[k]; break; }
          if (yer < 0) for (k = 0; k < uzun.h.length; k++) { var u = uzun.h[(k + (uzun.h.length >> 1)) % uzun.h.length]; if (!g.o[u] && !g.buz[u]) { yer = u; break; } }
          if (yer >= 0) yap.push([yer, tip, gg.c]);
        }
        for (k = 0; k < gg.h.length; k++) hepsi.push(gg.h[k]);
      }
      fx = [];
      var once = g.puan;
      adet = patlat(g, hepsi, kat, fx, null);
      kutuKomsu(g, hepsi);
      for (n = 0; n < yap.length; n++) {
        yer = yap[n][0];
        if (g.c[yer] !== -1) continue;
        g.c[yer] = yap[n][1] === 4 ? -2 : yap[n][2]; g.o[yer] = yap[n][1]; g.id[yer] = g.sira++; g.puan += 60;
      }
      kaydet(ol, g, 'pat', {fx: fx, kat: kat, kazanc: g.puan - once, adet: adet, yap: yap});
      dus(g, true);
      kaydet(ol, g, 'dus');
      kaydir = null;
      if (kat < 6) kat++;
    }
    return kat;
  }
  /* İki özel şeker (ya da gökkuşağı) yer değiştirince */
  function birlesim(g, a, b, ol){
    var oa = g.o[a], ob = g.o[b], fx = [], l = [], x = b % N, y = (b/N)|0, k, r, o, once = g.puan, adet;
    if (oa === 4 || ob === 4) {
      var bomba = ob === 4 ? b : a, diger = ob === 4 ? a : b;
      o = g.o[diger];
      if (o === 4) { for (k = 0; k < H; k++) { l.push(k); fx.push(['z', b, k]); g.o[k] = 0; } g.puan += 1000; }
      else {
        r = g.c[diger];
        g.o[bomba] = 0;
        l.push(bomba); l.push(diger);
        for (k = 0; k < H; k++) if (g.c[k] === r) {
          if (o && !g.buz[k] && !g.o[k]) g.o[k] = o === 3 ? 3 : 1 + rast(g, 2);
          l.push(k); fx.push(['z', bomba, k]);
        }
        kaydet(ol, g, 'don', {fx: fx.slice()});
      }
    } else {
      g.o[a] = 0; g.o[b] = 0; l.push(a); l.push(b);
      if (oa < 3 && ob < 3) { satir(l, y); sutun(l, x); fx.push(['s', b]); fx.push(['d', b]); }
      else if (oa === 3 && ob === 3) { alan(l, x, y, 2); fx.push(['p', b, 2]); }
      else { for (k = -1; k <= 1; k++) { satir(l, y+k); sutun(l, x+k); if (y+k >= 0 && y+k < N) fx.push(['s', (y+k)*N+x]); if (x+k >= 0 && x+k < N) fx.push(['d', y*N+x+k]); } }
      g.puan += 200;
    }
    adet = patlat(g, l, 2, fx, null);
    kaydet(ol, g, 'pat', {fx: fx, kat: 2, kazanc: g.puan - once, adet: adet, yap: []});
    dus(g, true);
    kaydet(ol, g, 'dus');
  }
  function hedefTamam(g){
    var h = g.hedef, i, k;
    if (h.p && g.puan < h.p) return false;
    if (h.j) for (i = 0; i < H; i++) if (g.j[i]) return false;
    if (h.k) for (i = 0; i < H; i++) if (g.kutu[i]) return false;
    if (h.i) for (i = 0; i < H; i++) if (g.buz[i]) return false;
    if (h.c) for (k = 0; k < h.c.length; k++) if (g.top[h.c[k][0]] < h.c[k][1]) return false;
    return true;
  }
  /* Kazanınca kalan hamleler çizgili şekere dönüp patlar (Şeker Yağmuru) */
  function yagmur(g, ol){
    var n = g.hamle > 12 ? 12 : g.hamle, k, i, yer, secilen = [], fx, once, adet, tur;
    g.puan += g.hamle * 100; g.hamle = 0;
    for (k = 0; k < n; k++) {
      yer = [];
      for (i = 0; i < H; i++) if (g.c[i] >= 0 && !g.o[i] && !g.buz[i]) yer.push(i);
      if (!yer.length) break;
      i = yer[rast(g, yer.length)];
      g.o[i] = 1 + rast(g, 2); secilen.push(i);
    }
    if (secilen.length) kaydet(ol, g, 'don', {fx: [], yagmur: 1});
    for (tur = 0; tur < 8; tur++) {
      var l = [];
      for (i = 0; i < H; i++) if (g.o[i]) l.push(i);
      if (!l.length) break;
      fx = []; once = g.puan;
      adet = patlat(g, l, 2, fx, null);
      kaydet(ol, g, 'pat', {fx: fx, kat: 3, kazanc: g.puan - once, adet: adet, yap: []});
      dus(g, true);
      kaydet(ol, g, 'dus');
      akit(g, ol, null, 2);
    }
  }
  function sonKontrol(g, ol, puanModu){
    if (!puanModu && hedefTamam(g)) { g.bitti = 1; g.kazandi = 1; yagmur(g, ol); return; }
    if (g.hamle <= 0) { g.bitti = 1; return; }
    if (!hamleVar(g)) { karistir(g); kaydet(ol, g, 'kar'); if (!hamleVar(g)) g.bitti = 1; }
  }
  /* m = [a,b] hamle, [-1,i] çekiç, [-2,0] karıştır. Geçersizse false. */
  function oyna(g, m, ol, puanModu){
    var a = m[0], b = m[1], i;
    if (g.bitti) return false;
    if (a === -1) {
      if (b < 0 || b >= H || g.bos[b] || (g.c[b] === -1 && !g.kutu[b])) return false;
      var fx = [['p', b, 0]], once = g.puan, adet = patlat(g, [b], 1, fx, null);
      kaydet(ol, g, 'pat', {fx: fx, kat: 1, kazanc: g.puan - once, adet: adet, yap: []});
      dus(g, true); kaydet(ol, g, 'dus'); akit(g, ol);
      sonKontrol(g, ol, puanModu); return true;
    }
    if (a === -2) { karistir(g); kaydet(ol, g, 'kar'); akit(g, ol); sonKontrol(g, ol, puanModu); return true; }
    if (!gecerli(g, a, b)) return false;
    var ozel = g.o[a] === 4 || g.o[b] === 4 || (g.o[a] && g.o[b]);
    degis(g, a, b); g.hamle--;
    kaydet(ol, g, 'deg', {a: a, b: b});
    if (ozel) { birlesim(g, a, b, ol); akit(g, ol, null, 3); }
    else akit(g, ol, [b, a]);
    sonKontrol(g, ol, puanModu);
    return true;
  }
  return {yeni: yeni, oyna: oyna, gecerli: gecerli, hamleler: hamleler, komsu: komsu, foto: foto, tamam: hedefTamam, eslesmeler: eslesmeler};
})();
ADCJS;
    return $p;
} );
