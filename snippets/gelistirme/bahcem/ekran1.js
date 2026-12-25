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

  /* ---------- sahne düzeni ---------- */
  var SLOT = [], HAY = [], IST = [], i;
  for (i = 0; i < 6; i++) SLOT.push([0, 60 + i * 16]);
  for (i = 0; i < 6; i++) SLOT.push([112, 60 + i * 16]);
  for (i = 0; i < 8; i++) SLOT.push([i * 16, 158]);
  SLOT.push([52, 3], [68, 3], [52, 20], [68, 20]);
  var HID = ['tavuk', 'inek', 'koyun', 'ari'], AID = ['degirmen', 'firin', 'kazan', 'mandira', 'tezgah'];
  for (i = 0; i < 4; i++) HAY.push([i * 32, 178, 32, 20]);
  for (i = 0; i < 5; i++) IST.push([6 + i * 24, 202, 20, 20]);
  var plotXY = function(i){ return [16 + (i % 6) * 16, 60 + Math.floor(i / 6) * 16]; };
  E.plotXY = plotXY;

  var zeminOn = {};
  function zemin(gunduz){
    var k = gunduz, c = zeminOn[k];
    if (c) return c;
    c = C.tuval(W, H); var x = c.getContext('2d');
    var f = function(a, b, w, h, r){ x.fillStyle = r; x.fillRect(a, b, w, h); };
    var gok = {sabah: ['#ffd9ec', '#ffeedd'], gun: ['#a8dcff', '#d9f1ff'], aksam: ['#ff9a76', '#ffd29a'], gece: ['#2b2463', '#4a3f8f']}[gunduz];
    f(0, 0, W, 18, gok[0]); f(0, 18, W, 16, gok[1]);
    f(0, 30, W, H - 30, '#8fd47a');
    for (var i = 0; i < 260; i++) { var a = (i * 53) % W, b = 34 + (i * 97) % (H - 36); f(a, b, 1, 2, i % 3 ? '#7cc468' : '#a5e28e'); }
    for (i = 0; i < 24; i++) { a = (i * 41 + 7) % W; b = 34 + (i * 71) % (H - 40); f(a, b, 2, 2, ['#fff', '#ffe14d', '#ff9fcb'][i % 3]); }
    // yol ve çitler
    f(20, 46, 9, 14, '#e8d3a8'); f(20, 56, 90, 4, '#e8d3a8');
    f(0, 175, W, 3, '#e8d3a8');
    for (i = 0; i < W; i += 8) { f(i + 1, 176, 2, 7, '#c98f55'); f(i, 178, 8, 1, '#c98f55'); }
    f(0, 199, W, 2, '#c98f55');
    if (gunduz === 'gece') { for (i = 0; i < 26; i++) f((i * 37) % W, (i * 13) % 28, 1, 1, '#fff7c0'); }
    else { f(10, 4, 14, 4, '#fff'); f(14, 2, 8, 2, '#fff'); f(92, 8, 12, 3, '#fff'); f(95, 6, 6, 2, '#fff'); }
    return (zeminOn[k] = c);
  }
  function ciz(){
    var S = E.ziyaret ? E.ziyaret.s : E.S;
    if (!S || !V || !cx) return;
    var now = simdi(), saat = (Math.floor((now + 10800) / 3600)) % 24;
    var vakit = saat < 6 || saat >= 20 ? 'gece' : saat < 10 ? 'sabah' : saat < 17 ? 'gun' : 'aksam';
    var hava = M.havaGun(M.gun(now));
    cx.setTransform(BOY, 0, 0, BOY, 0, 0);
    cx.imageSmoothingEnabled = false;
    cx.drawImage(zemin(vakit), 0, 0);
    var r = function(a, b, w, h, c){ cx.fillStyle = c; cx.fillRect(a, b, w, h); };
    var ciz1 = function(c, a, b){ cx.drawImage(c, a, b); };
    ciz1(C.ev(S.ev), 2, 10);
    ciz1(C.agac(Math.min(5, Math.floor(S.bolum / 2))), 86, 8);
    if (!E.ziyaret) {
      ciz1(C.npc('nine'), 54, 40);
      if (bolumHazir() && kare % 4 < 2) { r(60, 33, 3, 5, '#ff2e4d'); r(60, 39, 3, 2, '#ff2e4d'); }
      ciz1(C.kedi(kare % 16 < 2 ? 1 : 0), 72, 42);
      if (!S.g.kedi && kare % 6 < 3) r(79, 39, 2, 2, '#ff2e6d');
    }
    // parseller
    var n = S.plot.length;
    for (var i = 0; i < 36; i++) {
      var q = plotXY(i), a = q[0], b = q[1];
      if (i >= n) {
        cx.globalAlpha = 0.35; r(a + 1, b + 1, 14, 14, '#4f8f45'); cx.globalAlpha = 1;
        if (i === n && !E.ziyaret) { r(a + 7, b + 7, 2, 7, '#8a5a2b'); r(a + 2, b + 2, 12, 7, '#e0a75a'); r(a + 7, b + 3, 2, 5, '#fff'); r(a + 5, b + 5, 6, 1, '#fff'); }
        continue;
      }
      var p = S.plot[i];
      if (p.d === 0) { r(a + 1, b + 1, 14, 14, '#6fb35c'); [[3, 9], [9, 4], [11, 11], [5, 3]].forEach(function(o, j){ r(a + o[0], b + o[1], 1, 4, '#2c8a3c'); r(a + o[0] - 1, b + o[1] + 1, 1, 2, '#2c8a3c'); r(a + o[0] + 1, b + o[1] + 1, 1, 2, '#3fae49'); }); r(a + 7, b + 12, 3, 2, '#aab2c5'); continue; }
      var islak = p.d === 3 && (i < S.fiskiye || hava === 'yagmur' || p.u > now);
      r(a, b, 16, 16, '#7a4a2a'); r(a + 1, b + 1, 14, 14, p.d === 1 ? '#c99a63' : (islak ? '#8a5530' : '#b07a48'));
      if (p.d === 1) { r(a + 4, b + 5, 2, 1, '#a87c4c'); r(a + 10, b + 10, 2, 1, '#a87c4c'); r(a + 9, b + 3, 1, 1, '#e0b884'); continue; }
      for (var y = 3; y < 15; y += 4) r(a + 1, b + y, 14, 1, islak ? '#6e4022' : '#94613a');
      if (i < S.fiskiye) { r(a + 1, b + 1, 3, 3, '#3db8ff'); r(a + 2, b + 2, 1, 1, '#fff'); }
      if (p.d === 2) continue;
      var g = M.gerek(S, p.e), il = M.ilerleme(S, i, now), hazir = il >= g;
      var zip = hazir && (kare + i) % 8 < 2 ? -1 : 0;
      ciz1(C.ekin(p.e, hazir ? 2 : (il > g * 0.4 ? 1 : 0)), a, b - 1 + zip);
      if (p.g) r(a + 13, b + 1, 2, 2, '#7ddc5a');
      if (hazir) { if ((kare + i * 3) % 10 < 3) { r(a + 12, b + 1, 1, 3, '#fff'); r(a + 11, b + 2, 3, 1, '#fff'); } }
      else {
        r(a + 2, b + 13, 12, 2, '#3b2450'); r(a + 2, b + 13, Math.max(1, Math.round(12 * il / g)), 2, islak ? '#7dff7a' : '#ffcc00');
        if (!islak && !E.ziyaret) { var yy = kare % 6 < 3 ? 0 : 1; r(a + 11, b + 1 + yy, 2, 2, '#3db8ff'); r(a + 10, b + 3 + yy, 4, 3, '#3db8ff'); r(a + 11, b + 3 + yy, 1, 1, '#fff'); }
      }
    }
    // süsler
    for (i = 0; i < 24; i++) {
      var sl = SLOT[i];
      if (S.sus[i]) ciz1(C.sus(S.sus[i]), sl[0], sl[1]);
      else if (E.susKoy && !E.ziyaret) { cx.globalAlpha = 0.7; r(sl[0] + 6, sl[1] + 4, 3, 9, '#fff'); r(sl[0] + 3, sl[1] + 7, 9, 3, '#fff'); cx.globalAlpha = 1; }
    }
    // hayvanlar
    HID.forEach(function(id, j){
      var l = S.hayvan[id] || [], h = V.hayvan[id], x0 = HAY[j][0];
      if (!l.length) { cx.globalAlpha = 0.3; ciz1(C.hayvan(id, 0), x0 + 8, 181); cx.globalAlpha = 1; return; }
      var hazir = false, ac = false;
      l.forEach(function(t, k){
        ciz1(C.hayvan(id, (Math.floor(kare / 3) + k + j) % 5 === 0 ? 1 : 0), x0 + (l.length === 1 ? 8 : k * (16 / (l.length - 1))), 181 + (k % 2) * 2);
        if (!t) ac = true; else if (now - t >= h.sure) hazir = true;
      });
      if (!E.ziyaret) {
        if (hazir) { r(x0 + 10, 165 + 12, 12, 9, '#fff'); cx.drawImage(C.esya(h.urun), x0 + 12, 177, 8, 8); }
        else if (ac && kare % 8 < 5) { r(x0 + 14, 178, 3, 4, '#ff2e4d'); r(x0 + 14, 183, 3, 2, '#ff2e4d'); }
      }
    });
    // atölyeler
    AID.forEach(function(id, j){
      var o = IST[j], s = S.ist[id];
      if (!s) { cx.globalAlpha = 0.25; ciz1(C.atolye(id, 0), o[0] + 2, o[1] + 3); cx.globalAlpha = 1; return; }
      var calisiyor = !!s.t, bitti = calisiyor && now - s.t >= V.tarif[s.r].sure;
      ciz1(C.atolye(id, calisiyor && !bitti ? kare % 4 < 2 ? 1 : 0 : 0), o[0] + 2, o[1] + 3);
      if (bitti && !E.ziyaret) { r(o[0] + 10, o[1] - 2 + (kare % 6 < 3 ? 0 : 1), 11, 11, '#fff'); cx.drawImage(C.esya(s.r), o[0] + 11, o[1] - 1 + (kare % 6 < 3 ? 0 : 1), 9, 9); }
      else if (calisiyor) { r(o[0] + 2, o[1] + 20, 16, 2, '#3b2450'); r(o[0] + 2, o[1] + 20, Math.round(16 * (now - s.t) / V.tarif[s.r].sure), 2, '#7dff7a'); }
    });
    if (hava === 'yagmur') for (i = 0; i < 40; i++) r((i * 29 + kare * 3) % W, (i * 47 + kare * 17) % H, 1, 4, '#7fb8ff');
    else if (hava === 'ruzgar') for (i = 0; i < 6; i++) r((i * 29 + kare * 9) % (W + 20) - 10, (i * 37 + 20) % H, 5, 1, '#fff');
    if (vakit === 'gece') { cx.globalAlpha = 0.22; r(0, 34, W, H - 34, '#1a1650'); cx.globalAlpha = 1; for (i = 0; i < 5; i++) if ((kare + i * 7) % 12 < 7) r((i * 31 + 9 + Math.floor(kare / 4) % 6) % W, 50 + (i * 43) % 150, 1, 1, '#fff7a8'); }
    if (kelebek && !E.ziyaret) ciz1(C.kelebek(kare % 2), Math.round(kelebek.x), Math.round(kelebek.y));
  }
  function tik(){
    if (!E.S) return;
    kare++;
    var now = simdi();
    if (kelebek) {
      kelebek.x += kelebek.hx; kelebek.y += Math.sin(kare / 2) * 3;
      if (kelebek.x < -16 || kelebek.x > W) kelebek = null;
    } else if (!E.ziyaret && Math.random() < 0.006 && now - (E.S.g.kt || 0) > 70 && (E.S.g.kelebek || 0) < 20) {
      var sol = Math.random() < 0.5;
      kelebek = {x: sol ? -12 : W - 4, y: 60 + Math.random() * 90, hx: sol ? 2.2 : -2.2};
    }
    if (kare % 5 === 0) {
      var g = E.S.g.gun;
      if (M.gun(now) !== g) { M.hazirla(E.S, now); tazele(); }
      else { M.hazirla(E.S, now); alt(); if (E.panelCanli) E.panelCanli(); }
    }
    ciz();
  }

  /* ---------- efektler ---------- */
  function ekranXY(x, y){ var a = tuvalEl.getBoundingClientRect(), k = kok.querySelector('.adc-bh-kabuk').getBoundingClientRect(); return [a.left - k.left + x * a.width / W, a.top - k.top + y * a.height / H]; }
  var ucuSay = 0;
  function ucur(x, y, html, sinif){
    if (ucuSay > 24) return;
    var q = ekranXY(x, y), d = el('div', 'adc-bh-ucan ' + (sinif || ''), html);
    d.style.left = q[0] + 'px'; d.style.top = q[1] + 'px';
    kok.querySelector('.adc-bh-kabuk').appendChild(d); ucuSay++;
    setTimeout(function(){ d.remove(); ucuSay--; }, 900);
  }
  function parcacik(x, y, resimler, n){
    var q = ekranXY(x, y), kb = kok.querySelector('.adc-bh-kabuk');
    for (var i = 0; i < n; i++) (function(i){
      var d = el('div', 'adc-bh-parca', res(resimler[i % resimler.length], 14));
      d.style.left = q[0] + 'px'; d.style.top = q[1] + 'px';
      var aci = Math.random() * 6.28, m = 30 + Math.random() * 60;
      d.style.setProperty('--x', Math.round(Math.cos(aci) * m) + 'px');
      d.style.setProperty('--y', Math.round(Math.sin(aci) * m - 30) + 'px');
      kb.appendChild(d);
      setTimeout(function(){ d.remove(); }, 800);
    })(i);
  }
  E.parcacik = parcacik;
  function paraUc(n){
    var h = kok.querySelector('[data-adc-bh="akce"]');
    if (!h) return;
    var k = kok.querySelector('.adc-bh-kabuk').getBoundingClientRect(), a = h.getBoundingClientRect(), d = el('div', 'adc-bh-ucan adc-bh-kazanc', '+' + sayi(n));
    d.style.left = (a.left - k.left + a.width / 2) + 'px'; d.style.top = (a.bottom - k.top + 4) + 'px';
    kok.querySelector('.adc-bh-kabuk').appendChild(d);
    setTimeout(function(){ d.remove(); }, 900);
  }
  var bildirZaman = null;
  function bildir(y, ms){
    var d = kok.querySelector('.adc-bh-ipucu');
    d.textContent = y; d.classList.add('adc-bh-acik');
    clearTimeout(bildirZaman); bildirZaman = setTimeout(function(){ d.classList.remove('adc-bh-acik'); }, ms || 2000);
  }
  E.bildir = bildir;
  function kutla(baslik, satirlar, ikon){
    SES.buyuk();
    var k = el('div', 'adc-bh-kutla', '<div>' + (ikon ? res(ikon, 64) : '') + '<h3>' + kac(baslik) + '</h3>' + satirlar.map(function(s){ return '<p>' + s + '</p>'; }).join('') + '<button type="button">Harika!</button></div>');
    var renk = ['#ff2bd6', '#ffcc00', '#2bd97a', '#00c8ff', '#a64dff'];
    for (var i = 0; i < 36; i++) { var p = el('i'); p.style.left = (i * 2.8) + '%'; p.style.background = renk[i % 5]; p.style.animationDelay = (i % 9) * 0.07 + 's'; k.appendChild(p); }
    k.querySelector('button').onclick = function(){ k.remove(); };
    kok.querySelector('.adc-bh-kabuk').appendChild(k);
  }
  E.kutla = kutla;
  function seviyeKutla(eski, yeni){
    var acilan = [];
    for (var id in V.ekin) if (V.ekin[id].sev > eski && V.ekin[id].sev <= yeni) acilan.push(res(C.ekin(id, 2), 28) + ' Yeni tohum: <b>' + V.ekin[id].ad + '</b>');
    for (id in V.hayvan) if (V.hayvan[id].sev > eski && V.hayvan[id].sev <= yeni) acilan.push(res(C.hayvan(id, 0), 28) + ' Yeni hayvan: <b>' + V.hayvan[id].ad + '</b>');
    for (id in V.atolye) if (V.atolye[id].sev > eski && V.atolye[id].sev <= yeni) acilan.push(res(C.atolye(id, 0), 28) + ' Kurulabilir: <b>' + V.atolye[id].ad + '</b>');
    acilan.push(res(C.simge('cig'), 22) + ' +' + 2 * (yeni - eski) + ' çiğ damlası');
    kutla('SEVİYE ' + yeni + '!', acilan);
  }
  function hosgeldin(){
    var S = E.S, now = simdi(), hazir = 0, susuz = 0, i;
    if (!E.D.s || E.D.ilk) {
      kutla('Bahçem', ['Eski bir bahçe seni bekliyor.', '<b>Otlara dokun</b> temizle, <b>toprağı sür</b>, <b>tohum ek</b>, <b>sula</b>, <b>hasat et</b>.', 'Parmağını parsellerin üstünde <b>kaydırarak</b> hepsini tek seferde yapabilirsin.', E.D.uid ? 'Sağ üstteki Nine Sümbül sana yol gösterecek: <b>Görev</b> düğmesi.' : '<b>Misafirsin:</b> bahçen kaydedilmez. Kaydetmek için giriş yap.'], C.npc('nine'));
      return;
    }
    for (i = 0; i < S.plot.length; i++) if (S.plot[i].d === 3) { if (M.ilerleme(S, i, now) >= M.gerek(S, S.plot[i].e)) hazir++; else if (i >= S.fiskiye && S.plot[i].u <= now) susuz++; }
    var urun = 0;
    for (var id in S.hayvan) S.hayvan[id].forEach(function(t){ if (t && now - t >= V.hayvan[id].sure) urun++; });
    for (id in S.ist) if (S.ist[id].t && now - S.ist[id].t >= V.tarif[S.ist[id].r].sure) urun++;
    var y = [];
    if (hazir) y.push('<b>' + hazir + '</b> parsel hasada hazır');
    if (susuz) y.push('<b>' + susuz + '</b> parsel su bekliyor');
    if (urun) y.push('<b>' + urun + '</b> ürün toplanmayı bekliyor');
    var hava = M.havaGun(M.gun(now));
    if (hava === 'yagmur') y.push('Bugün yağmurlu: sulamaya gerek yok!');
    y.push('Haftanın gözdesi: <b>' + V.ekin[M.gozde(now)].ad + '</b> (+%50 satış)');
    if (!S.g.gelen) y.push('Günlük armağanın <b>Görev</b> sayfasında.');
    bildir('', 1);
    kutla('Hoş geldin!', y, C.kedi(0));
  }

  /* ---------- dokunma ---------- */
  var basili = null;
  function nokta(o){ var a = tuvalEl.getBoundingClientRect(); return [(o.clientX - a.left) * W / a.width, (o.clientY - a.top) * H / a.height]; }
  function icinde(q, x, y, w, h){ return q[0] >= x && q[0] < x + w && q[1] >= y && q[1] < y + h; }
  function parselde(q){ if (!icinde(q, 16, 60, 96, 96)) return -1; return Math.floor((q[1] - 60) / 16) * 6 + Math.floor((q[0] - 16) / 16); }
  function eylem(i){
    var S = E.S, p = S.plot[i];
    if (!p) return null;
    if (E.mod === 'gubre') return p.d === 3 && !p.g ? 'gubre' : null;
    if (p.d === 0) return 'temizle';
    if (p.d === 1) return 'sur';
    if (p.d === 2) return 'ek';
    var now = simdi();
    if (M.ilerleme(S, i, now) >= M.gerek(S, p.e)) return 'hasat';
    if (i >= S.fiskiye && M.havaGun(M.gun(now)) !== 'yagmur' && p.u - now <= M.suSure(S, p.e) / 2) return 'sula';
    return 'bak';
  }
  function parselYap(i, tur){
    if (basili.gidilen[i] || eylem(i) !== tur) return;
    basili.gidilen[i] = 1;
    var S = E.S, p = S.plot[i], q = plotXY(i), x = q[0] + 8, y = q[1] + 4, now = simdi();
    if (tur === 'bak') { E.panel('parsel', i); return; }
    var ekinId = p.e, oncekiEnv = Object.assign({}, S.env), oncekiAkce = S.akce, oncekiAltin = S.n.altin || 0;
    var a = tur === 'ek' ? ['ek', i, E.tohum] : [tur, i];
    if (!yap(a)) {
      if (tur === 'ek' && !basili.uyardi) { basili.uyardi = 1; SES.olmaz(); bildir(V.ekin[E.tohum].tohum > S.akce ? 'Tohum için akçe yetmiyor. Daha ucuz tohum seç ya da ambardan sat.' : 'Bu tohum ekilemiyor.', 2500); }
      if (tur === 'hasat' && !basili.uyardi) { basili.uyardi = 1; SES.olmaz(); bildir('Ambar dolu! Ürün sat ya da ambarı büyüt.', 2500); }
      return;
    }
    if (tur === 'hasat') {
      var t = Date.now();
      kombo = t - komboZaman < 1400 ? kombo + 1 : 1; komboZaman = t;
      SES.hasat(kombo);
      var adet = (S.env[ekinId] || 0) - (oncekiEnv[ekinId] || 0);
      ucur(x, y, '+' + adet + ' ' + res(C.ekin(ekinId, 2), 22));
      parcacik(x, y, [C.ekin(ekinId, 2)], 4);
      if ((S.n.altin || 0) > oncekiAltin) { SES.buyuk(); parcacik(x, y, [C.simge('akce')], 16); ucur(x, y - 10, 'ALTIN ÜRÜN! +' + sayi(S.akce - oncekiAkce), 'adc-bh-altin'); paraUc(S.akce - oncekiAkce); }
      if (kombo >= 3) komboYaz(kombo);
      if (navigator.vibrate) navigator.vibrate(8);
    } else {
      SES[tur === 'gubre' ? 'ek' : tur]();
      if (tur === 'temizle') { var m = (S.env.odun || 0) > (oncekiEnv.odun || 0) ? 'odun' : 'tas'; ucur(x, y, '+' + ((S.env[m] || 0) - (oncekiEnv[m] || 0)) + ' ' + res(C.esya(m), 20)); }
      else if (tur === 'sula') parcacik(x, y, [C.simge('cig')], 3);
      else if (tur === 'ek') ucur(x, y, '-' + (oncekiAkce - S.akce), 'adc-bh-eksi');
    }
  }
  function komboYaz(n){
    var k = kok.querySelector('.adc-bh-kombo');
    if (!k) { k = el('div', 'adc-bh-kombo'); kok.querySelector('.adc-bh-sahne').appendChild(k); }
    k.textContent = 'x' + n + (n >= 30 ? ' EFSANE!' : n >= 18 ? ' MUHTEŞEM!' : n >= 10 ? ' HARİKA!' : n >= 5 ? ' SÜPER!' : '');
    k.classList.remove('adc-bh-pat'); void k.offsetWidth; k.classList.add('adc-bh-pat');
  }
  function bas(o){
    if (!E.S) return;
    o.preventDefault();
    if (E.ziyaret) return;
    var q = nokta(o), S = E.S, i;
    if (kelebek && icinde(q, kelebek.x - 4, kelebek.y - 4, 24, 24)) {
      var once = S.akce;
      if (yap(['kelebek'])) { SES.para(); parcacik(kelebek.x + 8, kelebek.y + 8, [C.simge('akce')], 10); paraUc(S.akce - once); }
      kelebek = null; tazele(); return;
    }
    i = parselde(q);
    if (i >= 0) {
      if (i < S.plot.length) {
        var tur = eylem(i);
        if (!tur) return;
        basili = {tur: tur, gidilen: {}, id: o.pointerId};
        try { tuvalEl.setPointerCapture(o.pointerId); } catch(e) {}
        parselYap(i, tur); ust(); alt(); ciz();
      } else if (i === S.plot.length) E.panel('parselal');
      else bildir('Parseller sırayla açılır: tabelalı olana dokun.');
      return;
    }
    for (i = 0; i < 24; i++) if (icinde(q, SLOT[i][0], SLOT[i][1], 16, 16) && (S.sus[i] || E.susKoy || Object.keys(S.depo).length)) { E.panel('slot', i); return; }
    if (icinde(q, 52, 36, 18, 22)) { E.panel('npc', 'nine'); return; }
    if (icinde(q, 71, 40, 19, 20)) {
      var k0 = S.akce;
      if (yap(['kedi'])) { SES.para(); parcacik(80, 46, [C.simge('kalp')], 10); paraUc(S.akce - k0); bildir('Mırmır mırladı. Ağzında ' + (S.akce - k0) + ' akçe getirmiş!', 2500); tazele(); }
      else { bip(420, 0.25, 'sine', 0.05); bildir('Mırmır uyukluyor. Yarın yine sev.'); }
      return;
    }
    if (icinde(q, 2, 10, 48, 46)) { E.panel('ev'); return; }
    if (icinde(q, 86, 6, 42, 52)) { E.panel('agac'); return; }
    for (i = 0; i < 4; i++) if (icinde(q, HAY[i][0], HAY[i][1], HAY[i][2], HAY[i][3])) { E.panel('hayvan', HID[i]); return; }
    for (i = 0; i < 5; i++) if (icinde(q, IST[i][0] - 2, IST[i][1] - 2, 24, 24)) { E.panel('atolye', AID[i]); return; }
  }
  function surukle(o){
    if (!basili || o.pointerId !== basili.id || basili.tur === 'bak') return;
    var olaylar = o.getCoalescedEvents ? o.getCoalescedEvents() : [o];
    if (!olaylar.length) olaylar = [o];
    var degisti = false;
    olaylar.forEach(function(e){ var i = parselde(nokta(e)); if (i >= 0 && i < E.S.plot.length && !basili.gidilen[i]) { parselYap(i, basili.tur); degisti = true; } });
    if (degisti) { ust(); alt(); ciz(); }
  }
  function birak(){ if (basili) { basili = null; if (E.panelTazele) E.panelTazele(); } }

  E.paraUc = paraUc;
  E.tohumSec = function(id){ E.tohum = id; E.mod = 'el'; try { localStorage.setItem('adc_bh_tohum', id); } catch(e) {} alt(); };
  BH.ac = E.ac;
})();
