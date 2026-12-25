<?php

/**
 * Bahçem - çizim (2026-12-25)
 * Ekinler, hayvanlar, köylüler, süsler, ev, ağaç (hepsi kodla çizilir).
 * Oyun kodu parçası; gelistirme/bahcem/build.py üretir, elle değiştirme. Gerekir: Bahçem çekirdeği.
 */
add_filter( 'adc_bh_js', function( $p ) {
    $p[20] = <<<'ADCJS'
/* BAHÇEM çizimleri: her şey 16x16 (ev ve ağaç daha büyük) piksel, kodla çizilir, koyu kenar çizgisi otomatik eklenir. */
(function(){
  var BH = window.BH = window.BH || {};
  var onbellek = {};
  var KOYU = '#3b2450';
  function tuval(w, h){ var c = document.createElement('canvas'); c.width = w; c.height = h; return c; }
  function kalem(x){
    var f = {
      r: function(a, b, w, h, renk){ x.fillStyle = renk; x.fillRect(a, b, w, h); },
      p: function(a, b, renk){ x.fillStyle = renk; x.fillRect(a, b, 1, 1); },
      // piksel elips
      o: function(cx, cy, rx, ry, renk){ x.fillStyle = renk; for (var y = -ry; y <= ry; y++) { var w = Math.round(rx * Math.sqrt(Math.max(0, 1 - (y * y) / (ry * ry + ry * 0.8)))); x.fillRect(cx - w, cy + y, w * 2 + 1, 1); } }
    };
    return f;
  }
  function kenar(c){
    var x = c.getContext('2d'), w = c.width, h = c.height, d = x.getImageData(0, 0, w, h).data;
    var dolu = function(a, b){ return a >= 0 && b >= 0 && a < w && b < h && d[(b * w + a) * 4 + 3] > 10; };
    x.fillStyle = KOYU;
    for (var y = 0; y < h; y++) for (var i = 0; i < w; i++) if (!dolu(i, y) && (dolu(i - 1, y) || dolu(i + 1, y) || dolu(i, y - 1) || dolu(i, y + 1))) x.fillRect(i, y, 1, 1);
    return c;
  }
  function yap(anahtar, w, h, fn, cizgisiz){
    var c = onbellek[anahtar];
    if (c) return c;
    c = tuval(w, h); fn(kalem(c.getContext('2d')));
    if (!cizgisiz) kenar(c);
    return (onbellek[anahtar] = c);
  }
  var Y = '#3fae49', YA = '#7ddc5a', KY = '#2c8a3c';

  /* ---------- ekinler ---------- */
  function ekin(id, asama){ // 0 filiz, 1 büyüyor, 2 hazır
    var e = BH.V.ekin[id], r = e.r, r2 = e.r2;
    return yap('e' + id + asama, 16, 16, function(k){
      if (asama === 0) { k.r(7, 10, 2, 4, Y); k.r(5, 9, 2, 2, YA); k.r(9, 8, 2, 2, YA); return; }
      var s = e.sekil;
      if (asama === 1) {
        if (s === 'basak') { [4, 7, 10].forEach(function(a){ k.r(a, 6, 1, 8, Y); k.r(a + 1, 8, 1, 2, YA); }); }
        else if (s === 'uzun' || s === 'cicek') { k.r(7, 5, 2, 9, Y); k.o(5, 9, 2, 1, YA); k.o(11, 7, 2, 1, YA); k.r(7, 4, 2, 2, YA); }
        else if (s === 'balkabagi') { k.o(5, 11, 3, 2, Y); k.o(11, 10, 3, 2, YA); k.r(7, 9, 2, 4, KY); }
        else { k.o(8, 10, 4, 3, Y); k.o(6, 9, 2, 2, YA); k.p(10, 9, YA); }
        return;
      }
      if (s === 'kok') { k.r(5, 3, 2, 4, Y); k.r(7, 1, 2, 6, YA); k.r(9, 3, 2, 4, Y); k.o(8, 10, 4, 3, r); k.r(7, 14, 2, 1, r); k.p(6, 9, r2); k.r(5, 10, 1, 2, r2); }
      else if (s === 'yaprak') { k.o(8, 10, 6, 4, Y); k.o(8, 8, 4, 4, r); k.o(8, 7, 2, 2, r2); k.r(8, 8, 1, 5, Y); k.p(5, 9, r2); k.p(11, 10, r2); }
      else if (s === 'basak') { [3, 7, 11].forEach(function(a, i){ var u = i === 1 ? 2 : 4; k.r(a + 1, u + 5, 1, 14 - u - 5, '#c9a63a'); k.r(a, u, 3, 6, r); k.p(a, u, r2); k.p(a + 2, u + 2, r2); k.p(a, u + 4, r2); k.p(a + 1, u - 1, r); }); }
      else if (s === 'cali') { k.o(8, 9, 6, 5, Y); k.o(6, 7, 2, 2, YA); [[4, 9], [9, 6], [10, 11], [6, 12]].forEach(function(q){ k.r(q[0], q[1], 3, 3, r); k.p(q[0], q[1], r2); }); }
      else if (s === 'uzun') { k.r(7, 2, 2, 12, Y); k.o(3, 10, 2, 1, YA); k.o(12, 9, 2, 1, YA); [[4, 3], [9, 5]].forEach(function(q){ k.r(q[0], q[1], 3, 6, r); k.p(q[0], q[1] + 1, r2); k.p(q[0] + 1, q[1] + 3, r2); k.p(q[0] + 2, q[1] + 5, r2); k.r(q[0], q[1] + 6, 3, 1, KY); }); }
      else if (s === 'balkabagi') { k.r(7, 3, 2, 3, KY); k.o(11, 4, 2, 1, YA); k.o(8, 10, 6, 4, r); k.r(5, 7, 1, 7, r2); k.r(8, 6, 1, 9, r2); k.r(11, 7, 1, 7, r2); }
      else if (s === 'cicek') { k.r(7, 8, 2, 7, Y); k.o(4, 12, 2, 1, YA); k.o(11, 11, 2, 1, YA); k.o(8, 5, 5, 4, r); k.p(3, 3, r); k.p(13, 3, r); k.o(8, 5, 2, 2, r2); k.p(7, 4, '#fff'); }
      else { k.o(8, 10, 5, 4, Y); [[8, 4], [4, 10], [12, 10]].forEach(function(q){ k.r(q[0] - 1, q[1] - 2, 3, 5, r); k.r(q[0] - 2, q[1] - 1, 5, 3, r); k.p(q[0], q[1], r2); k.p(q[0] - 1, q[1] - 1, '#fff'); }); }
    });
  }

  /* ---------- eşyalar (ambar, menü) ---------- */
  function esya(id){
    if (BH.V.ekin[id]) return ekin(id, 2);
    var u = BH.V.urun[id], r = u.r;
    return yap('u' + id, 16, 16, function(k){
      switch (u.sekil) {
        case 'yumurta': k.o(8, 9, 4, 5, r); k.r(6, 6, 2, 3, '#fff'); break;
        case 'sise': k.r(6, 2, 4, 2, '#3d8bff'); k.r(6, 4, 4, 2, r); k.r(4, 6, 8, 9, r); k.r(4, 9, 8, 3, '#8fc3ff'); break;
        case 'yumak': k.o(8, 8, 5, 5, r); k.r(4, 7, 9, 1, '#c4b2f0'); k.r(5, 10, 7, 1, '#c4b2f0'); k.r(8, 3, 1, 11, '#c4b2f0'); k.r(11, 13, 4, 1, r); break;
        case 'kavanoz': k.r(4, 3, 8, 2, '#ffd9e8'); k.r(5, 5, 6, 1, '#fff'); k.r(3, 6, 10, 9, r); k.r(5, 9, 6, 3, '#fff5d0'); k.r(4, 7, 1, 4, '#ffffff88'); break;
        case 'cuval': k.r(6, 2, 4, 3, r); k.r(5, 4, 6, 2, '#b08a55'); k.o(8, 10, 5, 4, r); if (id === 'gubre') { k.r(7, 8, 2, 4, '#7ddc5a'); k.r(5, 9, 2, 2, '#7ddc5a'); } else k.r(6, 8, 4, 4, '#f4c542'); break;
        case 'ekmek': k.o(8, 9, 7, 4, r); k.r(4, 7, 2, 3, '#ffe0a0'); k.r(8, 6, 2, 3, '#ffe0a0'); k.r(12, 7, 1, 3, '#ffe0a0'); break;
        case 'kek': k.r(3, 8, 10, 6, '#f2c079'); k.r(3, 6, 10, 3, r); k.p(5, 9, r); k.p(9, 9, r); k.r(7, 3, 3, 3, '#ff2e4d'); break;
        case 'peynir': k.r(2, 8, 12, 6, r); k.r(5, 6, 9, 2, r); k.r(9, 4, 5, 2, r); k.r(4, 10, 2, 2, '#e0a800'); k.r(10, 11, 2, 2, '#e0a800'); k.p(8, 8, '#e0a800'); break;
        case 'kazak': k.r(5, 3, 6, 11, r); k.r(2, 4, 3, 8, r); k.r(11, 4, 3, 8, r); k.r(7, 3, 2, 1, '#fff'); k.r(5, 8, 6, 2, '#fff'); k.r(5, 13, 6, 1, '#a00a8c'); break;
        case 'sabun': k.r(3, 7, 10, 7, r); k.r(5, 9, 6, 3, '#e6d5ff'); k.r(11, 3, 2, 2, '#bfe3ff'); k.p(9, 5, '#bfe3ff'); break;
        case 'pasta': k.r(2, 10, 12, 5, r); k.r(4, 6, 8, 4, '#fff0f7'); k.r(2, 10, 12, 1, '#fff'); k.r(7, 3, 2, 3, '#ffcc00'); k.p(7, 2, '#ff7a00'); k.p(4, 12, '#fff'); k.p(8, 12, '#fff'); k.p(11, 12, '#fff'); break;
        case 'odun': k.r(2, 6, 11, 4, r); k.r(4, 10, 11, 4, r); k.o(13, 8, 1, 2, '#f0c98a'); k.o(5, 12, 1, 2, '#f0c98a'); break;
        case 'tas': k.o(6, 11, 4, 3, r); k.o(11, 10, 3, 3, '#c7cddd'); k.r(5, 9, 2, 1, '#e4e8f2'); break;
      }
    });
  }
  function simge(ad){
    return yap('s' + ad, 16, 16, function(k){
      if (ad === 'akce') { k.o(8, 8, 6, 6, '#ffcc00'); k.o(8, 8, 4, 4, '#ffe770'); k.r(7, 5, 2, 7, '#c78f00'); k.r(7, 11, 4, 1, '#c78f00'); k.r(9, 9, 2, 2, '#c78f00'); k.r(5, 8, 5, 1, '#c78f00'); }
      else if (ad === 'cig') { k.r(7, 2, 2, 2, '#4fd8ff'); k.r(6, 4, 4, 2, '#4fd8ff'); k.r(5, 6, 6, 2, '#4fd8ff'); k.o(8, 10, 4, 3, '#4fd8ff'); k.r(6, 8, 1, 3, '#e6fbff'); }
      else if (ad === 'kalp') { k.r(3, 4, 4, 2, '#ff2e6d'); k.r(9, 4, 4, 2, '#ff2e6d'); k.r(2, 5, 12, 4, '#ff2e6d'); k.r(4, 9, 8, 2, '#ff2e6d'); k.r(6, 11, 4, 2, '#ff2e6d'); k.r(4, 5, 2, 2, '#ffb3cc'); }
      else if (ad === 'el') { k.r(5, 6, 7, 8, '#ffcf9e'); k.r(5, 2, 2, 6, '#ffcf9e'); k.r(8, 3, 2, 5, '#ffcf9e'); k.r(11, 4, 2, 5, '#ffcf9e'); k.r(2, 8, 3, 3, '#ffcf9e'); }
      else if (ad === 'tohum') { k.r(3, 3, 10, 12, '#e8b86d'); k.r(3, 3, 10, 3, '#c9944a'); k.r(7, 9, 2, 4, '#3fae49'); k.r(5, 8, 2, 2, '#7ddc5a'); k.r(9, 7, 2, 2, '#7ddc5a'); }
      else if (ad === 'ambar') { k.r(2, 7, 12, 8, '#e2574c'); k.r(1, 5, 14, 3, '#a8332c'); k.r(4, 3, 8, 2, '#a8332c'); k.r(6, 9, 4, 6, '#fff1d6'); k.r(6, 9, 4, 1, '#a8332c'); }
      else if (ad === 'sandik') { k.r(2, 6, 12, 8, '#c98a3f'); k.r(2, 4, 12, 3, '#e0a75a'); k.r(2, 8, 12, 1, '#7a4a1e'); k.r(7, 7, 2, 3, '#ffcc00'); }
      else if (ad === 'mektup') { k.r(2, 4, 12, 9, '#fff6e0'); k.r(3, 5, 2, 1, '#c9a86a'); k.r(5, 6, 2, 1, '#c9a86a'); k.r(11, 5, 2, 1, '#c9a86a'); k.r(9, 6, 2, 1, '#c9a86a'); k.r(7, 7, 2, 2, '#ff2e6d'); }
      else if (ad === 'koy') { k.r(2, 8, 6, 7, '#fff1d6'); k.r(1, 6, 8, 3, '#3d5cff'); k.r(9, 9, 5, 6, '#ffe3f7'); k.r(8, 7, 7, 3, '#ff2bd6'); k.r(4, 11, 2, 4, '#7a4a1e'); k.r(11, 12, 1, 3, '#7a4a1e'); }
      else if (ad === 'kupa') { k.r(4, 2, 8, 6, '#ffcc00'); k.r(2, 3, 2, 3, '#ffcc00'); k.r(12, 3, 2, 3, '#ffcc00'); k.r(6, 8, 4, 2, '#e0a800'); k.r(7, 10, 2, 2, '#ffcc00'); k.r(4, 12, 8, 3, '#a8713f'); k.r(6, 3, 1, 3, '#fff6b0'); }
      else if (ad === 'kitap') { k.r(2, 3, 12, 11, '#7a3cff'); k.r(3, 4, 5, 9, '#fff6e0'); k.r(9, 4, 4, 9, '#fff6e0'); k.r(4, 6, 3, 1, '#c9a86a'); k.r(4, 8, 3, 1, '#c9a86a'); k.r(10, 6, 2, 1, '#c9a86a'); k.r(10, 8, 2, 1, '#c9a86a'); }
      else if (ad === 'kilit') { k.r(5, 3, 6, 2, '#aab2c5'); k.r(4, 4, 2, 5, '#aab2c5'); k.r(10, 4, 2, 5, '#aab2c5'); k.r(3, 8, 10, 7, '#ffcc00'); k.r(7, 10, 2, 3, '#7a4a1e'); }
      else if (ad === 'su') { k.r(3, 6, 8, 8, '#3db8ff'); k.r(11, 7, 2, 2, '#3db8ff'); k.r(13, 5, 2, 2, '#3db8ff'); k.r(1, 7, 2, 5, '#1f7fd1'); k.r(4, 4, 6, 2, '#1f7fd1'); k.p(14, 8, '#9fe2ff'); k.p(13, 10, '#9fe2ff'); }
    });
  }

  /* ---------- hayvanlar ve köylüler ---------- */
  function hayvan(id, kare){
    return yap('h' + id + kare, 16, 16, function(k){
      var z = kare ? 1 : 0;
      if (id === 'tavuk') { k.o(8, 10, 5, 3, '#fff'); k.r(9, 3 + z, 5, 5, '#fff'); k.r(10, 1 + z, 3, 2, '#ff3344'); k.p(12, 5 + z, KOYU); k.r(14, 5 + z, 2, 2, '#ffaa00'); k.r(2, 7, 3, 3, '#e6e0f5'); k.r(6, 14, 1, 2, '#ffaa00'); k.r(10, 14, 1, 2, '#ffaa00'); }
      else if (id === 'inek') { k.r(2, 6, 10, 7, '#fff'); k.r(3, 7, 4, 3, '#3a3140'); k.r(8, 10, 3, 2, '#3a3140'); k.r(9, 2 + z, 6, 7, '#fff'); k.r(9, 2 + z, 2, 2, '#3a3140'); k.r(10, 6 + z, 6, 3, '#ff9fb2'); k.p(10, 4 + z, KOYU); k.p(13, 4 + z, KOYU); k.p(8, 1 + z, '#e8c16a'); k.p(15, 1 + z, '#e8c16a'); k.r(3, 13, 2, 3, '#fff'); k.r(9, 13, 2, 3, '#fff'); }
      else if (id === 'koyun') { k.o(7, 9, 6, 4, '#f6f0ff'); k.o(4, 7, 2, 2, '#fff'); k.o(9, 6, 2, 2, '#fff'); k.r(11, 5 + z, 4, 6, '#5a4a63'); k.r(11, 4 + z, 4, 2, '#fff'); k.p(12, 7 + z, '#fff'); k.p(14, 7 + z, '#fff'); k.r(4, 13, 2, 3, '#5a4a63'); k.r(9, 13, 2, 3, '#5a4a63'); }
      else if (id === 'ari') { k.r(3, 8, 10, 7, '#e8a93a'); k.r(4, 5, 8, 3, '#f4c050'); k.r(6, 3, 4, 2, '#e8a93a'); k.r(3, 10, 10, 1, '#a86b14'); k.r(4, 7, 8, 1, '#a86b14'); k.r(7, 12, 2, 3, KOYU); var a = kare ? 2 : 12; k.r(a, 2, 2, 2, '#ffd400'); k.p(a, 1, '#fff'); k.p(a + 1, 1, '#fff'); }
    });
  }
  var YUZ = {
    nine: { sac: '#e8e8f4', ten: '#ffd2a8', ust: '#a86bff', ek: 'gozluk' }, fikri: { sac: '#7a4a1e', ten: '#f2bd8c', ust: '#3fae49', ek: 'sapka', s: '#e8b86d' },
    rustem: { sac: '#3a3140', ten: '#e0a677', ust: '#ff7a00', ek: 'biyik' }, lale: { sac: '#ff6fae', ten: '#ffd2a8', ust: '#2bd9a0', ek: 'cicek' },
    pitir: { sac: '#ffb000', ten: '#ffd2a8', ust: '#3d5cff', ek: 'sapka', s: '#3d5cff' }, kemal: { sac: '#c9c9d6', ten: '#f2bd8c', ust: '#7a5230', ek: 'sapka', s: '#4a3a5a' },
    mirza: { sac: '#3a3140', ten: '#c98a5b', ust: '#d1247a', ek: 'sapka', s: '#7a3cff' }
  };
  function npc(id){
    var n = YUZ[id];
    return yap('n' + id, 16, 16, function(k){
      k.r(3, 3, 10, 9, n.sac); k.r(4, 2, 8, 1, n.sac); k.r(4, 5, 8, 7, n.ten); k.r(3, 12, 10, 4, n.ust); k.r(7, 12, 2, 1, n.ten);
      k.r(6, 7, 1, 2, KOYU); k.r(9, 7, 1, 2, KOYU); k.p(5, 9, '#ff8fa0'); k.p(10, 9, '#ff8fa0'); k.r(7, 10, 2, 1, '#b5484f');
      if (n.ek === 'gozluk') { k.r(5, 6, 3, 1, '#c79400'); k.r(8, 6, 3, 1, '#c79400'); k.r(7, 0, 3, 2, n.sac); }
      if (n.ek === 'sapka') { k.r(2, 4, 12, 1, n.s); k.r(4, 1, 8, 3, n.s); k.r(4, 3, 8, 1, '#ffcc00'); }
      if (n.ek === 'biyik') { k.r(5, 9, 6, 1, n.sac); k.r(5, 10, 2, 1, n.sac); k.r(9, 10, 2, 1, n.sac); }
      if (n.ek === 'cicek') { k.r(10, 2, 3, 3, '#fff'); k.p(11, 3, '#ffcc00'); }
    });
  }
  function kedi(kare){
    return yap('kedi' + kare, 16, 16, function(k){
      var c = '#ffa23d';
      k.r(4, 9, 8, 5, c); k.r(5, 4, 7, 6, c); k.r(5, 2, 2, 2, c); k.r(10, 2, 2, 2, c);
      if (kare) { k.r(6, 6, 2, 1, KOYU); k.r(9, 6, 2, 1, KOYU); } else { k.r(7, 6, 1, 2, KOYU); k.r(10, 6, 1, 2, KOYU); }
      k.p(8, 8, '#ff6f91'); k.r(2, 7 + (kare ? 1 : 0), 2, 6, c); k.r(6, 12, 4, 2, '#ffe0b8'); k.r(6, 4, 1, 2, '#d97a14'); k.r(9, 4, 1, 2, '#d97a14');
    });
  }

  /* ---------- atölyeler ---------- */
  function atolye(id, kare){
    return yap('a' + id + kare, 16, 16, function(k){
      if (id === 'degirmen') { k.r(5, 7, 6, 9, '#f0dcb8'); k.r(4, 5, 8, 3, '#d9534f'); k.r(7, 12, 2, 4, '#7a4a1e'); if (kare) { k.r(7, 0, 2, 13, '#fff'); k.r(2, 5, 12, 2, '#fff'); } else { for (var i = 0; i < 11; i++) { k.r(2 + i, 1 + i, 2, 2, '#fff'); k.r(12 - i, 1 + i, 2, 2, '#fff'); } } k.r(7, 5, 2, 2, '#7a4a1e'); }
      else if (id === 'firin') { k.r(2, 6, 12, 10, '#c9735a'); k.r(3, 4, 10, 2, '#c9735a'); k.r(5, 9, 6, 5, KOYU); k.r(6, 11 - kare, 4, 3 + kare, '#ff8a00'); k.r(7, 12, 2, 2, '#ffd400'); k.r(10, 1, 3, 3, '#8a5a4a'); k.r(2, 9, 2, 1, '#e8a48a'); k.r(12, 12, 2, 1, '#e8a48a'); }
      else if (id === 'kazan') { k.o(8, 10, 6, 4, '#4a4a63'); k.r(1, 6, 14, 2, '#6a6a86'); k.r(3, 6, 10, 1, '#d7263d'); k.r(4 + kare * 4, 3 - kare, 2, 2, '#ff7a90'); k.r(3, 14, 2, 2, '#6a6a86'); k.r(11, 14, 2, 2, '#6a6a86'); k.r(5, 9, 2, 3, '#7a7a99'); }
      else if (id === 'mandira') { k.r(2, 7, 12, 9, '#fff'); k.r(1, 4, 14, 4, '#3d8bff'); k.r(4, 2, 8, 2, '#3d8bff'); k.r(3, 10, 4, 6, '#8a5a2b'); k.r(9, 10, 4, 3, '#ffd84a'); if (kare) k.p(12, 1, '#fff'); }
      else { k.r(2, 3, 2, 13, '#a8713f'); k.r(12, 3, 2, 13, '#a8713f'); k.r(2, 3, 12, 2, '#c98f55'); k.r(4, 5, 8, 7, '#ff2bd6'); for (var j = 5; j < 11; j += 2) k.r(j, 5, 1, 7, '#ffd9f5'); k.r(4, 10 - kare * 3, 8, 1, '#7a4a1e'); }
    });
  }

  /* ---------- süsler ---------- */
  function sus(id){
    if (id.indexOf('h_') === 0) {
      return yap('d' + id, 16, 16, function(k){
        k.r(3, 12, 10, 4, '#c7cddd'); k.r(5, 10, 6, 2, '#e4e8f2');
        var r = { h_nine: '#a86bff', h_fikri: '#3fae49', h_rustem: '#ffcc00', h_lale: '#ff2bd6', h_pitir: '#ff2e4d', h_kemal: '#3db8ff' }[id];
        if (id === 'h_nine') { k.r(4, 2, 2, 9, r); k.r(4, 7, 8, 2, r); k.r(10, 8, 2, 3, r); }
        else if (id === 'h_fikri') { k.o(8, 6, 3, 4, '#e8b86d'); k.r(7, 0, 2, 3, r); k.r(9, 0, 2, 2, r); }
        else if (id === 'h_rustem') { k.r(3, 4, 11, 3, r); k.r(6, 7, 4, 4, r); }
        else if (id === 'h_lale') { k.r(5, 1, 6, 6, r); k.r(5, 1, 2, 2, '#ffcc00'); k.r(9, 3, 2, 2, '#3db8ff'); k.r(7, 7, 2, 4, '#3fae49'); }
        else if (id === 'h_pitir') { k.r(4, 2, 8, 7, r); k.r(6, 4, 4, 2, '#fff'); k.p(8, 6, '#fff'); k.r(7, 9, 2, 2, '#7a4a1e'); }
        else { k.o(8, 5, 4, 4, '#fff'); k.r(8, 2, 1, 4, KOYU); k.r(8, 5, 3, 1, KOYU); k.r(7, 9, 2, 2, r); }
      });
    }
    return yap('d' + id, 16, 16, function(k){
      var i;
      switch (id) {
        case 'cit': for (i = 1; i < 16; i += 5) { k.r(i, 5, 3, 11, '#fff'); k.r(i + 1, 3, 1, 2, '#fff'); } k.r(0, 8, 16, 2, '#f0ecfa'); k.r(0, 12, 16, 2, '#f0ecfa'); break;
        case 'mantar': k.r(6, 9, 4, 6, '#fff1d6'); k.o(8, 7, 6, 3, '#ff2e4d'); k.r(5, 5, 2, 2, '#fff'); k.r(10, 7, 2, 2, '#fff'); k.p(8, 4, '#fff'); break;
        case 'saksi': k.r(4, 10, 8, 2, '#e07b4a'); k.r(5, 12, 6, 4, '#c9602f'); k.r(7, 6, 2, 4, '#3fae49'); [[4, 3, '#ff2bd6'], [10, 4, '#ffcc00'], [7, 1, '#3db8ff']].forEach(function(q){ k.r(q[0], q[1], 3, 3, q[2]); k.p(q[0] + 1, q[1] + 1, '#fff'); }); break;
        case 'tasyol': [[1, 2], [8, 1], [3, 9], [10, 8]].forEach(function(q){ k.r(q[0], q[1], 5, 5, '#c7cddd'); k.r(q[0] + 1, q[1] + 1, 2, 1, '#e4e8f2'); }); break;
        case 'fener': k.r(7, 8, 2, 8, '#4a3a5a'); k.r(5, 2, 6, 6, '#ffe770'); k.r(4, 1, 8, 1, '#4a3a5a'); k.r(4, 8, 8, 1, '#4a3a5a'); k.r(7, 3, 2, 4, '#fff'); break;
        case 'bank': k.r(1, 5, 14, 3, '#c98f55'); k.r(1, 10, 14, 3, '#e0a75a'); k.r(2, 8, 2, 8, '#8a5a2b'); k.r(12, 8, 2, 8, '#8a5a2b'); break;
        case 'korkuluk': k.r(7, 9, 2, 7, '#8a5a2b'); k.r(1, 8, 14, 2, '#8a5a2b'); k.r(4, 8, 8, 5, '#3d5cff'); k.r(5, 3, 6, 5, '#ffd9a0'); k.r(3, 3, 10, 1, '#c98a3f'); k.r(5, 0, 6, 3, '#c98a3f'); k.p(6, 5, KOYU); k.p(9, 5, KOYU); k.r(6, 6, 4, 1, '#b5484f'); break;
        case 'kuyu': k.r(2, 9, 12, 7, '#aab2c5'); k.r(3, 9, 10, 2, '#3db8ff'); k.r(3, 3, 1, 6, '#8a5a2b'); k.r(12, 3, 1, 6, '#8a5a2b'); k.r(1, 1, 14, 3, '#e2574c'); k.r(4, 12, 3, 1, '#c7cddd'); k.r(9, 14, 3, 1, '#c7cddd'); break;
        case 'kedievi': k.r(3, 7, 10, 9, '#ffd9a0'); k.r(2, 5, 12, 3, '#ff2bd6'); k.r(4, 3, 8, 2, '#ff2bd6'); k.o(8, 12, 2, 3, KOYU); k.p(7, 11, '#ffcc00'); k.p(9, 11, '#ffcc00'); break;
        case 'kemer': k.r(1, 5, 3, 11, '#3fae49'); k.r(12, 5, 3, 11, '#3fae49'); k.r(3, 2, 10, 3, '#3fae49'); [[2, 7], [13, 11], [1, 13], [4, 2], [9, 3], [13, 6]].forEach(function(q){ k.r(q[0], q[1], 2, 2, '#ff3d7f'); }); break;
        case 'havuz': k.o(8, 10, 7, 5, '#aab2c5'); k.o(8, 10, 5, 3, '#3db8ff'); k.r(5, 9, 4, 2, '#3fae49'); k.r(6, 7, 2, 2, '#ff9fcb'); k.r(10, 11, 2, 1, '#bdeeff'); break;
        case 'sakura': k.r(7, 9, 2, 7, '#8a5a2b'); k.o(8, 6, 7, 5, '#ffb3d1'); k.o(5, 5, 3, 3, '#ffd1e3'); k.p(11, 4, '#fff'); k.p(9, 8, '#ff6fae'); k.p(4, 8, '#ff6fae'); k.p(12, 7, '#ff6fae'); break;
        case 'ceshme': k.r(2, 12, 12, 4, '#f0ecfa'); k.r(3, 11, 10, 1, '#3db8ff'); k.r(7, 5, 2, 7, '#f0ecfa'); k.r(4, 6, 8, 2, '#d9d4ee'); k.r(7, 1, 2, 4, '#3db8ff'); k.r(4, 3, 1, 3, '#9fe2ff'); k.r(11, 3, 1, 3, '#9fe2ff'); break;
        case 'degsus': k.r(7, 7, 2, 9, '#8a5a2b'); k.r(7, 0, 2, 7, '#ff2e4d'); k.r(9, 6, 6, 2, '#ffcc00'); k.r(7, 8, 2, 5, '#3db8ff'); k.r(1, 6, 6, 2, '#3fae49'); k.r(7, 6, 2, 2, '#fff'); break;
        case 'altinkedi': k.r(3, 13, 10, 3, '#c7cddd'); k.r(5, 8, 6, 5, '#ffcc00'); k.r(4, 3, 8, 6, '#ffcc00'); k.r(4, 1, 2, 2, '#ffcc00'); k.r(10, 1, 2, 2, '#ffcc00'); k.p(6, 5, KOYU); k.p(9, 5, KOYU); k.r(7, 7, 2, 1, '#ff6f91'); k.r(12, 9, 2, 4, '#e0a800'); k.r(6, 4, 1, 1, '#fff6b0'); break;
        case 'kopru': ['#ff2e4d', '#ff8a00', '#ffcc00', '#2bd97a', '#3db8ff', '#a86bff'].forEach(function(c, j){ k.r(j + 1, 9 - j, 1, 7 - 0, c); k.r(j + 1, 9 - j, 14 - j * 2, 1, c); k.r(14 - j, 9 - j, 1, 7, c); }); break;
        case 'cuce': k.r(5, 10, 6, 6, '#3d5cff'); k.r(5, 5, 6, 4, '#ffd2a8'); k.r(4, 8, 8, 4, '#fff'); k.r(5, 3, 6, 2, '#ff2e4d'); k.r(6, 1, 4, 2, '#ff2e4d'); k.p(7, 0, '#ff2e4d'); k.p(6, 6, KOYU); k.p(9, 6, KOYU); break;
        case 'salincak': k.r(1, 1, 14, 2, '#c98f55'); k.r(2, 3, 1, 13, '#8a5a2b'); k.r(13, 3, 1, 13, '#8a5a2b'); k.r(5, 3, 1, 8, '#aab2c5'); k.r(10, 3, 1, 8, '#aab2c5'); k.r(4, 11, 8, 2, '#ff2bd6'); break;
        case 'flama': k.r(2, 0, 2, 16, '#8a5a2b'); k.r(4, 1, 11, 3, '#ff2bd6'); k.r(4, 4, 8, 3, '#ffcc00'); k.r(4, 7, 5, 3, '#3db8ff'); break;
        case 'kristal': k.r(7, 1, 2, 2, '#e6fbff'); k.r(5, 3, 6, 9, '#8ff0ff'); k.r(3, 6, 2, 6, '#b79bff'); k.r(11, 7, 2, 5, '#b79bff'); k.r(3, 12, 10, 3, '#6a5a9a'); k.r(6, 4, 1, 6, '#fff'); break;
      }
    });
  }

  function ev(n){
    return yap('ev' + n, 48, 40, function(k){
      var duvar = ['#b9a58a', '#8fd0ff', '#ffe3f7', '#fff1d6', '#f4eeff'][n], cati = ['#7a6a5a', '#e2574c', '#ff2bd6', '#c0392b', '#5a3cff'][n];
      var i;
      k.r(6, 18, 36, 20, duvar);
      for (i = 0; i < 12; i++) k.r(3 + i * 2, 18 - i, 42 - i * 4, 1, cati);
      if (n >= 3) { k.r(33, 3, 6, 10, '#a8713f'); }
      if (n >= 4) { k.r(21, 1, 6, 6, '#f4eeff'); k.r(23, 2, 2, 3, '#ffe770'); k.r(20, 0, 8, 1, cati); }
      k.r(20, 26, 9, 12, '#8a5a2b'); k.p(27, 32, '#ffcc00');
      var cam = n ? '#ffe770' : '#4a3a5a';
      k.r(9, 23, 7, 7, cam); k.r(33, 23, 7, 7, cam); k.r(12, 23, 1, 7, KOYU); k.r(36, 23, 1, 7, KOYU);
      if (n === 0) { k.r(8, 20, 9, 1, '#6a5a4a'); k.r(31, 32, 8, 1, '#8a7a66'); k.r(14, 12, 4, 2, '#4a3a5a'); k.r(10, 33, 2, 5, '#3fae49'); }
      if (n >= 2) for (i = 0; i < 4; i++) { k.r(8 + i * 2, 31, 2, 2, ['#ff2e4d', '#ffcc00', '#3db8ff', '#ff2bd6'][i]); k.r(32 + i * 2, 31, 2, 2, ['#ffcc00', '#ff2bd6', '#ff2e4d', '#3db8ff'][i]); k.r(8, 33, 8, 1, '#3fae49'); k.r(32, 33, 8, 1, '#3fae49'); }
    });
  }
  function agac(asama){
    return yap('agac' + asama, 40, 48, function(k){
      k.r(17, 28, 6, 18, '#8a5a2b'); k.r(13, 44, 14, 3, '#8a5a2b'); k.r(18, 32, 1, 10, '#a8713f');
      if (asama === 0) {
        var d = '#8a5a2b', j;
        k.r(17, 14, 5, 15, d);
        for (j = 0; j < 9; j++) { k.r(16 - j, 27 - j, 3, 2, d); k.r(21 + j, 23 - j, 3, 2, d); k.r(18 - Math.floor(j / 2), 14 - j, 2, 2, d); }
        k.r(8, 13, 2, 7, d); k.r(30, 9, 2, 7, d); k.r(22, 8, 2, 8, d);
        k.r(6, 12, 3, 3, '#7ddc5a'); k.r(31, 8, 3, 3, '#7ddc5a'); k.r(14, 4, 3, 3, '#ff9fcb'); return; }
      var yap1 = asama >= 4 ? '#ffb3d1' : (asama >= 2 ? '#3fae49' : '#6fbf6a'), ac = asama >= 4 ? '#ffd9ea' : '#7ddc5a';
      var b = 7 + Math.min(asama, 4) * 2;
      k.o(20, 26 - b / 2, b + 3, b, yap1); k.o(20 - b / 2, 24 - b / 2, b / 2 + 1 | 0, b / 2 | 0, ac); k.o(24, 20 - b / 2, 4, 3, ac);
      if (asama >= 3) [[10, 18], [26, 12], [18, 8], [30, 22], [14, 26]].forEach(function(q){ k.r(q[0], q[1], 2, 2, asama >= 5 ? '#ffcc00' : '#ff6fae'); });
      if (asama >= 5) [[20, 4], [8, 12], [32, 14], [22, 20]].forEach(function(q){ k.r(q[0] - 1, q[1], 3, 1, '#fff7a8'); k.r(q[0], q[1] - 1, 1, 3, '#fff7a8'); });
    });
  }
  function kusKelebek(kare){
    return yap('kel' + kare, 16, 16, function(k){
      var w = kare ? 2 : 5;
      k.r(8 - w, 4, w, 5, '#ff2bd6'); k.r(9, 4, w, 5, '#ff2bd6'); k.r(8 - w, 9, w - 1, 3, '#ffcc00'); k.r(10, 9, w - 1, 3, '#ffcc00'); k.r(8, 3, 1, 10, KOYU); k.p(7, 2, KOYU); k.p(9, 2, KOYU);
    });
  }
  var urlOn = {};
  function url(c){ var k = c._no || (c._no = 'c' + Math.random()); return urlOn[k] || (urlOn[k] = c.toDataURL()); }

  BH.C = {tuval: tuval, ekin: ekin, esya: esya, simge: simge, hayvan: hayvan, npc: npc, kedi: kedi, atolye: atolye, sus: sus, ev: ev, agac: agac, kelebek: kusKelebek, url: url, KOYU: KOYU};
})();
ADCJS;
    return $p;
} );
