<?php

/**
 * Bahçem - ekran 1 (2026-12-25)
 * Pencere, ses, kayıt, üst ve alt çubuk. (ekran 3 ile birlikte çalışır)
 * Oyun kodu parçası; gelistirme/bahcem/build.py üretir, elle değiştirme. Gerekir: Bahçem çekirdeği.
 */
add_filter( 'adc_bh_js', function( $p ) {
    $p[30] = <<<'ADCJS'
/* BAHÇEM ekranı 1: pencere, bahçe sahnesi, dokunma/kaydırma, efektler, ses, kayıt. */
(function(){
  var BH = window.BH, C = BH.C, AYAR = window.adcBH;
  var E = BH.E = {D: null, S: null, kuyruk: [], ucan: false, fark: 0, mod: 'el', tohum: 'turp', ziyaret: null};
  var M, V, kok, sahne, tuvalEl, cx, dongu = null, kare = 0, W = 128, H = 224, BOY = 3;
  var sesAcik = true, AC = null, kelebek = null, kombo = 0, komboZaman = 0, sonMenu = '';
  try { sesAcik = localStorage.getItem('adc_bh_ses') !== '0'; E.tohum = localStorage.getItem('adc_bh_tohum') || 'turp'; } catch(e) {}

  function el(t, c, h){ var e = document.createElement(t); if (c) e.className = c; if (h != null) e.innerHTML = h; return e; }
  function kac(s){ return String(s == null ? '' : s).replace(/[&<>"']/g, function(x){ return '&#' + x.charCodeAt(0) + ';'; }); }
  function res(c, px){ return '<img class="adc-bh-px" alt="" src="' + C.url(c) + '" style="width:' + (px || 24) + 'px;height:' + (px || 24) + 'px">'; }
  function sayi(n){ n = Math.floor(n); if (n >= 1000000) return (Math.floor(n / 100000) / 10).toString().replace('.', ',') + 'M'; if (n >= 100000) return Math.floor(n / 1000) + 'K'; return n.toLocaleString('tr-TR'); }
  function sure(sn){ sn = Math.max(0, Math.ceil(sn)); if (sn < 60) return sn + ' sn'; if (sn < 3600) return Math.ceil(sn / 60) + ' dk'; var s = Math.floor(sn / 3600), d = Math.round((sn % 3600) / 60); return s + ' sa' + (d ? ' ' + d + ' dk' : ''); }
  function simdi(){ return Math.floor(Date.now() / 1000) + E.fark; }
  BH.ui = {el: el, kac: kac, res: res, sayi: sayi, sure: sure, simdi: simdi};

  /* ---------- ses ---------- */
  function bip(f, sn, tur, ses, gec){
    if (!sesAcik) return;
    try {
      if (!AC) AC = new (window.AudioContext || window.webkitAudioContext)();
      if (AC.state === 'suspended') AC.resume();
      var t = AC.currentTime + (gec || 0), o = AC.createOscillator(), g = AC.createGain();
      o.type = tur || 'square'; o.frequency.setValueAtTime(f, t);
      g.gain.setValueAtTime(ses || 0.04, t); g.gain.exponentialRampToValueAtTime(0.0001, t + sn);
      o.connect(g); g.connect(AC.destination); o.start(t); o.stop(t + sn);
    } catch(e) {}
  }
  var SES = {
    sur: function(){ bip(140, 0.09, 'triangle', 0.12); },
    temizle: function(){ bip(220, 0.06, 'sawtooth', 0.03); bip(330, 0.06, 'square', 0.02, 0.04); },
    ek: function(){ bip(330, 0.07, 'triangle', 0.09); bip(440, 0.07, 'triangle', 0.06, 0.05); },
    sula: function(){ bip(700, 0.1, 'sine', 0.07); bip(900, 0.1, 'sine', 0.05, 0.05); },
    hasat: function(n){ var f = 520 * Math.pow(1.0595, Math.min(n, 24)); bip(f, 0.08, 'square', 0.035); bip(f * 1.5, 0.12, 'square', 0.025, 0.05); },
    para: function(){ bip(988, 0.07, 'square', 0.035); bip(1319, 0.18, 'square', 0.035, 0.07); },
    buyuk: function(){ [523, 659, 784, 1047, 1319].forEach(function(f, i){ bip(f, 0.22, 'square', 0.04, i * 0.09); }); },
    olmaz: function(){ bip(150, 0.12, 'square', 0.03); }
  };
  BH.ses = SES;

  /* ---------- kayıt ve eşitleme ---------- */
  var gonderZaman = null, hataSay = 0;
  function istek(veri, cb, hata){
    var f = new FormData();
    for (var k in veri) f.append(k, veri[k]);
    if (E.D && E.D.nonce) f.append('n', E.D.nonce);
    fetch(AYAR.ajax, {method: 'POST', body: f, credentials: 'same-origin'}).then(function(r){ return r.json(); })
      .then(function(j){ if (j && j.success) { if (cb) cb(j.data); } else if (hata) hata(j && j.data); }).catch(function(){ if (hata) hata(); });
  }
  E.istek = istek;
  function planla(ms){ clearTimeout(gonderZaman); gonderZaman = setTimeout(gonder, ms == null ? 2500 : ms); }
  function gonder(){
    if (!E.D || !E.D.uid || E.ucan || !E.kuyruk.length) return;
    var paket = E.kuyruk.splice(0, 150);
    E.ucan = true;
    istek({action: 'adc_bh_is', surum: E.D.surum, h: JSON.stringify(paket)}, function(d){
      E.ucan = false; hataSay = 0;
      E.D.surum = d.surum; E.fark = d.simdi - Math.floor(Date.now() / 1000);
      E.S = M.duzelt(d.s);
      E.kuyruk.forEach(function(q){ M.uygula(E.S, q.slice(1), q[0]); });
      if (d.tablo) E.D.tablo = d.tablo;
      (d.mesaj || []).forEach(function(m){ bildir(m, 3500); });
      if (d.cakisma) bildir('Bahçen başka bir yerde de açıktı, güncel hâli yüklendi.', 4000);
      tazele();
      if (E.kuyruk.length) planla(300);
    }, function(){
      E.ucan = false; hataSay++;
      E.kuyruk = paket.concat(E.kuyruk);
      if (hataSay === 2) bildir('Bağlantı yok gibi. Kaydetmeyi deniyorum…', 3000);
      planla(Math.min(30000, 3000 * hataSay));
    });
  }
  function yap(a){
    if (!E.S || E.ziyaret) return false;
    var t = Math.max(simdi(), E.S.t), oncekiSev = M.sev(E.S.xp);
    if (!M.uygula(E.S, a, t)) return false;
    E.kuyruk.push([t].concat(a));
    var yeniSev = M.sev(E.S.xp);
    if (yeniSev > oncekiSev) { seviyeKutla(oncekiSev, yeniSev); }
    planla(E.kuyruk.length > 60 ? 0 : 2500);
    return true;
  }
  E.yap = function(a){ var r = yap(a); if (r) tazele(); return r; };

  /* ---------- pencere ---------- */
  E.ac = function(){
    if (!kok) kur();
    kok.style.display = 'flex';
    document.documentElement.style.overflow = 'hidden';
    document.querySelectorAll('video,audio').forEach(function(v){ try { v.pause(); } catch(e) {} });
    if (!dongu) dongu = setInterval(tik, 200);
    E.ziyaret = null;
    if (E.ucan || E.kuyruk.length) { tazele(); return; }
    E.S = null; yukleniyor();
    istek({action: 'adc_bh_ac'}, function(d){
      E.D = d; V = d.veri; BH.kur(V); M = BH.M;
      E.fark = d.simdi - Math.floor(Date.now() / 1000);
      E.S = d.s ? M.duzelt(d.s) : M.yeni(1 + Math.floor(Math.random() * 90000), d.simdi);
      M.hazirla(E.S, simdi());
      if (!V.ekin[E.tohum] || V.ekin[E.tohum].sev > M.sev(E.S.xp)) E.tohum = 'turp';
      kurAlt(); boyutla(); tazele(); hosgeldin();
    }, function(){ sahne.querySelector('.adc-bh-yukle').textContent = 'Bağlanılamadı. Kapatıp tekrar dene.'; });
  };
  function yukleniyor(){
    var y = sahne.querySelector('.adc-bh-yukle');
    if (!y) { y = el('div', 'adc-bh-yukle'); sahne.appendChild(y); }
    y.textContent = 'Bahçe uyanıyor…';
    if (cx) cx.clearRect(0, 0, W * BOY, H * BOY);
  }
  function kapat(){
    gonder();
    E.panelKapat && E.panelKapat();
    kok.style.display = 'none';
    document.documentElement.style.overflow = '';
    clearInterval(dongu); dongu = null;
    if (AC) { try { AC.suspend(); } catch(e) {} }
    if (location.hash === '#bahcem') history.replaceState(null, '', location.pathname + location.search);
  }
  E.kapat = kapat;
  function kur(){
    kok = el('div', 'adc-bh'); kok.setAttribute('role', 'dialog'); kok.setAttribute('aria-modal', 'true'); kok.setAttribute('aria-label', 'Bahçem');
    kok.innerHTML = '<div class="adc-bh-kabuk"><div class="adc-bh-ust"></div><div class="adc-bh-sahne"><div class="adc-bh-tvl"><canvas width="' + W * BOY + '" height="' + H * BOY + '"></canvas></div><div class="adc-bh-ipucu" aria-live="polite"></div></div><div class="adc-bh-alt"></div><div class="adc-bh-panelkok"></div></div>';
    document.body.appendChild(kok);
    E.kok = kok;
    sahne = kok.querySelector('.adc-bh-sahne');
    tuvalEl = kok.querySelector('canvas'); cx = tuvalEl.getContext('2d');
    tuvalEl.addEventListener('pointerdown', bas);
    tuvalEl.addEventListener('pointermove', surukle);
    window.addEventListener('pointerup', birak);
    window.addEventListener('pointercancel', birak);
    window.addEventListener('resize', function(){ if (kok.style.display !== 'none') boyutla(); });
    document.addEventListener('visibilitychange', function(){
      if (kok.style.display === 'none') return;
      if (document.hidden) { gonder(); clearInterval(dongu); dongu = null; if (AC) try { AC.suspend(); } catch(e) {} }
      else if (!dongu) dongu = setInterval(tik, 200);
    });
    window.addEventListener('pagehide', function(){
      if (!E.D || !E.D.uid || !E.kuyruk.length || !navigator.sendBeacon) return;
      var f = new FormData(); f.append('action', 'adc_bh_is'); f.append('n', E.D.nonce); f.append('surum', E.D.surum + (E.ucan ? 1 : 0)); f.append('h', JSON.stringify(E.kuyruk));
      navigator.sendBeacon(AYAR.ajax, f);
    });
  }
  function boyutla(){
    var w = sahne.clientWidth - 4, h = sahne.clientHeight - 4;
    var o = Math.min(w / W, h / H);
    tuvalEl.style.width = Math.floor(W * o) + 'px';
    tuvalEl.style.height = Math.floor(H * o) + 'px';
  }

  /* ---------- üst ve alt çubuk ---------- */
  function ust(){
    var u = kok.querySelector('.adc-bh-ust'), S = E.S;
    if (!S) { u.innerHTML = '<b class="adc-bh-baslik">BAHÇEM</b><span class="adc-bh-bos"></span><button type="button" class="adc-bh-x" aria-label="Kapat">✕</button>'; }
    else if (E.ziyaret) {
      var z = E.ziyaret;
      u.innerHTML = '<button type="button" class="adc-bh-geri">‹ Bahçem</button><span class="adc-bh-zad"><b>' + kac(z.ad) + '</b><small>Sv ' + M.sev(z.s.xp) + ' · güzellik ' + M.guzel(z.s) + '</small></span>'
        + '<button type="button" class="adc-bh-kalpver"' + (z.verdim || z.ben || !E.D.uid ? ' disabled' : '') + '>' + res(C.simge('kalp'), 18) + ' ' + z.kalp + '</button><button type="button" class="adc-bh-x" aria-label="Kapat">✕</button>';
    } else {
      var l = M.sev(S.xp), a = M.esik(l), b = M.esik(l + 1);
      u.innerHTML = '<span class="adc-bh-sv">' + l + '</span><span class="adc-bh-xp"><i style="width:' + Math.round(100 * (S.xp - a) / (b - a)) + '%"></i><small>' + sayi(S.xp - a) + ' / ' + sayi(b - a) + '</small></span>'
        + '<span class="adc-bh-para" data-adc-bh="akce">' + res(C.simge('akce'), 18) + '<b>' + sayi(S.akce) + '</b></span>'
        + '<span class="adc-bh-para">' + res(C.simge('cig'), 18) + '<b>' + sayi(S.cig) + '</b></span>'
        + '<button type="button" class="adc-bh-ses" aria-label="Ses">' + (sesAcik ? '♪' : '<s>♪</s>') + '</button><button type="button" class="adc-bh-x" aria-label="Kapat">✕</button>';
    }
    u.querySelector('.adc-bh-x').onclick = kapat;
    var s = u.querySelector('.adc-bh-ses');
    if (s) s.onclick = function(){ sesAcik = !sesAcik; try { localStorage.setItem('adc_bh_ses', sesAcik ? '1' : '0'); } catch(e) {} ust(); if (sesAcik) SES.para(); };
    var g = u.querySelector('.adc-bh-geri');
    if (g) g.onclick = function(){ E.ziyaret = null; tazele(); };
    var kv = u.querySelector('.adc-bh-kalpver');
    if (kv) kv.onclick = function(){
      kv.disabled = true;
      istek({action: 'adc_bh_kalp', uid: E.ziyaret.uid}, function(d){ E.ziyaret.kalp = d.kalp; E.ziyaret.verdim = true; SES.buyuk(); parcacik(W / 2, H / 2, [C.simge('kalp')], 14); ust(); });
    };
  }
  function kurAlt(){
    var a = kok.querySelector('.adc-bh-alt');
    a.innerHTML = '<div class="adc-bh-aletler">'
      + '<button type="button" data-mod="el">' + res(C.simge('el'), 24) + '<span>El</span></button>'
      + '<button type="button" data-mod="tohum" class="adc-bh-tohumdg"></button>'
      + '<button type="button" data-mod="gubre"></button></div>'
      + '<div class="adc-bh-menu">'
      + [['ambar', 'ambar', 'Ambar'], ['siparis', 'mektup', 'Sipariş'], ['gorev', 'kitap', 'Görev'], ['koy', 'koy', 'Köy'], ['siralama', 'kupa', 'Sıralama']].map(function(m){
        return '<button type="button" data-panel="' + m[0] + '">' + res(C.simge(m[1]), 24) + '<span>' + m[2] + '</span><i hidden></i></button>'; }).join('')
      + '</div>';
    a.onclick = function(o){
      var b = o.target.closest('button'); if (!b || !E.S) return;
      if (b.dataset.panel) { if (E.ziyaret) { E.ziyaret = null; tazele(); } E.panel(b.dataset.panel); return; }
      if (b.dataset.mod === 'tohum') { E.mod = 'el'; E.panel('tohum'); }
      else E.mod = b.dataset.mod;
      alt();
    };
    E.alt = a;
  }
  function alt(){
    var a = E.alt, S = E.S; if (!a || !S) return;
    var t = V.ekin[E.tohum], th = a.querySelector('.adc-bh-tohumdg');
    var ic = res(C.ekin(E.tohum, 2), 24) + '<span>' + kac(t.ad) + ' · ' + t.tohum + '</span><u>değiştir</u>';
    if (th._ic !== ic) { th.innerHTML = ic; th._ic = ic; }
    var gb = a.querySelector('[data-mod="gubre"]');
    var gi = res(C.esya('gubre'), 24) + '<span>Gübre ' + (S.env.gubre || 0) + '</span>';
    if (gb._ic !== gi) { gb.innerHTML = gi; gb._ic = gi; }
    a.querySelector('[data-mod="el"]').classList.toggle('adc-bh-secili', E.mod === 'el');
    gb.classList.toggle('adc-bh-secili', E.mod === 'gubre');
    var now = simdi();
    var say = {
      siparis: S.sip.filter(function(p){ return !p.bekle && M.yeterli(S, p.ist); }).length,
      gorev: M.gorevler(S, now).filter(function(g, i){ return !S.g.al['g' + i] && (S.g.c[g.k] || 0) >= g.hedef; }).length + (S.g.gelen ? 0 : 1) + (bolumHazir() ? 1 : 0),
      ambar: M.dolu(S) >= M.kap(S) ? '!' : 0
    };
    a.querySelectorAll('[data-panel]').forEach(function(b){
      var n = say[b.dataset.panel], i = b.querySelector('i');
      i.hidden = !n; if (n) i.textContent = n;
    });
  }
  function bolumHazir(){
    var b = V.bolum[E.S.bolum];
    return !!b && b.hedef.every(function(h){ return M.hedef(E.S, h) >= h[2]; });
  }
  E.bolumHazir = bolumHazir;
  function tazele(){ if (!kok || kok.style.display === 'none' || !E.S) return; var y = sahne.querySelector('.adc-bh-yukle'); if (y) y.remove(); ust(); alt(); ciz(); if (E.panelTazele) E.panelTazele(); }
  E.tazele = tazele;
ADCJS;
    return $p;
} );
