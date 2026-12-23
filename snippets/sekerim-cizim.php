<?php

/**
 * Şekerim - çizim ve ses (2026-12-23)
 * Şekerler, maskot, sesler ve ezgi (hepsi kodla üretilir).
 * Oyun kodu parçası; gelistirme/sekerim/build.py üretir, elle değiştirme. Gerekir: Şekerim çekirdeği.
 */
add_filter( 'adc_sk_js', function( $p ) {
    $p[30] = <<<'ADCJS'
/* Şekerim: çizim ve ses. Her şey kodla çizilir (hazır görsel yok). */
(function(){
  var SK = window.SK;
  /* 0 çilek kalp, 1 portakal baklava, 2 limon damla, 3 nane kare, 4 yaban mersini, 5 üzüm yıldız: hem renk hem şekil farklı */
  var RENK = [['#ff4d7a','#c81e54','#ffc2d1'],['#ff9a2e','#d66a00','#ffd9a8'],['#ffd92e','#c79a00','#fff3b0'],
    ['#35cf72','#14904a','#c3f5d5'],['#3d9bff','#1c5fd1','#c4e0ff'],['#a95cf5','#7426c4','#e2c8ff']];
  SK.RENK = RENK;
  function yol(x, t, r){
    var i, a, q;
    x.beginPath();
    if (t === 0) { x.moveTo(0, r*.92); x.bezierCurveTo(-r*1.45, -r*.05, -r*.72, -r*1.3, 0, -r*.48); x.bezierCurveTo(r*.72, -r*1.3, r*1.45, -r*.05, 0, r*.92); }
    else if (t === 1) { q = r*.3; x.moveTo(-q, -r+q*.6); x.quadraticCurveTo(0, -r*1.1, q, -r+q*.6); x.lineTo(r-q*.6, -q); x.quadraticCurveTo(r*1.1, 0, r-q*.6, q); x.lineTo(q, r-q*.6); x.quadraticCurveTo(0, r*1.1, -q, r-q*.6); x.lineTo(-r+q*.6, q); x.quadraticCurveTo(-r*1.1, 0, -r+q*.6, -q); }
    else if (t === 2) { x.moveTo(0, -r); x.bezierCurveTo(r*.3, -r*.55, r*.95, -r*.15, r*.9, r*.3); x.bezierCurveTo(r*.85, r*.75, r*.45, r*.96, 0, r*.96); x.bezierCurveTo(-r*.45, r*.96, -r*.85, r*.75, -r*.9, r*.3); x.bezierCurveTo(-r*.95, -r*.15, -r*.3, -r*.55, 0, -r); }
    else if (t === 3) { q = r*.42; a = r*.84; x.moveTo(-a+q, -a); x.arcTo(a, -a, a, a, q); x.arcTo(a, a, -a, a, q); x.arcTo(-a, a, -a, -a, q); x.arcTo(-a, -a, a, -a, q); }
    else if (t === 4) { x.arc(0, 0, r*.92, 0, 6.2832); }
    else { for (i = 0; i < 10; i++) { a = -1.5708 + i*.6283; q = i % 2 ? r*.62 : r*1.04; x[i ? 'lineTo' : 'moveTo'](Math.cos(a)*q, Math.sin(a)*q + r*.04); } }
    x.closePath();
  }
  function yuz(x, r, goz, renk){
    x.fillStyle = '#2b1638';
    if (goz === 1) { x.strokeStyle = '#2b1638'; x.lineWidth = r*.09; x.lineCap = 'round'; x.beginPath(); x.arc(-r*.3, r*.02, r*.12, 3.6, 5.8); x.stroke(); x.beginPath(); x.arc(r*.3, r*.02, r*.12, 3.6, 5.8); x.stroke(); }
    else { x.beginPath(); x.arc(-r*.3, 0, r*.12, 0, 6.29); x.arc(r*.3, 0, r*.12, 0, 6.29); x.fill(); x.fillStyle = '#fff'; x.beginPath(); x.arc(-r*.26, -r*.04, r*.045, 0, 6.29); x.arc(r*.34, -r*.04, r*.045, 0, 6.29); x.fill(); }
    x.strokeStyle = '#2b1638'; x.lineWidth = r*.08; x.lineCap = 'round'; x.beginPath(); x.arc(0, r*.12, r*.15, .3, 2.84); x.stroke();
    x.fillStyle = renk; x.globalAlpha = .75; x.beginPath(); x.arc(-r*.52, r*.2, r*.11, 0, 6.29); x.arc(r*.52, r*.2, r*.11, 0, 6.29); x.fill(); x.globalAlpha = 1;
  }
  function tuval(b){ var c = document.createElement('canvas'); c.width = c.height = b; return c; }
  var onbellek = {};
  function parlak(x, ex, ey, gx, gy, aci, a){
    var g = x.createLinearGradient(0, ey - gy, 0, ey + gy);
    g.addColorStop(0, 'rgba(255,255,255,' + a + ')'); g.addColorStop(1, 'rgba(255,255,255,0)');
    x.fillStyle = g; x.beginPath(); x.ellipse(ex, ey, gx, gy, aci, 0, 6.29); x.fill();
  }
  function pirilti(x, px, py, r){
    x.fillStyle = '#fff'; x.beginPath(); x.moveTo(px, py - r); x.quadraticCurveTo(px, py, px + r, py); x.quadraticCurveTo(px, py, px, py + r);
    x.quadraticCurveTo(px, py, px - r, py); x.quadraticCurveTo(px, py, px, py - r); x.fill();
  }
  /* Kenarın içine gölge ya da ışık: şekere hacim verir (sadece resim bir kez hazırlanırken) */
  function icGolge(x, t, r, renk, dx, dy, bulanik){
    x.save(); yol(x, t, r); x.clip();
    yol(x, t, r); x.rect(r*3, -r*3, -r*6, r*6);
    x.shadowColor = renk; x.shadowBlur = bulanik; x.shadowOffsetX = dx; x.shadowOffsetY = dy;
    x.fillStyle = '#000'; x.fill('evenodd'); x.restore();
  }
  function govde(x, t, r, k, px){
    var g;
    x.save(); x.shadowColor = 'rgba(25,8,60,.55)'; x.shadowBlur = px*.06; x.shadowOffsetY = px*.045;
    yol(x, t, r); x.fillStyle = k[1]; x.fill(); x.restore();
    g = x.createRadialGradient(-r*.35, -r*.5, r*.08, 0, 0, r*1.25);
    g.addColorStop(0, k[2]); g.addColorStop(.4, k[0]); g.addColorStop(1, k[1]);
    yol(x, t, r); x.fillStyle = g; x.fill();
    icGolge(x, t, r, k[3], -px*.035, -px*.07, px*.09);
    icGolge(x, t, r, 'rgba(255,255,255,.75)', px*.025, px*.035, px*.05);
    /* ortadaki jöle kabarıklığı */
    x.save(); x.translate(0, t === 2 ? r*.14 : 0); g = x.createLinearGradient(0, -r*.6, 0, r*.6);
    g.addColorStop(0, k[2]); g.addColorStop(.5, k[0]); g.addColorStop(1, k[1]);
    x.globalAlpha = .8; yol(x, t, r*.56); x.fillStyle = g; x.fill(); x.globalAlpha = 1;
    icGolge(x, t, r*.56, 'rgba(255,255,255,.7)', -px*.015, -px*.025, px*.03);
    x.restore();
    yol(x, t, r); x.lineWidth = px*.025; x.strokeStyle = k[3]; x.stroke();
  }
  var TON = [['#ff2d55','#c9002e','#ff9db0','#7a0019'],['#ff9500','#e25f00','#ffd27a','#8f3600'],['#ffd60a','#e8a200','#fff59a','#9a6200'],
    ['#32d74b','#0f9d2f','#b6ff9e','#05621a'],['#1e90ff','#0a56d6','#9fdcff','#022f86'],['#b44cff','#7b14d8','#e7b4ff','#430080']];
  /* t: renk, o: özel */
  SK.seker = function(t, o, px){
    var an = t + '_' + o + '_' + px, c = onbellek[an];
    if (c) return c;
    c = onbellek[an] = tuval(px);
    var x = c.getContext('2d'), r = px*.44, i, a, g, k = TON[t] || TON[0];
    x.translate(px/2, px/2);
    if (o === 4) {
      /* gökkuşağı küre */
      r = px*.42;
      x.save(); x.shadowColor = '#fff'; x.shadowBlur = px*.09; x.fillStyle = '#fff'; x.beginPath(); x.arc(0, 0, r, 0, 6.29); x.fill(); x.restore();
      for (i = 0; i < 6; i++) { x.beginPath(); x.moveTo(0, 0); a = i*1.0472; x.quadraticCurveTo(Math.cos(a - .2)*r*.7, Math.sin(a - .2)*r*.7, Math.cos(a)*r, Math.sin(a)*r); x.arc(0, 0, r, a, a + 1.0472); x.quadraticCurveTo(Math.cos(a + .85)*r*.7, Math.sin(a + .85)*r*.7, 0, 0); x.fillStyle = TON[i][0]; x.fill(); }
      g = x.createRadialGradient(-r*.3, -r*.4, r*.1, 0, 0, r); g.addColorStop(0, 'rgba(255,255,255,.55)'); g.addColorStop(.55, 'rgba(255,255,255,0)'); g.addColorStop(1, 'rgba(30,0,70,.55)');
      x.fillStyle = g; x.beginPath(); x.arc(0, 0, r, 0, 6.29); x.fill();
      x.lineWidth = px*.035; x.strokeStyle = '#fff'; x.stroke();
      parlak(x, -r*.25, -r*.55, r*.45, r*.24, -.4, .95);
      pirilti(x, 0, 0, r*.42); pirilti(x, r*.45, r*.4, r*.2); pirilti(x, -r*.5, r*.25, r*.16);
      return c;
    }
    if (o === 3) {
      /* paketli: ışıltılı şeffaf ambalaj, köşelerde kıvrım */
      x.save(); x.shadowColor = k[0]; x.shadowBlur = px*.1; x.fillStyle = k[1];
      for (i = 0; i < 4; i++) { x.save(); x.rotate(.7854 + i*1.5708); x.beginPath(); x.moveTo(r*.8, 0); x.lineTo(r*1.22, -r*.34); x.quadraticCurveTo(r*1.05, 0, r*1.22, r*.34); x.closePath(); x.fill(); x.restore(); }
      x.restore();
      govde(x, 3, r*.98, k, px);
      x.save(); x.scale(.64, .64); govde(x, t, r, k, px); x.restore();
      x.lineWidth = px*.045; x.strokeStyle = 'rgba(255,255,255,.95)'; yol(x, 3, r*.9); x.stroke();
      parlak(x, 0, -r*.52, r*.6, r*.2, 0, .8);
      pirilti(x, r*.52, -r*.5, r*.28); pirilti(x, -r*.55, r*.45, r*.2);
      return c;
    }
    govde(x, t, r, k, px);
    if (o === 1 || o === 2) {
      x.save(); yol(x, t, r); x.clip(); if (o === 2) x.rotate(1.5708);
      x.lineCap = 'round';
      for (i = -1; i <= 1; i++) {
        x.lineWidth = r*.22; x.strokeStyle = k[3]; x.beginPath(); x.moveTo(-r*1.2, i*r*.5 + r*.05); x.quadraticCurveTo(0, i*r*.5 - r*.19, r*1.2, i*r*.5 + r*.05); x.stroke();
        x.lineWidth = r*.17; x.strokeStyle = '#fff'; x.beginPath(); x.moveTo(-r*1.2, i*r*.5); x.quadraticCurveTo(0, i*r*.5 - r*.24, r*1.2, i*r*.5); x.stroke();
      }
      x.restore();
      yol(x, t, r); x.lineWidth = px*.025; x.strokeStyle = k[3]; x.stroke();
    }
    x.save(); yol(x, t, r); x.clip();
    parlak(x, t === 2 ? -r*.18 : -r*.22, t === 2 ? -r*.22 : -r*.52, r*(t === 2 ? .3 : .5), r*.24, -.45, .95);
    parlak(x, r*.2, r*.72, r*.4, r*.1, -.15, .5);
    x.restore();
    pirilti(x, -r*.42, t === 2 ? r*.05 : -r*.4, r*.17);
    return c;
  };
  /* Maskot: renk, aksesuar, ruh hâli (0 gülümser, 1 sevinçli) */
  SK.maskot = function(cv, renk, aks, hal, tac){
    var x = cv.getContext('2d'), w = cv.width, r = w*.3, i, a;
    var P = [['#ff8fc0','#e0559a'],['#7fe3c0','#2fae86'],['#ffe066','#d9ad12'],['#c3a6ff','#8b63e0'],['#8fd0ff','#3f95d8']][renk] || ['#ff8fc0','#e0559a'];
    x.setTransform(1,0,0,1,0,0); x.clearRect(0, 0, w, w); x.translate(w/2, w*.56);
    if (aks === 5) { x.fillStyle = '#fff'; x.strokeStyle = P[1]; x.lineWidth = w*.015; for (i = -1; i < 2; i += 2) { x.beginPath(); x.ellipse(i*r*1.2, -r*.2, r*.55, r*.3, i*-.5, 0, 6.29); x.fill(); x.stroke(); } }
    x.fillStyle = P[1]; for (i = -1; i < 2; i += 2) { x.beginPath(); x.moveTo(i*r*.8, 0); x.lineTo(i*r*1.55, -r*.45); x.lineTo(i*r*1.55, r*.45); x.closePath(); x.fill(); x.beginPath(); x.ellipse(i*r*.45, r*.98, r*.26, r*.16, 0, 0, 6.29); x.fill(); }
    var g = x.createRadialGradient(-r*.3, -r*.4, r*.1, 0, 0, r*1.1); g.addColorStop(0, '#fff'); g.addColorStop(.25, P[0]); g.addColorStop(1, P[1]);
    x.fillStyle = g; x.beginPath(); x.arc(0, 0, r, 0, 6.29); x.fill(); x.lineWidth = w*.02; x.strokeStyle = P[1]; x.stroke();
    yuz(x, r*.95, hal, '#ff4d88');
    if (hal === 1) { x.fillStyle = '#c2185b'; x.beginPath(); x.arc(0, r*.14, r*.17, 0, 3.1416); x.fill(); }
    x.fillStyle = '#ff2bd6';
    if (aks === 1) { for (i = -1; i < 2; i += 2) { x.beginPath(); x.moveTo(r*.45, -r*.78); x.lineTo(r*.45 + i*r*.42, -r*1.05); x.lineTo(r*.45 + i*r*.42, -r*.55); x.closePath(); x.fill(); } x.beginPath(); x.arc(r*.45, -r*.8, r*.11, 0, 6.29); x.fill(); }
    if (aks === 2) { x.fillStyle = '#3d5cff'; x.beginPath(); x.ellipse(0, -r*.9, r*.62, r*.2, 0, 0, 6.29); x.fill(); x.beginPath(); x.arc(0, -r*.98, r*.4, 3.1416, 0); x.fill(); x.fillStyle = '#ffcc00'; x.fillRect(-r*.4, -r*1.02, r*.8, r*.09); }
    if (aks === 3) { x.strokeStyle = '#2b1638'; x.lineWidth = w*.018; x.beginPath(); x.arc(-r*.3, 0, r*.23, 0, 6.29); x.moveTo(r*.53, 0); x.arc(r*.3, 0, r*.23, 0, 6.29); x.moveTo(-r*.07, 0); x.lineTo(r*.07, 0); x.stroke(); }
    if (aks === 4) { x.beginPath(); x.moveTo(-r*.4, -r*.86); x.lineTo(0, -r*1.65); x.lineTo(r*.4, -r*.86); x.closePath(); x.fill(); x.fillStyle = '#ffcc00'; x.beginPath(); x.arc(0, -r*1.65, r*.12, 0, 6.29); x.fill(); x.fillStyle = '#fff'; x.fillRect(-r*.2, -r*1.2, r*.4, r*.1); }
    if (aks === 6 || tac) { x.fillStyle = tac ? '#ffd700' : '#ffcc00'; x.strokeStyle = '#a87800'; x.lineWidth = w*.012; x.beginPath(); x.moveTo(-r*.5, -r*.82); x.lineTo(-r*.55, -r*1.4); x.lineTo(-r*.22, -r*1.12); x.lineTo(0, -r*1.5); x.lineTo(r*.22, -r*1.12); x.lineTo(r*.55, -r*1.4); x.lineTo(r*.5, -r*.82); x.closePath(); x.fill(); x.stroke(); }
    if (aks === 7) { x.strokeStyle = '#ffcc00'; x.lineWidth = w*.03; x.beginPath(); x.ellipse(0, -r*1.38, r*.55, r*.16, 0, 0, 6.29); x.stroke(); x.fillStyle = '#ffcc00'; for (i = 0; i < 3; i++) { a = 3.6 + i*1.1; x.beginPath(); x.arc(Math.cos(a)*r*1.45, Math.sin(a)*r*1.3, r*.07, 0, 6.29); x.fill(); } }
  };

  /* ---------- ses: tarayıcıda üretilir ---------- */
  var ac = null, ana = null, muzikZ = null, adim = 0;
  var ayar = {e: 1, m: 1};
  try { var k0 = JSON.parse(localStorage.getItem('adc_sk_ses')); if (k0) ayar = k0; } catch (e) {}
  var DIZI = [523.25, 587.33, 659.25, 783.99, 880, 1046.5, 1174.66, 1318.5, 1567.98, 1760];
  function hazir(){
    if (!ac) { var A = window.AudioContext || window.webkitAudioContext; if (!A) return null; ac = new A(); ana = ac.createGain(); ana.gain.value = .9; ana.connect(ac.destination); }
    if (ac.state === 'suspended') ac.resume();
    return ac;
  }
  function nota(f, gec, sur, guc, tip, kay){
    var t = ac.currentTime + (gec || 0), o = ac.createOscillator(), g = ac.createGain();
    o.type = tip || 'sine'; o.frequency.setValueAtTime(f, t); if (kay) o.frequency.exponentialRampToValueAtTime(kay, t + sur);
    g.gain.setValueAtTime(.0001, t); g.gain.linearRampToValueAtTime(guc, t + .012); g.gain.exponentialRampToValueAtTime(.0001, t + sur);
    o.connect(g); g.connect(ana); o.start(t); o.stop(t + sur + .02);
  }
  SK.ses = function(ad, n){
    if (!ayar.e || !hazir()) return;
    var i;
    if (ad === 'pat') { i = Math.min(7, (n || 1) - 1); nota(DIZI[i], 0, .16, .16, 'triangle'); nota(DIZI[i+2], .05, .2, .1); }
    else if (ad === 'deg') nota(330, 0, .09, .08, 'sine', 440);
    else if (ad === 'yok') nota(220, 0, .14, .09, 'sine', 160);
    else if (ad === 'ozel') for (i = 0; i < 4; i++) nota(DIZI[2+i*2], i*.05, .3, .09);
    else if (ad === 'guclu') { nota(180, 0, .45, .12, 'sawtooth', 900); for (i = 0; i < 5; i++) nota(DIZI[i+4], .08 + i*.04, .25, .07); }
    else if (ad === 'kazan') { var m = [0,2,3,5,3,5,7]; for (i = 0; i < m.length; i++) nota(DIZI[m[i]], i*.11, .35, .15, 'triangle'); }
    else if (ad === 'bitti') { nota(440, 0, .3, .09); nota(392, .18, .5, .09); }
    else if (ad === 'dokun') nota(700, 0, .05, .05);
    else if (ad === 'sev') { nota(880, 0, .12, .09); nota(1318.5, .09, .25, .09); }
  };
  /* Sakin arka plan ezgisi: 2,4 saniyede bir yumuşak akor + tek tük çan */
  var AKOR = [[261.63,329.63,392],[220,261.63,329.63],[174.61,220,261.63],[196,246.94,293.66]];
  function calmaya(){
    if (!muzikZ || !ac) return;
    var a = AKOR[adim % 4], i;
    for (i = 0; i < 3; i++) nota(a[i], i*.09, 2.6, .028);
    if (adim % 2) nota(a[(adim*7) % 3]*4, .9, .9, .022);
    nota(a[(adim*5 + 1) % 3]*2, 1.7, .8, .02, 'triangle');
    adim++;
    muzikZ = setTimeout(calmaya, 2400);
  }
  SK.muzik = function(ac_){
    if (ac_ && ayar.m && !document.hidden) { if (!muzikZ && hazir()) { muzikZ = 1; calmaya(); } }
    else if (muzikZ) { clearTimeout(muzikZ); muzikZ = null; }
  };
  SK.sesAyar = function(k){
    if (k) { ayar[k] = ayar[k] ? 0 : 1; try { localStorage.setItem('adc_sk_ses', JSON.stringify(ayar)); } catch (e) {} }
    return ayar;
  };
  SK.sesKapat = function(){ SK.muzik(false); if (ac) ac.suspend(); };
})();
ADCJS;
    return $p;
} );
