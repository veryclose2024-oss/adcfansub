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

  /* ---------- oyun ---------- */
  function oyunBaslat(o, devam){
    panel.innerHTML = '';
    if (devam) G = FT.yukle(devam); else { yaz(anahtar('devam'), null); G = FT.yeni(o); }
    var jeton = devam ? devam.jeton : '';
    ek = {jeton:jeton, sec:null, secTur:null, efekt:[], sallan:0, son:0, raf:0, dur:false, hedefle:null, t:0, panelAnahtar:''};
    if (D.uid && !devam) istek({action:'adc_ft_basla', mod:o.mod, bolum:o.bolum, zorluk:o.zorluk == null ? 1 : o.zorluk}, function(d){ if (ek) ek.jeton = d.jeton; });
    var hud = el('div','adc-ft-hud');
    ek.hCan = el('span'); ek.hAltin = el('span'); ek.hDalga = el('span');
    hud.appendChild(ek.hCan); hud.appendChild(ek.hAltin); hud.appendChild(ek.hDalga); hud.appendChild(el('em'));
    function hb(h, ad, f){ var b = el('button', null, h); b.type = 'button'; b.setAttribute('aria-label', ad); b.onclick = f; hud.appendChild(b); return b; }
    ek.hizB = hb(hiz + 'x', 'Hız', hizDegis);
    ek.durB = hb('⏸', 'Durdur', function(){ duraklat(); });
    ek.sesB = hb(ses ? '🔊' : '🔇', 'Ses', function(){ ses = !ses; try { localStorage.setItem('adc_ft_ses', ses ? '1' : '0'); } catch(e) {} ek.sesB.textContent = ses ? '🔊' : '🔇'; bip(660,.08); });
    hb('✕', 'Kapat', kapat);
    panel.appendChild(hud);
    ek.sahne = el('div','adc-ft-sahne'); ek.cv = el('canvas'); ek.cv.setAttribute('aria-label','Oyun alanı'); ek.sahne.appendChild(ek.cv);
    ek.bildiri = el('div','adc-ft-bildiri'); ek.sahne.appendChild(ek.bildiri);
    panel.appendChild(ek.sahne);
    ek.alt = el('div','adc-ft-alt-cubuk'); panel.appendChild(ek.alt);
    ek.cv.addEventListener('pointerdown', dokun);
    ek.c = ek.cv.getContext('2d');
    boyutla(); altCiz();
    bildir(G.mod === 'bolum' && G.opt.bolum === 0 && !G.dalga ? 'Yolun kenarında bir kareye dokun 👆' : modAdi(G.opt), 3.5);
    ek.son = performance.now(); ek.raf = requestAnimationFrame(kare);
  }
  function boyutla(){
    var W = ek.sahne.clientWidth || 360, H = ek.sahne.clientHeight || 520, o = Math.min(W/(9*K), H/(13*K));
    var w = Math.floor(9*K*o), h = Math.floor(13*K*o), s = o * Math.min(window.devicePixelRatio || 1, 2);
    ek.cv.style.width = w + 'px'; ek.cv.style.height = h + 'px';
    ek.cv.width = Math.round(9*K*s); ek.cv.height = Math.round(13*K*s); ek.s = s; ek.o = o;
    ek.zemin = document.createElement('canvas'); ek.zemin.width = ek.cv.width; ek.zemin.height = ek.cv.height;
    var z = ek.zemin.getContext('2d'); z.setTransform(s,0,0,s,0,0); CIZ.zemin(z, G);
  }
  function dur(){ if (ek && ek.raf) cancelAnimationFrame(ek.raf); ek = null; G = null; }

  function kare(simdi){
    if (!ek) return;
    ek.raf = requestAnimationFrame(kare);
    var dt = Math.min(.05, (simdi - ek.son)/1000); ek.son = simdi;
    if (kok.style.display !== 'flex') return;
    if (!ek.dur && !G.bitti) {
      for (var i = 0; i < hiz && !G.bitti; i++) { FT.adim(G, dt); olaylar(); }
      efektAdim(dt*Math.min(hiz,2));
    } else efektAdim(dt);
    if (!ek) return;
    ek.t += ek.dur ? 0 : dt;
    ciz();
    if ((ek.hudT = (ek.hudT||0) - dt) <= 0) { ek.hudT = .12; hud(); }
  }
  function hud(){
    var a = '❤ ' + G.can, b = '🪙 ' + G.altin, c = '🌊 ' + G.dalga + (G.mod === 'sonsuz' ? '' : '/' + G.dalgaSay);
    if (ek.hCan.textContent !== a) ek.hCan.textContent = a;
    if (ek.hAltin.textContent !== b) ek.hAltin.textContent = b;
    if (ek.hDalga.textContent !== c) ek.hDalga.textContent = c;
    if (ek.yetler) ek.yetler.forEach(function(y){ var o = Math.round(G.bek[y.q.id] / y.q.bek * 100); y.i.style.height = o + '%'; y.b.disabled = o > 0 || !G.dalga; y.b.classList.toggle('adc-ft-secili', ek.hedefle === y.q.id); });
    if (ek.cagirB) {
      var bekleme = G.kuyruk.length > 0 || !G.sonraki;
      var yazi = bekleme ? '⚔ Savaş sürüyor' : G.sayac > 0 ? '▶ Çağır (' + Math.ceil(G.sayac) + ') +' + Math.round(G.sayac*2) + '🪙' : '▶ ' + (G.dalga+1) + '. dalgayı çağır';
      if (ek.cagirB.textContent !== yazi) ek.cagirB.textContent = yazi;
      ek.cagirB.disabled = bekleme;
    }
    if (ek.fiyatlar) ek.fiyatlar.forEach(function(f){ f[0].style.opacity = G.altin >= f[1] ? '1' : '.5'; });
  }

  function ciz(){
    var c = ek.c, s = ek.s, i, sx = 0, sy = 0;
    if (ek.sallan > 0) { sx = (Math.random()-.5)*6*ek.sallan; sy = (Math.random()-.5)*6*ek.sallan; }
    c.setTransform(1,0,0,1,0,0); c.drawImage(ek.zemin, sx*s, sy*s);
    c.setTransform(s,0,0,s,sx*s,sy*s); c.lineJoin = 'round'; c.lineCap = 'round';
    var t = ek.t;
    CIZ.kapi(c, G, t);
    var sec = ek.sec, menzil = 0, mx, my;
    if (sec && sec.b) { menzil = FT.deger(sec.b).menzil; mx = sec.b.x; my = sec.b.y; }
    else if (sec) { mx = sec.x+.5; my = sec.y+.5; if (ek.secTur) menzil = FT.BIRIM[ek.secTur].sev[0].menzil; c.strokeStyle = '#fff'; c.lineWidth = 2; c.setLineDash([5,4]); c.strokeRect(sec.x*K+3, sec.y*K+3, K-6, K-6); c.setLineDash([]); }
    if (menzil) { c.fillStyle = 'rgba(255,255,255,.2)'; c.strokeStyle = '#0000ee'; c.lineWidth = 1.5; c.beginPath(); c.arc(mx*K, my*K, menzil*K, 0, 6.29); c.fill(); c.stroke(); }
    if (sec && sec.b && sec.b.top) { var tp = sec.b.top; CIZ.cok(c, [tp.x*K,tp.y*K-18, tp.x*K+12,tp.y*K-13, tp.x*K,tp.y*K-9], '#ffcc00', 1); c.strokeStyle = '#241c4a'; c.beginPath(); c.moveTo(tp.x*K,tp.y*K-18); c.lineTo(tp.x*K,tp.y*K); c.stroke(); }
    /* y sırasına göre çiz ki öndekiler üstte kalsın */
    var liste = [];
    G.birim.forEach(function(b){ liste.push([b.y, 0, b]); });
    G.asker.forEach(function(a){ liste.push([a.y, 1, a]); });
    G.dusman.forEach(function(e){ if (!e.d.ucar) liste.push([e.y, 2, e]); });
    liste.push([G.kale.y + .35, 3, null]);
    liste.sort(function(a,b){ return a[0]-b[0]; });
    for (i = 0; i < liste.length; i++) {
      var l = liste[i], o = l[2];
      if (l[1] === 0) CIZ.birim(c, o, t);
      else if (l[1] === 1) CIZ.asker(c, o, t);
      else if (l[1] === 2) CIZ.dusman(c, o.tur, o.x*K, o.y*K, t + o.faz, o);
      else CIZ.kale(c, G.kale.x*K, G.kale.y*K, t, {logo:logo, skin:skin(), oran:G.can/G.canMax, ad:D.ad, altinBayrak:D.topluluk && D.topluluk.tamam});
    }
    G.dusman.forEach(function(e){ if (e.d.ucar) CIZ.dusman(c, e.tur, e.x*K, e.y*K, t + e.faz, e); });
    G.mermi.forEach(function(m){
      var x = m.x*K, y = m.y*K;
      if (m.tur === 'okcu') {
        var a = Math.atan2(m.ty-m.y0, m.tx-m.x0); c.save(); c.translate(x,y); c.rotate(a);
        if (D.kozmetik.kalp) { c.fillStyle = '#ff2b7a'; c.font = 'bold '+(m.buyuk?16:11)+'px sans-serif'; c.textAlign = 'center'; c.rotate(-a); c.fillText('♥',0,4); }
        else { var u = m.buyuk ? 16 : 10; c.strokeStyle = '#4a2a10'; c.lineWidth = m.buyuk ? 3.5 : 2; c.beginPath(); c.moveTo(-u,0); c.lineTo(2,0); c.stroke(); CIZ.cok(c,[5,0,-1,-3.5,-1,3.5],'#eef',1); }
        c.restore();
      } else if (m.tur === 'topcu') { var h = Math.sin(m.p*3.1416)*24; CIZ.top(c, x, y-h, m.buyuk ? 7.5 : 4.5, '#3a3654'); }
      else { CIZ.top(c, x, y, 4.5, '#d9a8ff'); c.fillStyle = 'rgba(166,77,255,.5)'; c.beginPath(); c.arc(x-(m.tx-m.x0)*4, y-(m.ty-m.y0)*4, 3, 0, 6.29); c.fill(); }
    });
    efektCiz(c);
    if (ek.hedefle) { c.fillStyle = 'rgba(0,0,80,.18)'; c.fillRect(0,0,9*K,13*K); c.fillStyle = '#fff'; c.font = 'bold 14px monospace'; c.textAlign = 'center'; c.fillText(ek.hedefle === 'bayrak' ? 'Bayrağı yola dik' : 'Hedefe dokun', 4.5*K, 24); }
    if (ek.dur) { c.fillStyle = 'rgba(26,22,80,.4)'; c.fillRect(0,0,9*K,13*K); }
    if (G.can <= 5 && !G.bitti) { c.strokeStyle = 'rgba(255,40,80,' + (.35+.25*Math.sin(t*6)) + ')'; c.lineWidth = 8; c.strokeRect(0,0,9*K,13*K); }
  }

  /* ---------- efekt ve ses ---------- */
  function ekle(e){ if (ek.efekt.length < 140) { e.t = 0; ek.efekt.push(e); } }
  function parca(x,y,renk,n,g){ for (var i = 0; i < n; i++) { var a = Math.random()*6.29, h = 30+Math.random()*70; ekle({o:'p', x:x*K, y:y*K, vx:Math.cos(a)*h, vy:Math.sin(a)*h-40, renk:renk, sure:.5, b:g||3}); } }
  function olaylar(){
    var l = G.olay; G.olay = [];
    for (var i = 0; i < l.length; i++) {
      var o = l[i];
      if (o.o === 'olum') { parca(o.x,o.y, o.tur === 'virus' || o.tur === 'mini' ? '#c6f24a' : o.tur === 'trol' ? '#74c95a' : '#fff', FT.DUSMAN[o.tur].boss ? 40 : 6); ekle({o:'y', x:o.x*K, y:o.y*K-10, yazi:'+'+o.altin, renk:'#ffe14d', sure:.7}); bip(520,.04,'square',.02); if (FT.DUSMAN[o.tur].boss) { ek.sallan = 1.5; bip(130,.4); bildir('👑 ' + FT.DUSMAN[o.tur].ad + ' banlandı!', 2.5); } }
      else if (o.o === 'atis') bip(o.tur === 'topcu' ? 140 : o.tur === 'buyucu' ? 700 : 340, .03, 'triangle', .015);
      else if (o.o === 'isabet') parca(o.x,o.y, o.buyu ? '#d9a8ff' : '#fff', 3, 2);
      else if (o.o === 'patla') { ekle({o:'h', x:o.x*K, y:o.y*K, r:o.r*K, renk:'#ff8a00', sure:.3}); parca(o.x,o.y,'#ff8a00',7); bip(90,.12,'sawtooth',.03); }
      else if (o.o === 'buz' || o.o === 'firtina') ekle({o:'h', x:o.x*K, y:o.y*K, r:o.r*K, renk:o.o === 'firtina' ? '#fff' : '#6fdcff', sure:.45});
      else if (o.o === 'balyoz') { ekle({o:'h', x:o.x*K, y:o.y*K+6, r:o.r*K, renk:'#ff2bd6', sure:.35}); bip(75,.15,'sawtooth',.04); ek.sallan = Math.max(ek.sallan,.25); }
      else if (o.o === 'ban') ekle({o:'y', x:o.x*K, y:o.y*K-20, yazi:'BAN!', renk:'#ff4d4d', sure:.8});
      else if (o.o === 'simsek' || o.o === 'isin') ekle({o:o.o, p:[[o.x,o.y-.5]].concat(o.n), sure:o.o === 'isin' ? .3 : .18});
      else if (o.o === 'kur' || o.o === 'yukselt') { parca(o.x,o.y+.2,'#ffe14d',10); bip(o.o === 'kur' ? 440 : 660, .09); }
      else if (o.o === 'sat') { parca(o.x,o.y,'#ffcc00',12); bip(300,.08); }
      else if (o.o === 'sizdi') { ek.sallan = .8; ekle({o:'y', x:o.x*K, y:o.y*K-30, yazi:'-'+o.kalp+' ❤', renk:'#ff3b5c', sure:1}); bip(110,.25,'sawtooth',.05); }
      else if (o.o === 'yagmur') { for (var j = 0; j < 34; j++) ekle({o:'y', x:(o.x+(Math.random()-.5)*3)*K, y:(o.y+(Math.random()-.8)*3)*K, yazi:'AaÇçĞğİŞşÜ?!'.charAt(Math.floor(Math.random()*13)), renk:['#fff','#ffe14d','#35ffd0','#ff8ad6'][j%4], sure:.5+Math.random()*.5, dus:1}); ekle({o:'h', x:o.x*K, y:o.y*K, r:1.5*K, renk:'#ffe14d', sure:.5}); bip(880,.2); }
      else if (o.o === 'filtre') { ekle({o:'f', sure:.6, renk:'#bff1ff'}); bip(1040,.25); }
      else if (o.o === 'cagri') { parca(o.x,o.y,'#2bd97a',18); bip(520,.2); }
      else if (o.o === 'cagir') parca(o.x,o.y,'#3d5cff',8);
      else if (o.o === 'atla') { parca(o.x,o.y,'#ff2bd6',14); bip(200,.1,'square'); }
      else if (o.o === 'sustur') ekle({o:'y', x:o.x*K, y:o.y*K-30, yazi:'susturuldu', renk:'#fff', sure:1});
      else if (o.o === 'dalga') { if (G.mod !== 'bolum') yaz(anahtar('devam'), null); bildir(o.boss ? '⚠ ' + FT.DUSMAN[o.boss].ad + ' geliyor!' : '🌊 ' + o.n + '. dalga', 2); bip(o.boss ? 180 : 392, .2, 'square'); ek.panelAnahtar = ''; if (!ek.sec) altCiz(); }
      else if (o.o === 'temiz') { var M = ['Funsub hâlâ ayakta!','Nöbet sende, kale güvende.','Spam geçemez!','Topluluk seninle gurur duyuyor.','Harika savunma!']; bildir(M[o.n % M.length] + ' +' + o.altin + '🪙', 2.4); bip(784,.15); yaz(anahtar('devam'), ozet()); if (!ek.sec) altCiz(); }
      else if (o.o === 'kazandi' || o.o === 'yenildi') { bitir(o.o === 'kazandi'); return; }
    }
  }
  function ozet(){ var s = FT.kaydet(G); s.jeton = ek.jeton; return s; }
  function efektAdim(dt){
    if (ek.sallan > 0) ek.sallan -= dt*3;
    for (var i = ek.efekt.length-1; i >= 0; i--) { var e = ek.efekt[i]; e.t += dt; if (e.o === 'p') { e.x += e.vx*dt; e.y += e.vy*dt; e.vy += 160*dt; } else if (e.o === 'y') e.y += (e.dus ? 70 : -26)*dt; if (e.t >= e.sure) ek.efekt.splice(i,1); }
    if (ek.bildiriT > 0) { ek.bildiriT -= dt; if (ek.bildiriT <= 0) ek.bildiri.style.display = 'none'; }
    if (G.bitti === 1 && D.kozmetik.fisek && Math.random() < .06) parca(1+Math.random()*7, 2+Math.random()*7, ['#ff2bd6','#ffe14d','#35ffd0','#3d5cff'][Math.floor(Math.random()*4)], 22);
  }
  function efektCiz(c){
    for (var i = 0; i < ek.efekt.length; i++) {
      var e = ek.efekt[i], o = 1 - e.t/e.sure;
      c.globalAlpha = Math.max(0, Math.min(1, o*1.5));
      if (e.o === 'p') { c.fillStyle = e.renk; c.fillRect(e.x-e.b/2, e.y-e.b/2, e.b, e.b); }
      else if (e.o === 'y') { c.font = 'bold 11px monospace'; c.textAlign = 'center'; c.lineWidth = 2.5; c.strokeStyle = '#241c4a'; c.strokeText(e.yazi, e.x, e.y); c.fillStyle = e.renk; c.fillText(e.yazi, e.x, e.y); }
      else if (e.o === 'h') { c.strokeStyle = e.renk; c.lineWidth = 1+5*o; c.beginPath(); c.arc(e.x, e.y, Math.max(1, e.r*(1-o*o*.8)), 0, 6.29); c.stroke(); }
      else if (e.o === 'f') { c.globalAlpha = o*.55; c.fillStyle = e.renk; c.fillRect(0,0,9*K,13*K); }
      else {
        c.beginPath(); e.p.forEach(function(p,j){ var x = p[0]*K + (e.o === 'simsek' && j ? (Math.random()-.5)*8 : 0), y = p[1]*K; if (j) { if (e.o === 'simsek') { var q = e.p[j-1]; c.lineTo((q[0]+p[0])*K/2+(Math.random()-.5)*14, (q[1]+p[1])*K/2+(Math.random()-.5)*14); } c.lineTo(x,y); } else c.moveTo(x,y); });
        c.strokeStyle = e.o === 'isin' ? '#ff5a8a' : '#fff36b'; c.lineWidth = e.o === 'isin' ? 7*o : 3.5; c.stroke(); c.strokeStyle = '#fff'; c.lineWidth = 1.5; c.stroke();
      }
    }
    c.globalAlpha = 1;
  }
  function bildir(y, sn){ ek.bildiri.textContent = y; ek.bildiri.style.display = 'block'; ek.bildiriT = sn; }
  function bip(f, sn, tip, s){
    if (!ses) return;
    var n = performance.now(); if (tip && bip.son && n - bip.son < 60) return; bip.son = n;
    try {
      AC = AC || new (window.AudioContext || window.webkitAudioContext)();
      if (AC.state === 'suspended') AC.resume();
      var o = AC.createOscillator(), g = AC.createGain(); o.type = tip || 'square'; o.frequency.value = f;
      g.gain.setValueAtTime(s || .04, AC.currentTime); g.gain.exponentialRampToValueAtTime(.001, AC.currentTime + sn);
      o.connect(g); g.connect(AC.destination); o.start(); o.stop(AC.currentTime + sn);
    } catch(e) {}
  }

  /* ---------- alt çubuk ---------- */
  function altCiz(){
    var a = ek.alt; a.innerHTML = ''; ek.yetler = null; ek.cagirB = null; ek.fiyatlar = null;
    var sec = ek.sec;
    if (!sec) dalgaPanel(a); else if (sec.b) birimPanel(a, sec.b); else kurPanel(a, sec);
    hud();
  }
  function sec(s, tur){ ek.sec = s; ek.secTur = tur || null; ek.hedefle = null; altCiz(); }
  function dalgaPanel(a){
    var d = el('div','adc-ft-dalga'), y = el('div','adc-ft-yetler');
    ek.yetler = [];
    FT.YETENEK.forEach(function(q){
      if (!FT.yetenekAcik(G,q)) return;
      var b = dg('adc-ft-yet', q.ikon + '<small>' + q.ad.replace(' ','<br>') + '</small>', function(){
        if (!q.hedef) { FT.yetenek(G, q.id); olaylar(); }
        else ek.hedefle = ek.hedefle === q.id ? null : q.id;
        hud();
      });
      var i = el('i'); b.appendChild(i); y.appendChild(b); ek.yetler.push({q:q, b:b, i:i});
    });
    if (ek.yetler.length) d.appendChild(y);
    var c = el('div','adc-ft-cagir'), s = G.sonraki;
    if (s) {
      var gl = el('div','adc-ft-gelen'), notlar = [];
      gl.appendChild(el('span', null, 'Sıradaki:')); s.grup.forEach(function(g){ var sp = el('span'); sp.appendChild(CIZ.ikon(g.tur, 24, true)); sp.appendChild(document.createTextNode('×' + g.adet)); sp.title = FT.DUSMAN[g.tur].ad; gl.appendChild(sp); var n = FT.DUSMAN[g.tur].not; if (n) notlar.push(FT.DUSMAN[g.tur].ad + ' ' + n); });
      c.appendChild(gl);
      if (notlar.length) c.appendChild(el('div','adc-ft-not', '⚠ ' + notlar.slice(0,2).join(' · ')));
      ek.cagirB = dg('adc-ft-ana', '▶', function(){ FT.dalgaCagir(G); olaylar(); altCiz(); });
      c.appendChild(ek.cagirB);
    } else c.appendChild(el('b', null, 'Son dalga! Dayan! 💪'));
    d.appendChild(c); a.appendChild(d);
  }
  function kurPanel(a, s){
    var k = el('div','adc-ft-kurlar'); ek.fiyatlar = [];
    FT.SIRA.forEach(function(t){
      var v = FT.BIRIM[t], acik = FT.acik(G,t);
      var b = dg(ek.secTur === t ? 'adc-ft-secili' : '', '', function(){ if (!acik) return; if (ek.secTur === t) kurTamam(); else sec(s, t); });
      if (acik) { b.appendChild(CIZ.ikon(t, 38)); b.appendChild(el('div', null, v.fiyat + '🪙')); ek.fiyatlar.push([b, v.fiyat]); }
      else { b.innerHTML = '<div style="font-size:22px">🔒</div><div>' + v.acilis + '. bölüm</div>'; b.disabled = true; }
      b.title = v.ad; k.appendChild(b);
    });
    a.appendChild(k);
    var ac = el('div','adc-ft-aciklama'), tur = ek.secTur;
    ac.appendChild(el('span', null, tur ? '<b>' + FT.BIRIM[tur].ad + '</b>: ' + FT.BIRIM[tur].yazi : 'Bir birim seç. Daire menzilini gösterir.'));
    if (tur) { var kb = dg('adc-ft-ana', 'Kur ✓', kurTamam); ac.appendChild(kb); ek.fiyatlar.push([kb, FT.BIRIM[tur].fiyat]); }
    ac.appendChild(dg('', '✕', function(){ sec(null); }));
    a.appendChild(ac);
  }
  function kurTamam(){
    var s = ek.sec, b = FT.kur(G, s.x, s.y, ek.secTur);
    if (!b) { bildir('Altın yetmiyor 🪙', 1.4); return; }
    olaylar(); sec(null); if (!G.dalga) yaz(anahtar('devam'), null);
  }
  function birimPanel(a, b){
    var v = FT.BIRIM[b.tur], d = FT.deger(b), k = el('div','adc-ft-secim');
    var ad = b.ozel >= 0 ? v.ozel[b.ozel].ad : v.ad + ' · seviye ' + (b.sev+1);
    var bilgi = b.tur === 'nobet' ? d.adet + ' asker · ' + d.can + ' can · ' + d.has + ' hasar' : d.has + ' hasar · ' + (Math.round(10/d.bek)/10) + '/sn · menzil ' + d.menzil;
    var u = el('div', null, '<span style="flex:1"><b>' + ad + '</b><br>' + bilgi + '</span>');
    u.appendChild(dg('', 'Sat +' + FT.satisFiyati(G,b), function(){ FT.sat(G,b); olaylar(); sec(null); }));
    u.appendChild(dg('', '✕', function(){ sec(null); })); k.appendChild(u);
    var yk = el('div'); ek.fiyatlar = [];
    function yukselt(oz){ return function(){ if (FT.yukselt(G,b,oz)) { olaylar(); altCiz(); } else bildir('Altın yetmiyor 🪙', 1.4); }; }
    if (b.ozel >= 0) yk.appendChild(el('span', null, '⭐ En üst seviye. ' + v.ozel[b.ozel].yazi));
    else if (b.sev < 2) { var n = v.sev[b.sev+1], bt = dg('adc-ft-ana adc-ft-genis', '⬆ Yükselt ' + n.fiyat + '🪙', yukselt()); yk.appendChild(bt); ek.fiyatlar.push([bt, n.fiyat]); }
    else v.ozel.forEach(function(o,i){ var bt = dg('adc-ft-genis', o.ad + ' ' + o.fiyat + '🪙<small>' + o.yazi + '</small>', yukselt(i)); yk.appendChild(bt); ek.fiyatlar.push([bt, o.fiyat]); });
    k.appendChild(yk);
    var hd = el('div');
    if (b.tur === 'nobet') hd.appendChild(dg(ek.hedefle === 'bayrak' ? 'adc-ft-secili' : '', '🚩 Askerleri taşı', function(){ ek.hedefle = 'bayrak'; altCiz(); }));
    else if (b.tur !== 'buz' && b.tur !== 'balyoz') {
      hd.appendChild(el('span', null, 'Hedef:'));
      [['ilk','İlk'],['son','Son'],['guclu','Güçlü'],['yakin','Yakın']].forEach(function(h){ hd.appendChild(dg(b.hedef === h[0] ? 'adc-ft-secili' : '', h[1], function(){ b.hedef = h[0]; altCiz(); })); });
    }
    k.appendChild(hd); a.appendChild(k);
  }

  function dokun(e){
    e.preventDefault();
    if (!ek || G.bitti) return;
        var r = ek.cv.getBoundingClientRect(), x = (e.clientX - r.left)/ek.o/K, y = (e.clientY - r.top)/ek.o/K, hx = Math.floor(x), hy = Math.floor(y);
    if (ek.hedefle === 'bayrak') { if (ek.sec && ek.sec.b && !FT.bayrak(G, ek.sec.b, x, y)) { bildir('Menzil içinde yola dokun', 1.4); return; } ek.hedefle = null; altCiz(); return; }
    if (ek.hedefle) { FT.yetenek(G, ek.hedefle, x, y); ek.hedefle = null; olaylar(); hud(); return; }
    var b = G.birim.filter(function(b){ return Math.floor(b.x) === hx && Math.floor(b.y) === hy; })[0];
    if (!b) b = G.birim.filter(function(b){ return Math.hypot(b.x-x, b.y-.25-y) < .6; })[0];
    if (b) sec({b:b});
    else if (FT.kurulur(G,hx,hy)) sec({x:hx, y:hy}, ek.secTur);
    else sec(null);
  }
  function tus(e){
    if (!kok || kok.style.display !== 'flex') return;
    if (e.key === 'Escape') { if (ek && (ek.sec || ek.hedefle)) sec(null); else kapat(); return; }
    if (!ek || G.bitti) return;
    var k = e.key.toLowerCase(), n = +k;
    if (k === ' ') { e.preventDefault(); FT.dalgaCagir(G); olaylar(); if (!ek.sec) altCiz(); }
    else if (k === 'p') duraklat();
    else if (k === 'h') hizDegis();
    else if (n >= 1 && n <= 6 && ek.sec && !ek.sec.b && FT.acik(G, FT.SIRA[n-1])) { if (ek.secTur === FT.SIRA[n-1]) kurTamam(); else sec(ek.sec, FT.SIRA[n-1]); }
  }
  function hizDegis(){ hiz = hiz % 3 + 1; ek.hizB.textContent = hiz + 'x'; }

  /* Durdur: durmuşken de birim kurulup yükseltilebilir; menüden devam ya da çık */
  function duraklat(zorla){
    if (!ek || G.bitti) return;
    if (ek.perde) { if (!zorla) { ek.perde.sil(); ek.perde = null; durYaz(false); } return; }
    if (ek.dur && !zorla) { durYaz(false); return; }
    durYaz(true);
    var p = ek.perde = pencere();
    p.kutu.appendChild(el('b', null, '⏸ Nöbet durdu'));
    p.kutu.appendChild(dg('adc-ft-ana', '▶ Devam', function(){ duraklat(); }));
    p.kutu.appendChild(dg('', '🔍 Kaleyi incele (durmuş hâlde kur)', function(){ p.sil(); ek.perde = null; bildir('Durdu. Kur, yükselt; devam için ▶', 4); }));
    if (G.mod === 'sonsuz' && G.dalga > 1) p.kutu.appendChild(dg('', '🏁 Bitir ve puanı kaydet', function(){ p.sil(); ek.perde = null; G.bitti = -1; bitir(false); }));
    p.kutu.appendChild(dg('', '🏠 Ana menü (dalga arası kaydedilir)', function(){ if (G.dalga && !G.kuyruk.length && !G.dusman.length) yaz(anahtar('devam'), ozet()); p.sil(); menu(); }));
  }

  function durYaz(d){ ek.dur = d; ek.durB.textContent = d ? '▶' : '⏸'; }

  function bitir(kazandi){
    var o = G.opt, puan = FT.puan(G), yildiz = kazandi && G.mod === 'bolum' ? FT.yildiz(G) : 0, k = kayit();
    var ist = {action:'adc_ft_bitti', jeton:ek.jeton, kazandi:kazandi ? 1 : 0, dalga:G.dalga, oldurulen:G.oldurulen, can:G.can};
    var oldurulen = G.oldurulen, dalga = G.dalga, sonsuz = G.mod === 'sonsuz';
    yaz(anahtar('devam'), null); ek.sec = null; ek.hedefle = null; altCiz(); ek.alt.innerHTML = '';
    bip(kazandi ? 880 : 150, .5, 'square');
    var oyun = ek;
    setTimeout(function(){
      if (ek !== oyun) return;
      var p = pencere(), ku = p.kutu;
      ku.appendChild(el('b', null, kazandi ? '🎉 FUNSUB KURTULDU!' : sonsuz ? '🏁 Nöbet bitti' : '💔 Kale düştü'));
      if (yildiz) ku.appendChild(el('div','adc-ft-yildizlar', '<span>★</span><span>' + (yildiz > 1 ? '★' : '☆') + '</span><span>' + (yildiz > 2 ? '★' : '☆') + '</span>'));
      ku.appendChild(el('div', null, (o.mod === 'bolum' ? '' : 'Puan <b style="font-size:24px;color:#0000ee">' + puan + '</b><br>') + dalga + '. dalga · ' + oldurulen + ' düşman durduruldu'));
      if (!kazandi && !sonsuz) ku.appendChild(el('div','adc-ft-alt', ['İpucu: zırhlı düşmana Büyücü kur.','İpucu: uçanları sadece ok ve büyü vurur.','İpucu: Nöbetçi düşmanı durdurur, arkasına Topçu koy.','İpucu: Atölye\'de yıldız harca.','İpucu: Kolay seçeneği var, utanmak yok.'][Math.floor(Math.random()*5)]));
      var sonuc = el('div','adc-ft-alt', D.uid ? 'Kaydediliyor…' : 'Giriş yaparsan puanın sıralamaya girer.'); ku.appendChild(sonuc);
      if (o.mod === 'bolum' && kazandi && o.bolum < 14) ku.appendChild(dg('adc-ft-ana', 'Sonraki bölüm ▶', function(){ oyunBaslat({mod:'bolum', bolum:o.bolum+1, zorluk:o.zorluk, atolye:kayit().a}); }));
      ku.appendChild(dg(kazandi ? '' : 'adc-ft-ana', '↻ Tekrar dene', function(){ var n = {}; for (var a in o) n[a] = o[a]; if (n.mod === 'bolum') n.atolye = kayit().a; oyunBaslat(n); }));
      ku.appendChild(dg('', '🏠 Menü', menu));
      if (D.uid) istek(ist, function(d){
        if (!d.sayildi) { sonuc.textContent = 'Bu oyun sayılamadı (başka bir yerde yeni oyun açılmış olabilir).'; return; }
        D.kayit = d.kayit; if (D.kayit.a instanceof Array) D.kayit.a = {}; D.tablo = d.tablo; D.rekor = d.rekor; D.topluluk = d.topluluk; D.odul = d.odul;
        sonuc.innerHTML = (d.mesaj.length ? d.mesaj.map(kac).join('<br>') : '✓ Kaydedildi') ;
      }, function(){ sonuc.textContent = 'Kaydedilemedi, bağlantını kontrol et.'; });
    }, kazandi ? 1400 : 700);
    if (!D.uid) { k.k = (k.k||0) + oldurulen; if (yildiz) { k.y[o.bolum] = Math.max(k.y[o.bolum]||0, yildiz); if (o.zorluk === 2) k.z[o.bolum] = 1; for (var i = 0; i < o.bolum; i++) k.y[i] = k.y[i] || 0; } kayitSakla(); }
  }
})();
