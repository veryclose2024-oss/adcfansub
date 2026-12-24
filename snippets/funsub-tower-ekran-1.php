<?php

/**
 * Funsub Tower - ekran 1 (2026-12-23)
 * Menü, bölümler, atölye, sıralama, yardım.
 * Oyun kodu parçası; gelistirme/funsub-tower/build.py üretir, elle değiştirme. Gerekir: Funsub Tower çekirdeği.
 */
add_filter( 'adc_ft_js', function( $p ) {
    $p[40] = <<<'ADCJS'
/* FUNSUB TOWER ekranları, döngü, dokunma, ses, kayıt */
(function(){
  var FT = window.FT, V = window.adcFT, CIZ = FT.Ciz, K = CIZ.K;
  var kok, panel, D = null, G = null, ek = null, logo = new Image();
  var hiz = 1, ses = false, zorluk = 1, AC = null;
  try { ses = localStorage.getItem('adc_ft_ses') === '1'; zorluk = +(localStorage.getItem('adc_ft_zorluk') || 1); } catch(e) {}

  function el(t, c, h){ var e = document.createElement(t); if (c) e.className = c; if (h != null) e.innerHTML = h; return e; }
  function dg(c, h, f){ var b = el('button', 'adc-ft-btn' + (c ? ' ' + c : ''), h); b.type = 'button'; if (f) b.onclick = f; return b; }
  function kac(s){ return String(s == null ? '' : s).replace(/[&<>"']/g, function(x){ return '&#' + x.charCodeAt(0) + ';'; }); }
  function oku(k){ try { return JSON.parse(localStorage.getItem(k)); } catch(e) { return null; } }
  function yaz(k, v){ try { if (v == null) localStorage.removeItem(k); else localStorage.setItem(k, JSON.stringify(v)); } catch(e) {} }
  function anahtar(s){ return 'adc_ft_' + s + '_' + (D && D.uid || 0); }

  function istek(veri, cb, hata){
    var f = new FormData();
    for (var k in veri) f.append(k, veri[k]);
    if (D && D.nonce) f.append('n', D.nonce);
    fetch(V.ajax, {method:'POST', body:f, credentials:'same-origin'}).then(function(r){ return r.json(); })
      .then(function(j){ if (j && j.success) cb && cb(j.data); else hata && hata(); }).catch(function(){ hata && hata(); });
  }

  /* ---------- kayıt ---------- */
  function bosKayit(){ return {y:[], z:[], a:{}, k:0}; }
  function kayit(){ return D.kayit; }
  function yildizTop(){ return kayit().y.reduce(function(a,b){ return a + (b||0); }, 0); }
  function harcanan(a){ var t = 0; for (var k in a) for (var i = 0; i < a[k]; i++) t += FT.ATOLYE_FIYAT[i]; return t; }
  function rutbe(n){ var r = FT.RUTBE[0], s = null; FT.RUTBE.forEach(function(x){ if (n >= x[0]) r = x; else if (!s) s = x; }); return {ad:r[1], sonraki:s}; }
  function kayitSakla(){ if (!D.uid) yaz('adc_ft_misafir', D.kayit); }
  function acikMi(i){ return i === 0 || kayit().y[i-1] > 0; }

  /* ---------- kabuk ---------- */
  FT.ac = function(){
    if (!kok) kur();
    kok.style.display = 'flex';
    document.documentElement.style.overflow = 'hidden';
    if (G && ek) return;
    govde().innerHTML = '<p>Kale yükleniyor…</p>';
    istek({action:'adc_ft_ac'}, function(d){
      D = d;
      if (!D.uid) D.kayit = oku('adc_ft_misafir') || bosKayit();
      if (!D.kayit.y) D.kayit = bosKayit();
      if (D.kayit.a instanceof Array) D.kayit.a = {};
      menu();
    }, function(){ govde().innerHTML = '<p>Bağlanılamadı. Kapatıp tekrar dene.</p>'; });
  };
  function kapat(){
    if (G && !G.bitti) duraklat(true);
    kok.style.display = 'none';
    document.documentElement.style.overflow = '';
    if (location.hash === '#funsub-tower') history.replaceState(null, '', location.pathname + location.search);
  }
  function kur(){
    kok = el('div', 'adc-ft'); kok.setAttribute('role','dialog'); kok.setAttribute('aria-modal','true'); kok.setAttribute('aria-label','Funsub Tower');
    panel = el('div', 'adc-ft-panel'); kok.appendChild(panel); document.body.appendChild(kok);
    if (V.logo) logo.src = V.logo;
    document.addEventListener('visibilitychange', function(){ if (document.hidden && G && !G.bitti && kok.style.display === 'flex') duraklat(true); });
    document.addEventListener('keydown', tus);
    window.addEventListener('resize', function(){ if (ek && G) boyutla(); });
  }
  function govde(){
    var g = panel.querySelector('.adc-ft-govde');
    if (!g) g = sayfa('🏰 FUNSUB TOWER');
    return g;
  }
  function sayfa(baslik, geri){
    dur(); panel.innerHTML = '';
    var bas = el('div', 'adc-ft-bas');
    if (geri) { var gb = el('button', null, '‹'); gb.type = 'button'; gb.setAttribute('aria-label','Geri'); gb.onclick = geri; bas.appendChild(gb); }
    bas.appendChild(el('strong', null, baslik));
    var x = el('button', null, '✕'); x.type = 'button'; x.setAttribute('aria-label','Kapat'); x.onclick = kapat; bas.appendChild(x);
    panel.appendChild(bas);
    var g = el('div', 'adc-ft-govde'); panel.appendChild(g);
    return g;
  }

  /* ---------- menü ---------- */
  function menu(){
    var g = sayfa('🏰 FUNSUB TOWER'), k = kayit(), r = rutbe(k.k||0);
    var lc = document.createElement('canvas'); lc.width = 260; lc.height = 210; lc.className = 'adc-ft-logo'; lc.style.width = '130px'; lc.style.height = '105px';
    g.appendChild(lc);
    function kaleCiz(){ var c = lc.getContext('2d'); c.setTransform(2,0,0,2,0,0); c.clearRect(0,0,130,105); c.lineJoin = 'round'; CIZ.kale(c, 65, 62, 1, {logo:logo, skin:skin(), oran:1, altinBayrak:D.topluluk && D.topluluk.tamam}); }
    kaleCiz(); if (!logo.complete) logo.onload = kaleCiz;
    g.appendChild(el('div','adc-ft-ad','FUNSUB TOWER'));
    g.appendChild(el('div','adc-ft-alt','Spam, trol ve spoiler ordusu geliyor. Funsub\'ı koru!'));
    var m = el('div','adc-ft-menu'); g.appendChild(m);
    var sv = oku(anahtar('devam'));
    if (sv && sv.o && FT.BOLUM[sv.o.bolum]) m.appendChild(dg('adc-ft-ana', '▶ Devam et<small>' + modAdi(sv.o) + ' · dalga ' + sv.d + '</small>', function(){ oyunBaslat(sv.o, sv); }));
    m.appendChild(dg(sv ? '' : 'adc-ft-ana', '⚔ Bölümler<small>15 bölüm · ★ ' + yildizTop() + '/45</small>', harita));
    var iki = el('div','adc-ft-ikili'); m.appendChild(iki);
    var gn = D.gun, sonsuzAcik = k.y[2] > 0;
    iki.appendChild(dg('', '📅 Günün Nöbeti<small>herkese aynı' + (D.xp ? ' · +' + D.xp + ' XP' : '') + '</small>', function(){ oyunBaslat({mod:'gunluk', bolum:gn.bolum, tohum:gn.tohum}); }));
    var sz = dg('', '♾ Sonsuz Nöbet<small>' + (sonsuzAcik ? (D.rekor ? 'rekorun ' + D.rekor : 'ne kadar dayanırsın?') : '3. bölümü geç, açılsın') + '</small>', function(){ sonsuzSec(); });
    sz.disabled = !sonsuzAcik; iki.appendChild(sz);
    var iki2 = el('div','adc-ft-ikili'); m.appendChild(iki2);
    iki2.appendChild(dg('', '🔧 Atölye<small>★ ' + (yildizTop() - harcanan(k.a)) + ' boşta</small>', atolye));
    iki2.appendChild(dg('', '🏆 En iyiler<small>bugün · tüm zamanlar</small>', function(){ siralama('gun'); }));
    m.appendChild(dg('', '❓ Nasıl oynanır', yardim));
    var rk = el('div','adc-ft-kart', '🎖 <b>' + kac(r.ad) + '</b> · ' + (k.k||0) + ' düşman durdurdun');
    if (r.sonraki) rk.innerHTML += '<div class="adc-ft-cubuk"><i style="width:' + Math.min(100, (k.k||0)*100/r.sonraki[0]) + '%"></i></div><small>Sıradaki: ' + kac(r.sonraki[1]) + ' (' + r.sonraki[0] + ')</small>';
    g.appendChild(rk);
    var tp = D.topluluk;
    if (tp) g.appendChild(el('div','adc-ft-kart', '🤝 <b>Topluluk nöbeti</b><br>Bu hafta Funsub\'ı birlikte <b>' + tp.n + '</b> düşmandan koruduk.<div class="adc-ft-cubuk"><i style="width:' + Math.min(100, tp.n*100/tp.hedef) + '%"></i></div><small>' + (tp.tamam ? '🎉 Haftanın hedefi tamam! Kale bayrakları altın oldu.' : 'Hedef ' + tp.hedef + ': olunca herkesin bayrağı altın olur.') + '</small>'));
    if (!D.uid) g.appendChild(el('div','adc-ft-kart', '👋 Misafirsin: ilerlemen bu cihazda durur. <a href="' + kac(V.giris) + '">Giriş yap</a>, sıralamaya gir.'));
  }
  function skin(){ return D.kozmetik.altin ? 'altin' : D.kozmetik.neon ? 'neon' : ''; }
  function modAdi(o){ return o.mod === 'gunluk' ? 'Günün Nöbeti' : o.mod === 'sonsuz' ? 'Sonsuz Nöbet' : (o.bolum+1) + '. ' + FT.BOLUM[o.bolum].ad; }

  function harita(){
    var g = sayfa('⚔ Bölümler', menu), k = kayit();
    var z = el('div','adc-ft-ikili'); z.style.gridTemplateColumns = '1fr 1fr 1fr';
    ['🐣 Kolay','⚔ Normal','💀 Zor'].forEach(function(ad,i){ z.appendChild(dg(i === zorluk ? 'adc-ft-secili' : '', ad, function(){ zorluk = i; try { localStorage.setItem('adc_ft_zorluk', i); } catch(e) {} harita(); })); });
    g.appendChild(z);
    g.appendChild(el('div','adc-ft-alt', ['Rahat oyna, en fazla 2 ★.','Kalenin %90\'ı sağlamsa 3 ★.','Düşman %30 güçlü. Geçersen 👑.'][zorluk]));
    var kap;
    FT.BOLUM.forEach(function(B,i){
      if (i % 5 === 0) { g.appendChild(el('div','adc-ft-dunya', FT.DUNYA[i/5])); kap = el('div','adc-ft-bolumler'); g.appendChild(kap); }
      var y = k.y[i] || 0;
      var b = dg('', (acikMi(i) ? (k.z[i] ? '👑' : '') + (i+1) : '🔒') + '<small>' + '★★★'.slice(0,y) + '☆☆☆'.slice(0,3-y) + '</small>', function(){ bolumPencere(i); });
      b.disabled = !acikMi(i); b.title = B.ad; kap.appendChild(b);
    });
  }
  function bolumPencere(i){
    var B = FT.BOLUM[i], p = pencere();
    p.kutu.appendChild(el('b', null, (i+1) + '. ' + kac(B.ad)));
    var yeni = FT.SIRA.filter(function(t){ return FT.BIRIM[t].acilis === i+1; }).map(function(t){ return FT.BIRIM[t].ad; });
    var yy = FT.YETENEK.filter(function(q){ return q.acilis === i+1; }).map(function(q){ return q.ad; });
    var h = '<div class="adc-ft-alt">' + B.dalga + ' dalga · ' + B.yol.length + ' giriş</div>';
    if (yeni.length && i) h += '<div>🆕 Yeni birim: <b>' + yeni.join(', ') + '</b></div>';
    if (yy.length) h += '<div>✨ Yeni yetenek: <b>' + yy.join(', ') + '</b></div>';
    if (B.boss) h += '<div>👹 Sonda patron: <b>' + FT.DUSMAN[B.boss].ad + '</b></div>';
    if ((i+1) % 5 === 0 && D.uid && D.coin && D.odul.indexOf(i) < 0) h += '<div>🪙 İlk geçişe <b>' + (i+1)/5 + ' ADCoin</b></div>';
    p.kutu.appendChild(el('div', null, h));
    p.kutu.appendChild(dg('adc-ft-ana', '▶ Başla', function(){ oyunBaslat({mod:'bolum', bolum:i, zorluk:zorluk, atolye:kayit().a}); }));
    p.kutu.appendChild(dg('', 'Vazgeç', p.sil));
  }
  function sonsuzSec(){
    var p = pencere(), k = kayit();
    p.kutu.appendChild(el('b', null, '♾ Sonsuz Nöbet'));
    p.kutu.appendChild(el('div','adc-ft-alt', 'Dalgalar bitmez, gittikçe sertleşir. Atölye burada işlemez, herkes eşit. Bir harita seç:'));
    var kap = el('div','adc-ft-bolumler'); p.kutu.appendChild(kap);
    FT.BOLUM.forEach(function(B,i){ var b = dg('', '' + (i+1), function(){ oyunBaslat({mod:'sonsuz', bolum:i}); }); b.disabled = !(k.y[i] > 0 || i === 0); kap.appendChild(b); });
    p.kutu.appendChild(dg('', 'Vazgeç', p.sil));
  }
  function pencere(){
    var pr = el('div','adc-ft-perde'), ku = el('div','adc-ft-pencere'); pr.appendChild(ku); panel.appendChild(pr);
    return {kutu:ku, sil:function(){ pr.remove(); }, el:pr};
  }

  function atolye(){
    var g = sayfa('🔧 Atölye', menu), k = kayit(), bos = yildizTop() - harcanan(k.a);
    g.appendChild(el('div','adc-ft-alt', 'Bölümlerden kazandığın yıldızlarla kalıcı güç al. Boşta: <b>★ ' + bos + '</b>'));
    var l = el('div','adc-ft-liste'); g.appendChild(l);
    FT.ATOLYE.forEach(function(a){
      var s = k.a[a.id] || 0, fiyat = FT.ATOLYE_FIYAT[s];
      var r = el('div','adc-ft-satir', '<span><b>' + a.ad + '</b> ' + '●●●'.slice(0,s) + '○○○'.slice(0,3-s) + '<br><small>' + a.yazi + ' (her seviye)</small></span>');
      var b = dg('', s >= 3 ? 'tam' : '★ ' + fiyat, function(){ k.a[a.id] = s+1; atolyeSakla(); atolye(); });
      b.disabled = s >= 3 || bos < fiyat; r.appendChild(b); l.appendChild(r);
    });
    var sf = dg('', '↺ Yıldızları geri al (bedava)', function(){ k.a = {}; atolyeSakla(); atolye(); }); sf.style.marginTop = '12px'; g.appendChild(sf);
  }
  function atolyeSakla(){ kayitSakla(); if (D.uid) istek({action:'adc_ft_atolye', a:JSON.stringify(kayit().a)}); }

  function siralama(sekme){
    var g = sayfa('🏆 En iyiler', menu);
    var s = el('div','adc-ft-ikili');
    s.appendChild(dg(sekme === 'gun' ? 'adc-ft-secili' : '', '📅 Bugün', function(){ siralama('gun'); }));
    s.appendChild(dg(sekme === 'genel' ? 'adc-ft-secili' : '', '♾ Tüm zamanlar', function(){ siralama('genel'); }));
    g.appendChild(s);
    g.appendChild(el('div','adc-ft-alt', sekme === 'gun' ? 'Günün Nöbeti puanı. Her gece sıfırlanır.' : 'Sonsuz Nöbet rekoru.'));
    var liste = (D.tablo && D.tablo[sekme]) || [];
    if (!liste.length) { g.appendChild(el('p', null, 'Henüz kimse nöbet tutmadı. İlk sen ol!')); return; }
    var l = el('div','adc-ft-liste'); g.appendChild(l);
    liste.forEach(function(k,i){
      l.appendChild(el('div','adc-ft-satir' + (k.ben ? ' adc-ft-ben' : ''), '<b class="adc-ft-sira">' + (['🥇','🥈','🥉'][i] || (i+1)) + '</b><img alt="" loading="lazy" src="' + kac(k.resim) + '"><span>' + kac(k.ad) + '</span><b>' + k.p + '</b>'));
    });
  }
  function yardim(){
    var g = sayfa('❓ Nasıl oynanır', menu);
    g.appendChild(el('div','adc-ft-kart', '1. Boş bir kareye dokun, birim seç, <b>Kur</b>.<br>2. <b>Dalgayı çağır</b>. Erken çağırırsan altın bonusu alırsın.<br>3. Birime dokun: yükselt, sat, kimi hedefleyeceğini seç.<br>4. 3. seviyeden sonra iki uzmanlıktan birini seç.<br>5. Düşman kaleye ulaşırsa kale canı gider.'));
    var l = el('div','adc-ft-liste'); g.appendChild(l);
    Object.keys(FT.DUSMAN).forEach(function(t){
      var d = FT.DUSMAN[t], r = el('div','adc-ft-satir'); r.appendChild(CIZ.ikon(t, 34, true));
      r.appendChild(el('span', null, '<b>' + d.ad + '</b><br><small>' + (d.boss ? 'patron · ' : '') + (d.not || (d.hiz > 1.5 ? 'çok hızlı' : d.can > 150 ? 'çok dayanıklı' : 'sıradan')) + '</small>')); l.appendChild(r);
    });
    g.appendChild(el('div','adc-ft-kart', '⌨ Klavye: <b>1-6</b> birim · <b>Boşluk</b> dalga · <b>P</b> durdur · <b>H</b> hız'));
  }
ADCJS;
    return $p;
} );
