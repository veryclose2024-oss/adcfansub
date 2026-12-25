<?php

/**
 * Bahçem - ekran 2 (2026-12-25)
 * Paneller: tohum, parsel, ambar, sipariş, görev. (ekran 4 ile birlikte çalışır)
 * Oyun kodu parçası; gelistirme/bahcem/build.py üretir, elle değiştirme. Gerekir: Bahçem çekirdeği.
 */
add_filter( 'adc_bh_js', function( $p ) {
    $p[40] = <<<'ADCJS'
/* BAHÇEM ekranı 2: paneller (tohum, ambar, sipariş, görev, köy, atölye, hayvan, süs, ev, sıralama, ziyaret). */
(function(){
  var BH = window.BH, C = BH.C, E = BH.E, U = BH.ui;
  var el = U.el, kac = U.kac, res = U.res, sayi = U.sayi, sure = U.sure, simdi = U.simdi;
  var panel = null; // {ad, arg, sekme}
  var soz = {};

  function V(){ return BH.V; }
  function M(){ return BH.M; }
  function S(){ return E.S; }
  function ad(id){ return (V().ekin[id] || V().urun[id]).ad; }
  function ikon(id, px){ return res(C.esya(id), px || 28); }
  function akce(n){ return res(C.simge('akce'), 16) + ' ' + sayi(n); }
  function cig(n){ return res(C.simge('cig'), 16) + ' ' + n; }
  function girdi(g){ return Object.keys(g).map(function(k){ var v = S().env[k] || 0; return '<span class="adc-bh-gr' + (v >= g[k] ? '' : ' adc-bh-yok') + '">' + ikon(k, 20) + ' ' + v + '/' + g[k] + ' ' + kac(ad(k)) + '</span>'; }).join(''); }

  /* düğmeler data-is ile; data-a JSON hamle */
  function dg(yazi, hamle, sinif, kapali){ return '<button type="button" class="adc-bh-dg ' + (sinif || '') + '" data-a=\'' + JSON.stringify(hamle) + '\'' + (kapali ? ' disabled' : '') + '>' + yazi + '</button>'; }
  function git(yazi, ad_, arg, sinif){ return '<button type="button" class="adc-bh-dg ' + (sinif || '') + '" data-git="' + ad_ + '"' + (arg != null ? ' data-arg="' + arg + '"' : '') + '>' + yazi + '</button>'; }
  function kart(ik, baslik, alt, sag, sinif){ return '<div class="adc-bh-kart ' + (sinif || '') + '"><div class="adc-bh-kik">' + ik + '</div><div class="adc-bh-kor"><b>' + baslik + '</b>' + (alt ? '<small>' + alt + '</small>' : '') + '</div>' + (sag ? '<div class="adc-bh-ksag">' + sag + '</div>' : '') + '</div>'; }
  function cubuk(v, m){ return '<span class="adc-bh-bar"><i style="width:' + Math.min(100, Math.round(100 * v / m)) + '%"></i></span>'; }
  function sekmeler(l, sec){ return '<div class="adc-bh-sekme">' + l.map(function(x){ return '<button type="button" data-sekme="' + x[0] + '"' + (x[0] === sec ? ' class="adc-bh-secili"' : '') + '>' + x[1] + '</button>'; }).join('') + '</div>'; }

  var SAYFA = {
    tohum: function(){
      var s = S(), l = M().sev(s.xp), goz = M().gozde(simdi()), h = '';
      Object.keys(V().ekin).forEach(function(id){
        var e = V().ekin[id], u = s.usta[id] || 0, kilit = e.sev > l;
        var yildiz = (u >= 25 ? '★' : '☆') + (u >= 100 ? '★' : '☆') + (u >= 400 ? '★' : '☆');
        h += kart(res(C.ekin(id, 2), 32), kac(e.ad) + ' <em class="adc-bh-yildiz">' + yildiz + '</em>' + (id === goz ? ' <em class="adc-bh-goz">GÖZDE +%50</em>' : ''),
          kilit ? 'Seviye ' + e.sev + ' olunca açılır' : sure(M().gerek(s, id)) + ' · satış ' + e.deger + ' · XP ' + e.xp + ' · ' + u + ' hasat',
          kilit ? res(C.simge('kilit'), 24) : '<button type="button" class="adc-bh-dg' + (E.tohum === id ? ' adc-bh-secili' : '') + '" data-tohum="' + id + '">' + akce(e.tohum) + '</button>', kilit ? 'adc-bh-kilitli' : '');
      });
      return ['Tohum Dükkânı', '<p class="adc-bh-soz">' + res(C.npc('fikri'), 32) + ' <span>Ustalık: 25 hasatta +%10 satış, 100 hasatta daha hızlı büyür, 400 hasatta altın şansı iki kat.</span></p>' + h];
    },
    parsel: function(i){
      var s = S(), p = s.plot[i];
      if (!p || p.d !== 3) return null;
      var g = M().gerek(s, p.e), il = M().ilerleme(s, i, simdi()), kalan = g - il, sulu = i < s.fiskiye || p.u > simdi() || M().havaGun(M().gun(simdi())) === 'yagmur';
      if (kalan <= 0) return null;
      return [V().ekin[p.e].ad, '<div class="adc-bh-orta">' + res(C.ekin(p.e, 1), 64) + '<p><b>' + sure(kalan) + '</b> kaldı' + (sulu ? ' (sulu, büyüyor)' : ' (susuz, bekliyor)') + '</p>' + cubuk(il, g)
        + (i < s.fiskiye ? '<p>Fıskiye suluyor.</p>' : (sulu && p.u > simdi() ? '<p><small>Su ' + sure(p.u - simdi()) + ' daha yeter.</small></p>' : ''))
        + '<p>' + dg('Hemen büyüt: ' + cig(M().kalanCig(kalan)), ['hiz', 'p', i], '', s.cig < M().kalanCig(kalan)) + ' ' + (p.g ? '<span class="adc-bh-etk">gübreli (+1 ürün)</span>' : dg(ikon('gubre', 18) + ' Gübrele', ['gubre', i], '', !s.env.gubre)) + '</p></div>'];
    },
    parselal: function(){
      var s = S(), n = s.plot.length - 6;
      if (n >= 30) return ['Parsel', '<p>Bahçen tam boyda: 36 parsel!</p>'];
      return ['Yeni Parsel', '<div class="adc-bh-orta">' + res(C.sus('tasyol'), 48) + '<p>Bir parsel daha aç. Şu an <b>' + s.plot.length + '/36</b>.</p>' + dg('Aç: ' + akce(V().parsel[n]), ['parsel'], 'adc-bh-buyuk', s.akce < V().parsel[n]) + '</div>'];
    },
    ambar: function(){
      var s = S(), h = '', top = 0, now = simdi(), idler = Object.keys(s.env).sort(function(a, b){ return M().deger(a) - M().deger(b); });
      h += '<p>Ambar: <b>' + M().dolu(s) + ' / ' + M().kap(s) + '</b>' + cubuk(M().dolu(s), M().kap(s)) + '</p>';
      if (!idler.length) h += '<p class="adc-bh-bosyazi">Ambar boş. Hadi hasada!</p>';
      idler.forEach(function(id){
        var q = s.env[id], birim = Math.floor(M().deger(id) * M().carpan(s, id, now) / 100), mal = V().urun[id] && V().urun[id].malzeme;
        if (!mal) top += Math.floor(M().deger(id) * q * M().carpan(s, id, now) / 100);
        h += kart(ikon(id, 32), kac(ad(id)) + ' <em>×' + q + '</em>', mal ? (id === 'gubre' ? 'Ekine at: +1 ürün' : 'Yapı malzemesi') : 'tanesi ' + birim + ' akçe' + (id === M().gozde(now) ? ' · gözde!' : ''),
          (mal ? '' : dg('1 sat', ['sat', id, 1], 'adc-bh-acik') + dg('Hepsi ' + akce(Math.floor(M().deger(id) * q * M().carpan(s, id, now) / 100)), ['sat', id, q])));
      });
      if (top) h += '<p class="adc-bh-orta"><button type="button" class="adc-bh-dg adc-bh-buyuk" data-hepsi="1">Her şeyi sat: ' + akce(top) + '</button><br><small>Sipariş ve atölye için malzeme lazımsa tek tek sat.</small></p>';
      return ['Ambar', h];
    },
    siparis: function(){
      var s = S(), h = '<p class="adc-bh-soz">' + res(C.npc('pitir'), 32) + ' <span>Siparişler pazardan çok daha iyi öder.</span></p>', now = simdi();
      s.sip.forEach(function(p, i){
        if (p.bekle) { h += '<div class="adc-bh-sip adc-bh-kilitli"><b>Yeni sipariş yolda…</b><small>' + sure(p.bekle - now) + '</small></div>'; return; }
        var olur = M().yeterli(s, p.ist), odul = Math.floor(p.akce * (100 + Math.min(25, Math.floor(M().guzel(s) / 40))) / 100);
        h += '<div class="adc-bh-sip' + (olur ? ' adc-bh-olur' : '') + '"><b>' + kac(V().musteri[p.kim]) + '</b><div class="adc-bh-grler">' + girdi(p.ist) + '</div><div class="adc-bh-odul">' + akce(odul) + ' &nbsp; XP ' + p.xp + (p.cig ? ' &nbsp; ' + cig(p.cig) : '') + '</div><div>' + dg('Teslim et', ['teslim', i], '', !olur) + dg('Geç', ['gec', i], 'adc-bh-acik') + '</div></div>';
      });
      return ['Siparişler', h];
    },
    gorev: function(a, sek){
      var s = S(), h = sekmeler([['bugun', 'Bugün'], ['hikaye', 'Hikâye'], ['basar', 'Başarım']], sek = sek || (E.bolumHazir() ? 'hikaye' : 'bugun')), now = simdi();
      if (sek === 'bugun') {
        var odul = ['akçe', '3 gübre', '2 çiğ', 'odun + taş', 'bol akçe', '5 gübre', '8 çiğ'];
        h += '<div class="adc-bh-gunluk">' + odul.map(function(o, i){ var su = s.gunsay % 7, alindi = i < su || (s.g.gelen && su === 0); return '<span class="' + (alindi ? 'adc-bh-alindi' : i === su && !s.g.gelen ? 'adc-bh-simdi' : '') + '"><b>' + (i + 1) + '</b>' + o + '</span>'; }).join('') + '</div>';
        h += '<p class="adc-bh-orta">' + (s.g.gelen ? '<small>Bugünkü armağanı aldın. Gün kaçırmak sırayı bozmaz.</small>' : dg('Günlük armağanı al', ['gunluk'], 'adc-bh-buyuk')) + '</p>';
        M().gorevler(s, now).forEach(function(g, i){
          var v = Math.min(g.hedef, s.g.c[g.k] || 0), al = s.g.al['g' + i];
          h += kart(res(C.npc('kemal'), 32), g.hedef + ' ' + kac(g.ad), cubuk(v, g.hedef) + ' ' + v + '/' + g.hedef, al ? '<span class="adc-bh-etk">✓ alındı</span>' : dg('Al', ['gorev', i], '', v < g.hedef));
        });
        h += '<p><small>Üç görevi de bitirirsen +3 çiğ ve site XP\'si.</small></p>';
      } else if (sek === 'hikaye') {
        var b = V().bolum[s.bolum];
        if (!b) h += '<div class="adc-bh-orta">' + res(C.agac(5), 80) + '<p><b>Dilek Ağacı açtı!</b></p><p>Bahçen köyün en güzel bahçesi. Şimdi sıralamada zirveyi koru, ustalıkları tamamla, köylülerle dost ol.</p></div>';
        else {
          h += '<p class="adc-bh-soz">' + res(C.npc('nine'), 32) + ' <span>' + kac(b.soz) + '</span></p><h4>Bölüm ' + (s.bolum + 1) + '/' + V().bolum.length + ': ' + kac(b.ad) + '</h4>';
          b.hedef.forEach(function(x){ var v = Math.min(x[2], M().hedef(s, x)); h += '<div class="adc-bh-hdf' + (v >= x[2] ? ' adc-bh-tamam' : '') + '">' + (v >= x[2] ? '✓' : '□') + ' ' + x[2] + ' ' + kac(x[3]) + ' <small>' + v + '/' + x[2] + '</small>' + cubuk(v, x[2]) + '</div>'; });
          h += '<p class="adc-bh-orta">Ödül: ' + akce(b.akce) + ' ' + cig(b.cig) + '<br>' + dg('Bölümü tamamla', ['bolum'], 'adc-bh-buyuk', !E.bolumHazir()) + '</p>';
        }
      } else {
        Object.keys(V().basar).forEach(function(k){
          var b = V().basar[k], kd = s.basar[k] || 0, v = s.n[k] || 0, hedef = b[Math.min(kd, 2)];
          h += kart(res(C.simge('kupa'), 28), kac(b[3]) + ' <em class="adc-bh-yildiz">' + '★★★'.slice(0, kd) + '☆☆☆'.slice(kd) + '</em>', cubuk(v, hedef) + ' ' + sayi(v) + '/' + sayi(hedef),
            kd >= 3 ? '<span class="adc-bh-etk">tamam</span>' : dg(cig(V().basar_cig[kd]), ['basar', k], '', v < hedef));
        });
      }
      return ['Görevler', h];
    },
    koy: function(){
      var s = S(), h = '', gunNo = (M().gun(simdi()) + 4) % 7;
      Object.keys(V().npc).forEach(function(id){
        var n = V().npc[id], kalp = Math.min(5, Math.floor((s.dost[id] || 0) / 30));
        h += kart(res(C.npc(id), 36), kac(n.ad), kac(n.is) + ' · <span class="adc-bh-kalpler">' + '♥♥♥♥♥'.slice(0, kalp) + '♡♡♡♡♡'.slice(kalp) + '</span>', git('Uğra', 'npc', id));
      });
      h += kart(res(C.npc('mirza'), 36), 'Gezgin Mirza', gunNo === 0 || gunNo === 6 ? 'Hafta sonu tezgâhı açık!' : 'Sadece hafta sonu uğrar', git('Bak', 'mirza', null, gunNo === 0 || gunNo === 6 ? '' : 'adc-bh-acik'));
      h += kart(res(C.simge('kitap'), 28), 'Nasıl oynanır?', '', git('Oku', 'yardim', null, 'adc-bh-acik'));
      return ['Köy', h];
    },
ADCJS;
    return $p;
} );
