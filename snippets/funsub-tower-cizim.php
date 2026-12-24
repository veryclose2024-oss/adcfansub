<?php

/**
 * Funsub Tower - çizim (2026-12-23)
 * Kale, birimler, düşmanlar, harita (hepsi kodla çizilir).
 * Oyun kodu parçası; gelistirme/funsub-tower/build.py üretir, elle değiştirme. Gerekir: Funsub Tower çekirdeği.
 */
add_filter( 'adc_ft_js', function( $p ) {
    $p[30] = <<<'ADCJS'
/* FUNSUB TOWER çizimleri (hepsi kodla, resim dosyası yok; logo sitenin kendisinden) */
var FT = window.FT = window.FT || {};
(function(){
  var K = 40, CIZ = FT.Ciz = {K:K}, KOY = '#241c4a';
  function yuv(c, x, y, w, h, r){ c.beginPath(); c.moveTo(x+r,y); c.arcTo(x+w,y,x+w,y+h,r); c.arcTo(x+w,y+h,x,y+h,r); c.arcTo(x,y+h,x,y,r); c.arcTo(x,y,x+w,y,r); c.closePath(); }
  function boya(c, renk, cz){ c.fillStyle = renk; c.fill(); if (cz !== 0) { c.lineWidth = cz||1.6; c.strokeStyle = KOY; c.stroke(); } }
  function kutu(c, x, y, w, h, renk, r, cz){ yuv(c,x,y,w,h,r||2); boya(c,renk,cz); }
  function top(c, x, y, r, renk, cz){ c.beginPath(); c.arc(x,y,r,0,6.2832); boya(c,renk,cz); }
  function cok(c, p, renk, cz){ c.beginPath(); c.moveTo(p[0],p[1]); for (var i = 2; i < p.length; i += 2) c.lineTo(p[i],p[i+1]); c.closePath(); boya(c,renk,cz); }
  function goz(c, x, y, a, b){ top(c,x-a,y,b||2.6,'#fff',1); top(c,x+a,y,b||2.6,'#fff',1); c.fillStyle = KOY; c.fillRect(x-a-.2,y-1,2,2.4); c.fillRect(x+a-1.2,y-1,2,2.4); }
  function golge(c, x, y, rx){ c.fillStyle = 'rgba(30,20,70,.22)'; c.beginPath(); c.ellipse(x,y,rx,rx*.36,0,0,6.2832); c.fill(); }
  CIZ.kutu = kutu; CIZ.top = top; CIZ.cok = cok;

  var TEMA = [
    {zemin:'#9fe08a', zemin2:'#93d67f', yol:'#f3dca6', kenar:'#b9925a', sus:['#2f9e56','#8a8fa8','#ff5a8a']},
    {zemin:'#6f6aa8', zemin2:'#67629e', yol:'#b7aed6', kenar:'#453d78', sus:['#3d3570','#c9c6dd','#7bf1c8']},
    {zemin:'#f0c27a', zemin2:'#e8b86e', yol:'#fff0cf', kenar:'#b5793f', sus:['#5c8f4a','#9c6a4a','#ff6b4a']}
  ];

  CIZ.zemin = function(c, G){
    var t = TEMA[G.mod === 'bolum' ? Math.floor(G.opt.bolum/5) : G.mod === 'sonsuz' ? 1 : 0];
    var r = FT.rasgele(G.opt.bolum*31+5), x, y, i;
    c.fillStyle = t.zemin; c.fillRect(0,0,9*K,13*K);
    c.fillStyle = t.zemin2;
    for (x = 0; x < 9; x++) for (y = 0; y < 13; y++) if ((x+y)%2) c.fillRect(x*K,y*K,K,K);
    for (i = 0; i < 170; i++) { c.fillStyle = r() < .5 ? 'rgba(255,255,255,.28)' : 'rgba(30,20,70,.13)'; c.fillRect(Math.floor(r()*360), Math.floor(r()*520), 2, r() < .5 ? 4 : 2); }
    c.lineJoin = 'round'; c.lineCap = 'round';
    function ciz(w, renk, kes){ c.lineWidth = w; c.strokeStyle = renk; c.setLineDash(kes||[]); G.yollar.forEach(function(yl){ c.beginPath(); yl.p.forEach(function(p,j){ if (j) c.lineTo(p.x*K,p.y*K); else c.moveTo(p.x*K,p.y*K); }); c.stroke(); }); c.setLineDash([]); }
    ciz(36, t.kenar); ciz(31, t.yol); ciz(2, 'rgba(120,80,40,.28)', [5,11]);
    G.susler.forEach(function(s){ sus(c, s.x*K+20, s.y*K+22, s.tur, t.sus); });
  };
  function sus(c, x, y, tur, renk){
    golge(c, x, y+10, 13);
    if (tur === 0) { kutu(c,x-3,y,6,11,'#8a5a32'); cok(c,[x-14,y+4,x,y-14,x+14,y+4],renk[0]); cok(c,[x-11,y-5,x,y-19,x+11,y-5],renk[0]); }
    else if (tur === 1) { cok(c,[x-13,y+10,x-9,y-3,x,y-8,x+10,y-1,x+13,y+10],renk[1]); c.fillStyle='rgba(255,255,255,.45)'; c.fillRect(x-5,y-4,6,3); }
    else { kutu(c,x-3,y,6,10,'#fff3e0'); c.beginPath(); c.arc(x,y+1,11,Math.PI,0); c.closePath(); boya(c,renk[2]); top(c,x-4,y-5,2,'#fff',0); top(c,x+4,y-3,1.6,'#fff',0); }
  }

  /* Giriş kapıları: dönen mor portal */
  CIZ.kapi = function(c, G, t){
    G.yollar.forEach(function(yl){
      var n = FT.nokta(yl, .9), x = Math.max(.35, Math.min(8.65, n.x))*K, y = Math.max(.35, n.y)*K;
      c.strokeStyle = 'rgba(122,60,255,.85)'; c.lineWidth = 3;
      for (var i = 0; i < 3; i++) { c.beginPath(); c.arc(x, y, 5+i*4, t*(3-i)+i*2, t*(3-i)+i*2+3.6); c.stroke(); }
    });
  };

  /* Funsub Kalesi: korunan site. skin: '', 'altin', 'neon' */
  CIZ.kale = function(c, x, y, t, o){
    var tas = o.skin === 'altin' ? '#ffd23f' : o.skin === 'neon' ? '#2a2058' : '#e9e4ff';
    var tas2 = o.skin === 'altin' ? '#f0a92e' : o.skin === 'neon' ? '#1b1440' : '#c8bdf5';
    var cati = o.skin === 'altin' ? '#e8552f' : o.skin === 'neon' ? '#ff2bd6' : '#0000ee';
    golge(c, x, y+36, 60);
    kutu(c,x-40,y-8,80,44,tas);
    var i;
    for (i = -40; i < 40; i += 16) kutu(c,x+i,y-15,9,9,tas,1);
    [-52,32].forEach(function(dx, k){
      kutu(c,x+dx,y-22,20,58,tas2,2);
      cok(c,[x+dx-4,y-22,x+dx+10,y-46,x+dx+24,y-22],cati);
      kutu(c,x+dx+7,y-10,6,9,o.skin === 'neon' ? '#35ffd0' : '#ffe14d',3,1);
      c.strokeStyle = KOY; c.lineWidth = 1.5; c.beginPath(); c.moveTo(x+dx+10,y-46); c.lineTo(x+dx+10,y-60); c.stroke();
      var w = Math.sin(t*4+k*2)*2.5;
      cok(c,[x+dx+10,y-60,x+dx+24,y-56+w,x+dx+10,y-51], o.altinBayrak ? '#ffcc00' : '#ff2bd6',1);
    });
    c.beginPath(); c.moveTo(x-10,y+36); c.lineTo(x-10,y+24); c.arc(x,y+24,10,Math.PI,0); c.lineTo(x+10,y+36); c.closePath(); boya(c,'#6b4326');
    top(c,x+5,y+27,1.5,'#ffe14d',0);
    /* sitenin logosu */
    kutu(c,x-22,y-27,44,44,'#fff',3,2);
    if (o.logo && o.logo.width) c.drawImage(o.logo, x-20, y-25, 40, 40);
    else CIZ.logo(c, x-20, y-25, 40);
    if (o.ad) { c.font = 'bold 8px monospace'; c.textAlign = 'center'; var w2 = Math.min(78, c.measureText(o.ad).width+8); kutu(c,x-w2/2,y+37,w2,11,'#fff',2,1); c.fillStyle = '#0000ee'; c.fillText(o.ad, x, y+45, 74); }
    if (o.neon || o.skin === 'neon') { c.strokeStyle = 'rgba(53,255,208,'+(.5+.3*Math.sin(t*3))+')'; c.lineWidth = 2; yuv(c,x-42,y-10,84,48,3); c.stroke(); }
    if (o.oran < .65) { c.strokeStyle = KOY; c.lineWidth = 1.5; c.beginPath(); c.moveTo(x-34,y-6); c.lineTo(x-27,y+6); c.lineTo(x-32,y+12); c.lineTo(x-25,y+24); c.stroke(); alev(c,x+28,y-4,t); }
    if (o.oran < .35) { alev(c,x-42,y-20,t+1); alev(c,x+18,y+22,t+2); }
  };
  function alev(c,x,y,t){ var b = Math.sin(t*11)*3; cok(c,[x-6,y+6,x-3,y-4-b,x,y+1,x+3,y-8+b,x+6,y+6],'#ff6b1a',0); cok(c,[x-3,y+6,x,y-2+b*.5,x+3,y+6],'#ffd23f',0); }
  /* Logo yüklenemezse: ADÇ FUNSUB */
  CIZ.logo = function(c, x, y, s){
    var g = c.createLinearGradient(x,y,x+s,y); g.addColorStop(0,'#cdfdd8'); g.addColorStop(1,'#93b7ff');
    c.fillStyle = g; c.fillRect(x,y,s,s);
    c.textAlign = 'center'; c.fillStyle = '#000'; c.font = 'bold '+(s*.26)+'px monospace'; c.fillText('ADÇ', x+s/2, y+s*.44);
    c.font = '900 '+(s*.25)+'px sans-serif'; c.lineWidth = s*.09; c.lineJoin = 'round'; c.strokeStyle = '#d36be6'; c.strokeText('FUNSUB', x+s/2, y+s*.72, s*.94); c.fillText('FUNSUB', x+s/2, y+s*.72, s*.94);
  };

  /* Savunma birimleri */
  CIZ.birim = function(c, b, t){
    var x = b.x*K, y = b.y*K, v = FT.BIRIM[b.tur], a = b.aci, geri = b.atis > 0 ? b.atis*16 : 0, lv = b.ozel >= 0 ? 4 : b.sev+1, oz = b.ozel;
    golge(c, x, y+13, 18);
    kutu(c,x-17,y+1,34,15,lv >= 3 ? '#d8d0f5' : '#c9b9a0',5);
    if (lv >= 4) { c.strokeStyle = '#ffcc00'; c.lineWidth = 2; yuv(c,x-15,y+3,30,11,4); c.stroke(); }
    if (b.tur === 'okcu') {
      kutu(c,x-10,y-9,20,16,'#b98552'); kutu(c,x-13,y-13,26,6,'#8a5a32');
      var yy = y-19 + Math.sin(t*2+b.no)*.6;
      top(c,x,yy,7,'#ffd9b0'); c.beginPath(); c.arc(x,yy-1,8,Math.PI*.95,Math.PI*2.05); c.closePath(); boya(c, oz === 0 ? '#c0392b' : oz === 1 ? '#f0a92e' : '#1f9d55');
      goz(c,x+Math.cos(a)*1.5,yy+1,2.4,1.8);
      c.save(); c.translate(x,yy+6); c.rotate(a);
      c.strokeStyle = '#6b3a14'; c.lineWidth = oz === 0 ? 3 : 2.2; c.beginPath(); c.arc(5,0,9,-1.25,1.25); c.stroke();
      c.strokeStyle = '#fff'; c.lineWidth = 1; c.beginPath(); c.moveTo(8,-8.5); c.lineTo(2-geri,0); c.lineTo(8,8.5); c.stroke();
      c.restore();
    } else if (b.tur === 'nobet') {
      cok(c,[x-15,y+8,x,y-18,x+15,y+8], oz === 0 ? '#b8bfd6' : oz === 1 ? '#ff7a59' : '#3d7bff');
      cok(c,[x-6,y+8,x,y-6,x+6,y+8],'#241c4a',0);
      c.strokeStyle = KOY; c.lineWidth = 1.5; c.beginPath(); c.moveTo(x,y-18); c.lineTo(x,y-27); c.stroke();
      cok(c,[x,y-27,x+11,y-24+Math.sin(t*4+b.no)*1.5,x,y-21],'#ffcc00',1);
    } else if (b.tur === 'topcu') {
      c.save(); c.translate(x,y-4); c.rotate(oz === 1 ? -1.5708 + Math.cos(a)*.6 : a);
      kutu(c,-4-geri,oz === 0 ? -9 : -6.5,oz === 1 ? 17 : 23,oz === 0 ? 18 : 13,oz === 0 ? '#5a3a3a' : '#4a4766',4); kutu(c,(oz === 1 ? 11 : 17)-geri,oz === 0 ? -10 : -8,5,oz === 0 ? 20 : 16,'#ff8a00',2);
      c.restore();
      top(c,x,y-2,9,'#8d86b8'); top(c,x,y-2,3,oz >= 0 ? '#ffcc00' : '#ff8a00',1);
      if (lv >= 2) { top(c,x-12,y+9,3.5,'#3a3654'); top(c,x+12,y+9,3.5,'#3a3654'); }
    } else if (b.tur === 'buyucu') {
      cok(c,[x-11,y+8,x-7,y-12,x+7,y-12,x+11,y+8], oz === 1 ? '#7a2250' : '#6b3fd0');
      var yz = y-18 + Math.sin(t*2.4+b.no);
      top(c,x,yz,6.5,'#ffd9b0'); goz(c,x+Math.cos(a)*1.4,yz,2.3,1.7);
      cok(c,[x-12,yz-3,x+1,yz-21,x+12,yz-3], oz === 1 ? '#a8326e' : '#8e54ff'); top(c,x+1,yz-11,1.8,'#ffe14d',0);
      var or = 3.5 + Math.sin(t*5+b.no) + (b.atis > 0 ? 3 : 0);
      top(c,x+13,y-7,or, oz === 1 ? '#ff5a8a' : oz === 0 ? '#fff36b' : '#7ef0ff',1);
      c.strokeStyle = '#8a5a32'; c.lineWidth = 2.5; c.beginPath(); c.moveTo(x+13,y-3); c.lineTo(x+13,y+9); c.stroke();
    } else if (b.tur === 'buz') {
      var u = Math.sin(t*2+b.no)*2;
      cok(c,[x-13,y+7,x-9,y-7,x-3,y+7],'#bff1ff'); cok(c,[x+3,y+7,x+9,y-4,x+13,y+7],'#bff1ff');
      cok(c,[x,y-24+u,x+9,y-10+u,x,y+4+u,x-9,y-10+u], oz === 1 ? '#d6b8ff' : oz === 0 ? '#3d9bff' : '#6fdcff');
      goz(c,x,y-10+u,3.2,2.2); c.strokeStyle = '#fff'; c.lineWidth = 1.5; c.beginPath(); c.moveTo(x-5,y-14+u); c.lineTo(x-1,y-20+u); c.stroke();
      for (var i = 0; i < 3; i++) { var an = t*1.4+i*2.094+b.no; c.fillStyle = '#fff'; c.fillRect(x+Math.cos(an)*16-1.5, y-9+Math.sin(an)*7-1.5, 3, 3); }
    } else {
      var vur = b.atis > 0 ? Math.sin(b.atis/.18*3.14) : 0, bob = Math.sin(t*2+b.no)*.7;
      kutu(c,x-8,y-9+bob,16,17,oz === 1 ? '#8a5a32' : '#3a3654',5);
      top(c,x,y-15+bob,7.5,'#ffd9b0'); goz(c,x,y-15+bob,2.8,1.9); kutu(c,x-8,y-25+bob,16,6,'#ff2bd6',3);
      c.save(); c.translate(x+8,y-3+bob); c.rotate(-.7 + vur*2.1);
      kutu(c,-1.5,-18,3,20,'#8a5a32',1,1); kutu(c,-9,-27,18,11,oz === 0 ? '#ff4d4d' : oz === 1 ? '#8d86b8' : '#ff2bd6',3);
      c.fillStyle = '#fff'; c.font = 'bold 7px monospace'; c.textAlign = 'center'; c.fillText(oz === 0 ? 'BAN' : 'MOD', 0, -19);
      c.restore();
    }
    for (var s = 0; s < Math.min(lv,3); s++) top(c, x-(Math.min(lv,3)-1)*4+s*8, y+12, 2.2, '#ffcc00', 1);
    if (b.sustu > 0) { kutu(c,x-11,y-36,22,13,'#fff',4); c.fillStyle = '#e0245e'; c.font = 'bold 10px monospace'; c.textAlign = 'center'; c.fillText('🔇',x,y-26); }
    if (b.lagli) { c.fillStyle = '#7a3cff'; c.font = 'bold 8px monospace'; c.textAlign = 'center'; c.fillText('lag…',x,y-30); }
  };

  CIZ.asker = function(c, a, t){
    if (a.olu > 0) return;
    var x = a.x*K, y = a.y*K + (a.yuru ? Math.abs(Math.sin(t*12+a.i))*-2.5 : 0), tur = a.sahip ? a.sahip.ozel : -2;
    golge(c, x, a.y*K+8, 7);
    kutu(c,x-4.5,y-3,9,10, !a.sahip ? '#ff8ad6' : tur === 0 ? '#b8bfd6' : tur === 1 ? '#ff7a59' : '#3d7bff', 3);
    top(c,x,y-7,4.8,'#ffd9b0');
    c.beginPath(); c.arc(x,y-8,5.2,Math.PI,0); c.closePath(); boya(c, !a.sahip ? '#2bd97a' : '#c9cfe6', 1.3);
    c.fillStyle = KOY; c.fillRect(x-2.5,y-7,1.6,2); c.fillRect(x+1,y-7,1.6,2);
    var s = a.savur > 0 ? 1.2 : -.3;
    c.save(); c.translate(x+4,y); c.rotate(s); kutu(c,-1,-11,2.6,11,'#eef',1,1); kutu(c,-3,-1,7,2.6,'#ffcc00',1,1); c.restore();
    if (tur === 0) kutu(c,x-9,y-3,6,9,'#ffcc00',3,1.2);
    if (a.can < a.max) can(c, x, y-16, 13, a.can/a.max, '#3d7bff');
  };
  function can(c, x, y, w, o, renk){ c.fillStyle = KOY; c.fillRect(x-w/2-1,y-1,w+2,5); c.fillStyle = '#fff'; c.fillRect(x-w/2,y,w,3); c.fillStyle = renk || (o > .5 ? '#2bd97a' : o > .25 ? '#ffb000' : '#ff3b5c'); c.fillRect(x-w/2,y,w*Math.max(0,o),3); }

  /* Düşmanlar: (x,y) piksel, t saniye */
  CIZ.dusman = function(c, tur, x, y, t, e){
    var d = FT.DUSMAN[tur], yuru = Math.sin(t*9), bob = Math.abs(yuru)*-2, yon = e && e.dx < 0 ? -1 : 1, i;
    golge(c, x, y+11, d.boss ? 22 : tur === 'mini' ? 6 : 10);
    if (d.boss) { c.save(); c.translate(x,y); c.scale(1.9,1.9); c.translate(-x,-y-3); }
    if (tur === 'bot') {
      c.fillStyle = KOY; c.fillRect(x-6,y+6,4,4+yuru*2); c.fillRect(x+2,y+6,4,4-yuru*2);
      kutu(c,x-9,y-10+bob,18,17,'#b9c2d9',4); kutu(c,x-6,y-7+bob,12,7,KOY,2,0);
      c.fillStyle = '#ff3b5c'; c.fillRect(x-4+yon,y-5+bob,3,3); c.fillRect(x+1+yon,y-5+bob,3,3);
      c.strokeStyle = KOY; c.lineWidth = 1.5; c.beginPath(); c.moveTo(x,y-10+bob); c.lineTo(x,y-15+bob); c.stroke(); top(c,x,y-16+bob,2.2,'#ffcc00',1);
    } else if (tur === 'kosucu') {
      c.strokeStyle = 'rgba(255,255,255,.7)'; c.lineWidth = 1.5; for (i = 0; i < 3; i++) { c.beginPath(); c.moveTo(x-yon*11,y-6+i*5); c.lineTo(x-yon*(17+i%2*4),y-6+i*5); c.stroke(); }
      c.save(); c.translate(x,y+bob); c.scale(yon,1);
      cok(c,[-7,-10,9,0,2,1.5,6,9,2,11,-2,3.5,-7,8],'#fff'); goz(c,-2,-3,2.3,1.9);
      c.restore();
    } else if (tur === 'popup') {
      c.fillStyle = KOY; c.fillRect(x-7,y+6,3,4+yuru*2); c.fillRect(x+4,y+6,3,4-yuru*2);
      kutu(c,x-12,y-13+bob,24,20,'#fff',2,2); kutu(c,x-12,y-13+bob,24,6,'#3d5cff',1);
      kutu(c,x+6,y-12+bob,5,4,'#ff3b5c',1,0); goz(c,x,y-2+bob,4,2.4);
      c.fillStyle = '#e8552f'; c.font = 'bold 6px monospace'; c.textAlign = 'center'; c.fillText('TIKLA!',x,y+5+bob);
    } else if (tur === 'trol') {
      c.fillStyle = KOY; c.fillRect(x-8,y+7,6,4+yuru*2); c.fillRect(x+2,y+7,6,4-yuru*2);
      top(c,x-10,y+2+bob,4,'#5fae4a'); top(c,x+10,y+2+bob,4,'#5fae4a');
      kutu(c,x-10,y-12+bob,20,21,'#74c95a',9); cok(c,[x-10,y-8+bob,x-15,y-13+bob,x-7,y-11+bob],'#74c95a',1.2); cok(c,[x+10,y-8+bob,x+15,y-13+bob,x+7,y-11+bob],'#74c95a',1.2);
      goz(c,x+yon,y-5+bob,3.8,2.3); kutu(c,x-6,y+1+bob,12,4,KOY,2,0); c.fillStyle = '#fff'; c.fillRect(x-4,y+1+bob,2,2.5); c.fillRect(x+2,y+1+bob,2,2.5);
    } else if (tur === 'hayalet') {
      var yz = y-6+Math.sin(t*3.5+(e?e.faz:0))*3;
      c.globalAlpha = .93; c.beginPath(); c.arc(x,yz-3,10,Math.PI,0); c.lineTo(x+10,yz+10); for (i = 0; i < 4; i++) c.lineTo(x+10-(i+.5)*5, yz+(i%2?11:6)+Math.sin(t*8+i)); c.lineTo(x-10,yz+10); c.closePath(); boya(c,'#eef0ff'); c.globalAlpha = 1;
      goz(c,x+yon,yz-3,3.6,2.4); c.fillStyle = '#7a3cff'; c.font = 'bold 6px monospace'; c.textAlign = 'center'; c.fillText('SPOILER',x,yz+6);
    } else if (tur === 'virus' || tur === 'mini') {
      var r = tur === 'mini' ? 5.5 : 9, yy = y+bob*.7;
      c.strokeStyle = KOY; c.lineWidth = 2; for (i = 0; i < 8; i++) { var an = i*.785+t*2; c.beginPath(); c.moveTo(x,yy); c.lineTo(x+Math.cos(an)*(r+4), yy+Math.sin(an)*(r+4)); c.stroke(); top(c,x+Math.cos(an)*(r+4), yy+Math.sin(an)*(r+4), r*.2, '#ff5a8a',1); }
      top(c,x,yy,r,'#c6f24a'); goz(c,x+yon*.5,yy-1,r*.38,r*.27);
    } else if (tur === 'hacker') {
      c.fillStyle = KOY; c.fillRect(x-6,y+7,4,3+yuru*2); c.fillRect(x+2,y+7,4,3-yuru*2);
      cok(c,[x-10,y+9+bob,x-9,y-7+bob,x,y-15+bob,x+9,y-7+bob,x+10,y+9+bob],'#2f2b45');
      kutu(c,x-6,y-8+bob,12,9,'#0b0b16',4,0); c.fillStyle = '#35ff8a'; c.fillRect(x-4+yon,y-5+bob,3,2); c.fillRect(x+1+yon,y-5+bob,3,2);
      kutu(c,x-8,y+1+bob,16,8,'#8d86b8',1,1.2); c.fillStyle = '#35ff8a'; c.fillRect(x-2,y+4+bob,4,2);
    } else if (tur === 'lag') {
      kutu(c,x-13,y+2,27,8,'#ffd9a0',4); top(c,x-2,y-3,11,'#a67cf0');
      c.strokeStyle = KOY; c.lineWidth = 1.4; c.beginPath(); c.arc(x-2,y-3,6.5,t,t+5); c.stroke(); c.beginPath(); c.arc(x-2,y-3,2.8,t+1,t+5); c.stroke();
      c.beginPath(); c.moveTo(x+yon*9,y+3); c.lineTo(x+yon*11,y-7); c.moveTo(x+yon*13,y+3); c.lineTo(x+yon*16,y-6); c.stroke(); top(c,x+yon*11,y-8,2.6,'#fff',1); top(c,x+yon*16,y-7,2.6,'#fff',1);
    } else if (tur === 'popkral') {
      kutu(c,x-15,y-14+bob,30,25,'#fff',2,2); kutu(c,x-15,y-14+bob,30,7,'#e8552f',1); kutu(c,x+8,y-13+bob,6,5,'#fff',1,1);
      cok(c,[x-10,y-14+bob,x-10,y-23+bob,x-5,y-18+bob,x,y-25+bob,x+5,y-18+bob,x+10,y-23+bob,x+10,y-14+bob],'#ffcc00');
      goz(c,x,y-2+bob,5.5,3); c.strokeStyle = KOY; c.lineWidth = 1.6; c.beginPath(); c.moveTo(x-9,y-7+bob); c.lineTo(x-3,y-5+bob); c.moveTo(x+9,y-7+bob); c.lineTo(x+3,y-5+bob); c.stroke();
      c.fillStyle = '#3d5cff'; c.font = 'bold 6px monospace'; c.textAlign = 'center'; c.fillText('BEDAVA!!',x,y+7+bob);
    } else if (tur === 'trolkral') {
      kutu(c,x-13,y-12+bob,26,24,'#5fae4a',11); goz(c,x+yon,y-4+bob,5,3); kutu(c,x-8,y+3+bob,16,5,KOY,2,0);
      cok(c,[x-5,y+3+bob,x-3,y+7+bob,x-1,y+3+bob],'#fff',0); cok(c,[x+1,y+3+bob,x+3,y+7+bob,x+5,y+3+bob],'#fff',0);
      cok(c,[x-10,y-11+bob,x-10,y-20+bob,x-5,y-15+bob,x,y-22+bob,x+5,y-15+bob,x+10,y-20+bob,x+10,y-11+bob],'#ffcc00');
      c.save(); c.translate(x+yon*14,y+bob); c.rotate(yon*(.3+yuru*.2)); kutu(c,-2,-4,4,16,'#8a5a32',1); kutu(c,-5,-15,10,13,'#a9713e',4); c.restore();
    } else {
      var f = Math.sin(t*20) > .9 ? 2 : 0;
      kutu(c,x-14+f,y-14+bob,28,27,'#241c4a',5,2); c.strokeStyle = '#ff2bd6'; c.lineWidth = 1.5; yuv(c,x-12-f,y-12+bob,24,23,4); c.stroke();
      c.fillStyle = '#35ffd0'; c.font = '900 13px monospace'; c.textAlign = 'center'; c.fillText('404',x+f,y-1+bob);
      c.fillStyle = '#ff3b5c'; c.fillRect(x-8,y+3+bob,5,3); c.fillRect(x+3,y+3+bob,5,3);
      for (i = 0; i < 4; i++) { c.fillStyle = i%2 ? '#35ffd0' : '#ff2bd6'; c.fillRect(x+Math.sin(t*3+i*2)*20-2, y+Math.cos(t*4+i)*16-2, 4, 4); }
    }
    if (d.boss) c.restore();
    if (e) {
      if (e.don > 0) { c.fillStyle = 'rgba(150,230,255,.55)'; yuv(c,x-12,y-14,24,26,6); c.fill(); }
      else if (e.yavasT > 0) { c.fillStyle = '#6fdcff'; c.fillRect(x-9,y+9,3,3); c.fillRect(x+6,y+8,3,3); }
      if (e.vurT > 0) { c.fillStyle = 'rgba(255,255,255,.5)'; c.beginPath(); c.arc(x,y-2,d.boss?20:10,0,6.29); c.fill(); }
      if (e.can < e.max || d.boss) can(c, x, y-(d.boss ? 42 : tur === 'hayalet' ? 26 : 22), d.boss ? 40 : 18, e.can/e.max);
    }
  };

  /* Küçük ikonlar (menüler için) */
  CIZ.ikon = function(tur, boy, dusman){
    var cv = document.createElement('canvas'), o = 2; cv.width = boy*o; cv.height = boy*o; cv.style.width = cv.style.height = boy+'px';
    var c = cv.getContext('2d'), olc = boy*o/(dusman ? (FT.DUSMAN[tur].boss ? 80 : 36) : 50);
    c.scale(olc,olc); c.lineJoin = 'round';
    if (dusman) { var m = FT.DUSMAN[tur].boss ? 40 : 18; CIZ.dusman(c, tur, m, m+2, .4, null); }
    else CIZ.birim(c, {x:25/K, y:32/K, tur:tur, sev:0, ozel:typeof boy === 'number' && CIZ.oz != null ? CIZ.oz : -1, aci:-.7, atis:0, sustu:0, no:1}, .4);
    return cv;
  };
})();
ADCJS;
    return $p;
} );
