<?php

/**
 * Bahçem - ekran 4 (2026-12-25)
 * Paneller: köy, atölye, hayvan, süs, sıralama. (ekran 2 ile birlikte çalışır)
 * Oyun kodu parçası; gelistirme/bahcem/build.py üretir, elle değiştirme. Gerekir: Bahçem çekirdeği.
 */
add_filter( 'adc_bh_js', function( $p ) {
    $p[41] = <<<'ADCJS'
    npc: function(id, sek){
      var s = S(), n = V().npc[id], p = s.dost[id] || 0, kalp = Math.min(5, Math.floor(p / 30));
      if (!soz[id]) soz[id] = n.soz[Math.floor(Math.random() * n.soz.length)];
      if (id === 'nine' && s.bolum < V().bolum.length && E.bolumHazir()) soz[id] = 'Aferin evladım, işlerin bitmiş! Gel ödülünü al.';
      var h = '<p class="adc-bh-soz">' + res(C.npc(id), 48) + ' <span>' + kac(soz[id]) + '</span></p>';
      h += '<p>Dostluk <span class="adc-bh-kalpler">' + '♥♥♥♥♥'.slice(0, kalp) + '♡♡♡♡♡'.slice(kalp) + '</span>' + (kalp < 5 ? cubuk(p % 30, 30) : '') + '</p>';
      [[1, '150 akçe + 3 gübre'], [3, '8 çiğ damlası'], [5, V().sus['h_' + id].ad]].forEach(function(o){
        var al = s.dostal[id + o[0]];
        if (al || kalp >= o[0]) h += kart('<b>' + o[0] + '♥</b>', kac(o[1]), '', al ? '<span class="adc-bh-etk">✓</span>' : dg('Al', ['dost', id, o[0]]));
        else h += kart('<b>' + o[0] + '♥</b>', kac(o[1]), '', res(C.simge('kilit'), 20), 'adc-bh-kilitli');
      });
      var gid = {nine: [['Hikâyeye bak', 'gorev', 'hikaye']], fikri: [['Tohumlar', 'tohum']], rustem: [['Aletler ve yapılar', 'nalbur']], lale: [['Süs dükkânı', 'susler']], pitir: [['Siparişler', 'siparis']], kemal: [['Günlük görevler', 'gorev', 'bugun']]}[id];
      h += '<p class="adc-bh-orta">' + gid.map(function(g){ return git(g[0], g[1], g[2], 'adc-bh-buyuk'); }).join('') + '</p>';
      if (s.g.hediye[id]) h += '<p><small>Bugünkü hediyeni verdin.</small></p>';
      else {
        var l = Object.keys(s.env).filter(function(k){ return !(V().urun[k] && V().urun[k].malzeme) || k === 'odun'; });
        h += '<h4>Hediye ver (günde bir)</h4><p><small>Sevdikleri: ' + n.sever.map(function(k){ return kac(ad(k)); }).join(', ') + '</small></p><div class="adc-bh-izgara">'
          + (l.length ? l.map(function(k){ return dg(ikon(k, 28) + '<small>×' + s.env[k] + '</small>' + (n.sever.indexOf(k) >= 0 ? '<i>♥</i>' : ''), ['hediye', id, k], 'adc-bh-kare'); }).join('') : '<small>Ambarında verecek bir şey yok.</small>') + '</div>';
      }
      return [n.ad, h];
    },
    nalbur: function(){
      var s = S(), l = M().sev(s.xp), h = '<p class="adc-bh-soz">' + res(C.npc('rustem'), 32) + ' <span>Odun ve taşı ot temizleyerek toplarsın: ' + ikon('odun', 18) + ' ' + (s.env.odun || 0) + ' ' + ikon('tas', 18) + ' ' + (s.env.tas || 0) + '</span></p><h4>Aletler</h4>';
      Object.keys(V().alet).forEach(function(id){
        var a = V().alet[id], k = s.alet[id], son = k >= a.fiyat.length;
        h += kart(res(C.simge(id === 'sepet' ? 'ambar' : id === 'ibrik' ? 'su' : 'sandik'), 28), kac(a.ad) + ' <em>' + (k + 1) + '. seviye</em>', kac(a.bilgi) + (!son && a.sev[k] > l ? ' · Sv ' + a.sev[k] + ' gerekir' : ''),
          son ? '<span class="adc-bh-etk">en iyi</span>' : dg(akce(a.fiyat[k]), ['alet', id], '', a.sev[k] > l || s.akce < a.fiyat[k]));
      });
      var f = V().fiskiye, fy = f.taban + f.artis * s.fiskiye;
      h += '<h4>Fıskiye</h4>' + kart(res(C.simge('su'), 28), 'Fıskiye <em>' + s.fiskiye + ' parselde</em>', 'Sıradaki parseli hep sulu tutar' + (f.sev > l ? ' · Sv ' + f.sev + ' gerekir' : ''), s.fiskiye >= s.plot.length ? '<span class="adc-bh-etk">hepsi sulu</span>' : dg(akce(fy), ['fiskiye'], '', f.sev > l || s.akce < fy));
      h += '<h4>Arsa ve yapılar</h4>' + kart(res(C.sus('tasyol'), 28), 'Parsel ' + s.plot.length + '/36', '', git('Bak', 'parselal')) + kart(res(C.ev(s.ev), 36), 'Ev: ' + kac(V().ev[s.ev].ad), '', git('Bak', 'ev'));
      Object.keys(V().atolye).forEach(function(id){ h += kart(res(C.atolye(id, 0), 32), kac(V().atolye[id].ad), s.ist[id] ? 'Kurulu' : 'Sv ' + V().atolye[id].sev, git('Bak', 'atolye', id)); });
      return ['Nalbur', h];
    },
    atolye: function(id){
      var s = S(), a = V().atolye[id], st = s.ist[id], l = M().sev(s.xp), now = simdi();
      if (!st) {
        var olur = a.sev <= l && s.akce >= a.fiyat && (s.env.odun || 0) >= a.odun && (s.env.tas || 0) >= a.tas;
        var yapar = Object.keys(V().tarif).filter(function(r){ return V().tarif[r].yer === id; }).map(function(r){ return ikon(r, 22) + ' ' + kac(ad(r)); }).join(' &nbsp; ');
        return [a.ad, '<div class="adc-bh-orta">' + res(C.atolye(id, 0), 72) + '<p>Burada yapılır: ' + yapar + '</p><p>' + akce(a.fiyat) + ' &nbsp; ' + ikon('odun', 18) + ' ' + (s.env.odun || 0) + '/' + a.odun + ' &nbsp; ' + ikon('tas', 18) + ' ' + (s.env.tas || 0) + '/' + a.tas + '</p>'
          + (a.sev > l ? '<p>Seviye ' + a.sev + ' olunca kurulabilir.</p>' : '') + dg('Kur', ['kur', id], 'adc-bh-buyuk', !olur) + '</div>'];
      }
      var h = '';
      if (st.t) {
        var tr = V().tarif[st.r], kalan = tr.sure - (now - st.t);
        h += '<div class="adc-bh-orta">' + ikon(st.r, 64) + '<p><b>' + kac(ad(st.r)) + '</b> ' + (kalan > 0 ? 'hazırlanıyor: ' + sure(kalan) : 'hazır!') + '</p>' + cubuk(tr.sure - Math.max(0, kalan), tr.sure) + '<p>'
          + (kalan > 0 ? dg('Hemen bitir: ' + cig(M().kalanCig(kalan)), ['hiz', 'ist', id], '', s.cig < M().kalanCig(kalan)) : dg('Al', ['al', id], 'adc-bh-buyuk')) + '</p></div>';
      }
      Object.keys(V().tarif).forEach(function(r){
        var tr = V().tarif[r]; if (tr.yer !== id) return;
        h += kart(ikon(r, 32), kac(ad(r)) + ' <em>' + sure(tr.sure) + ' · ' + V().urun[r].deger + ' akçe</em>', '<span class="adc-bh-grler">' + girdi(tr.girdi) + '</span>', dg('Yap', ['uret', id, r], '', !!st.t || !M().yeterli(s, tr.girdi)));
      });
      return [a.ad, h];
    },
    hayvan: function(id){
      var s = S(), h_ = V().hayvan[id], l = s.hayvan[id] || [], sv = M().sev(s.xp), now = simdi();
      var h = '<p>' + res(C.hayvan(id, 0), 32) + ' Yem: ' + girdi(h_.yem) + ' → ' + ikon(h_.urun, 22) + ' ' + kac(ad(h_.urun)) + ' (' + sure(h_.sure) + ')</p>';
      var ac = 0, hazir = 0;
      l.forEach(function(t, k){
        var durum, sag;
        if (!t) { durum = 'Acıkmış'; sag = dg('Besle', ['yem', id, k], '', !M().yeterli(s, h_.yem)); ac++; }
        else if (now - t >= h_.sure) { durum = 'Ürün hazır!'; sag = dg('Topla', ['topla', id, k]); hazir++; }
        else { durum = sure(h_.sure - (now - t)) + ' sonra hazır' + cubuk(now - t, h_.sure); sag = ''; }
        h += kart(res(C.hayvan(id, 0), 32), kac(h_.ad) + ' ' + (k + 1), durum, sag);
      });
      if (l.length < h_.max) {
        var f = h_.fiyat * (1 + l.length);
        h += '<p class="adc-bh-orta">' + (h_.sev > sv ? 'Seviye ' + h_.sev + ' olunca alınabilir.' : '') + '<br>' + dg(kac(h_.ad) + ' al: ' + akce(f), ['hayvan', id], 'adc-bh-buyuk', h_.sev > sv || s.akce < f) + '</p>';
      }
      return [h_.ad, h];
    },
    ev: function(){
      var s = S(), e = V().ev[s.ev], n = V().ev[s.ev + 1];
      var h = '<div class="adc-bh-orta">' + '<img class="adc-bh-px" alt="" src="' + C.url(C.ev(s.ev)) + '" style="width:144px;height:120px"><p><b>' + kac(e.ad) + '</b> · güzellik +' + e.guzel + '</p>';
      if (n) h += '<p>Sıradaki: <b>' + kac(n.ad) + '</b> (güzellik +' + n.guzel + ')<br>' + akce(n.akce) + ' &nbsp; ' + ikon('odun', 18) + ' ' + (s.env.odun || 0) + '/' + n.odun + ' &nbsp; ' + ikon('tas', 18) + ' ' + (s.env.tas || 0) + '/' + n.tas + '</p>'
        + dg('Evi yenile', ['ev'], 'adc-bh-buyuk', s.akce < n.akce || (s.env.odun || 0) < n.odun || (s.env.tas || 0) < n.tas);
      return ['Evin', h + '<p>Bahçenin toplam güzelliği: <b>' + M().guzel(s) + '</b> (satışlarda +%' + Math.min(25, Math.floor(M().guzel(s) / 40)) + ')</p></div>'];
    },
    agac: function(){
      var s = S(), k = Math.min(5, Math.floor(s.bolum / 2));
      var y = ['Kuru dallar. Ama ucunda minicik bir tomurcuk var...', 'Yaprak vermeye başladı.', 'Ağaç canlanıyor!', 'İlk çiçekler açtı.', 'Pembe pembe oldu, şenlik yakın.', 'Dilek Ağacı tamamen açtı. Dilek tut!'][k];
      return ['Dilek Ağacı', '<div class="adc-bh-orta"><img class="adc-bh-px" alt="" src="' + C.url(C.agac(k)) + '" style="width:120px;height:144px"><p>' + y + '</p><p>Hikâye: ' + s.bolum + '/' + V().bolum.length + '</p>' + git('Hikâyeye bak', 'gorev', 'hikaye', 'adc-bh-buyuk') + '</div>'];
    },
    susler: function(){
      var s = S(), h = '<p class="adc-bh-soz">' + res(C.npc('lale'), 32) + ' <span>Güzellik: <b>' + M().guzel(s) + '</b>. Her 40 puan satışlarına +%1 (en çok %25). Aldığın süsü bahçenin kenarındaki boşluklara koy.</span></p>';
      Object.keys(V().sus).forEach(function(id){
        var x = V().sus[id], depo = s.depo[id] || 0;
        if (x.ozel && !depo) return;
        h += kart(res(C.sus(id), 32), kac(x.ad) + (depo ? ' <em>depoda ' + depo + '</em>' : ''), 'güzellik +' + x.guzel, x.ozel ? '' : dg(x.cig ? cig(x.cig) : akce(x.akce), ['susal', id], '', x.cig ? s.cig < x.cig : s.akce < x.akce));
      });
      h += '<p class="adc-bh-orta"><button type="button" class="adc-bh-dg adc-bh-buyuk" data-yerlestir="1">Bahçeye yerleştir</button></p>';
      return ['Süs Dükkânı', h];
    },
    slot: function(i){
      var s = S(), v = s.sus[i], h = '';
      if (v) h += kart(res(C.sus(v), 40), kac(V().sus[v].ad), 'güzellik +' + V().sus[v].guzel, dg('Kaldır', ['koy', i, ''], 'adc-bh-acik'));
      var l = Object.keys(s.depo);
      h += '<h4>Depondan koy</h4><div class="adc-bh-izgara">' + (l.length ? l.map(function(id){ return dg(res(C.sus(id), 32) + '<small>×' + s.depo[id] + '</small>', ['koy', i, id], 'adc-bh-kare adc-bh-koy'); }).join('') : '<small>Depon boş.</small>') + '</div><p class="adc-bh-orta">' + git('Süs dükkânı', 'susler', null, 'adc-bh-buyuk') + '</p>';
      return ['Süs yeri', h];
    },
    mirza: function(){
      var s = S(), gunNo = (M().gun(simdi()) + 4) % 7, acik = gunNo === 0 || gunNo === 6;
      var h = '<p class="adc-bh-soz">' + res(C.npc('mirza'), 48) + ' <span>' + (acik ? 'Uzak diyarlardan geldim. Çiğ damlasıyla alışveriş yaparım.' : 'Yollardayım. Hafta sonu görüşürüz!') + '</span></p>';
      h += kart(ikon('gubre', 32), '8 gübre', '', dg(cig(4), ['tuccar', 'gubre'], '', !acik || s.cig < 4));
      h += kart(ikon('odun', 32), '10 odun + 10 taş', '', dg(cig(6), ['tuccar', 'malzeme'], '', !acik || s.cig < 6));
      h += kart(res(C.sus('kristal'), 32), kac(V().sus.kristal.ad), 'Sadece Mirza\'da · güzellik +' + V().sus.kristal.guzel, dg(cig(V().sus.kristal.cig), ['tuccar', 'kristal'], '', !acik || s.cig < V().sus.kristal.cig));
      return ['Gezgin Mirza', h];
    },
    yardim: function(){
      return ['Nasıl oynanır?', '<ul class="adc-bh-yardim">'
        + '<li><b>El</b> seçiliyken parsele dokun: ot temizler, sürer, seçili tohumu eker, sular, hasat eder. Parmağını kaydırırsan aynı işi sırayla yapar.</li>'
        + '<li>Ekin <b>sadece suluyken</b> büyür. Mavi damla görünce sula. Uzun ekinler birden fazla su ister. Ekinler <b>asla kurumaz</b>.</li>'
        + '<li>Ürünü ambardan satabilir ya da <b>siparişlere</b> verip çok daha fazla kazanırsın.</li>'
        + '<li>Akçeyle parsel, alet, fıskiye, hayvan, atölye ve süs al. Atölyeler ürünü değerli yapar.</li>'
        + '<li><b>Çiğ damlası</b>: seviye, görev, hikâye ve başarımlardan gelir. Beklemeyi kısaltır, özel süs aldırır. Parayla satılmaz.</li>'
        + '<li>Kelebeğe dokun, kedi Mırmır\'ı günde bir sev, köylülere hediye ver.</li>'
        + '<li>Sıralamada <b>başkalarının bahçesini gezip kalp</b> bırakabilirsin.</li></ul>'];
    },
    siralama: function(a, sek){
      sek = sek || 'usta';
      var h = sekmeler([['usta', 'Usta'], ['gun', 'Bugün'], ['guzel', 'En güzel'], ['kalp', 'Sevilen']], sek);
      var t = E.D.tablo;
      if (!t) return ['Sıralama', h + '<p>Yükleniyor…</p>'];
      var birim = {usta: 'XP', gun: 'akçe', guzel: 'güzellik', kalp: 'kalp'}[sek], l = t[sek] || [];
      if (!l.length) h += '<p class="adc-bh-bosyazi">Henüz kimse yok. İlk sen ol!</p>';
      else {
        var taht = [1, 0, 2].filter(function(i){ return l[i]; });
        h += '<div class="adc-bh-kursu">' + taht.map(function(i){ var x = l[i]; return '<button type="button" class="adc-bh-k' + (i + 1) + '" data-ziyaret="' + x.uid + '"><img alt="" src="' + kac(x.resim) + '"><b>' + kac(x.ad) + '</b><small>' + sayi(x.p) + ' ' + birim + '</small><span>' + (i + 1) + '</span></button>'; }).join('') + '</div>';
        l.slice(3).forEach(function(x, i){ h += kart('<img class="adc-bh-av" alt="" src="' + kac(x.resim) + '">', (i + 4) + '. ' + kac(x.ad), sayi(x.p) + ' ' + birim, '<button type="button" class="adc-bh-dg adc-bh-acik" data-ziyaret="' + x.uid + '">Gez</button>', x.ben ? 'adc-bh-ben' : ''); });
      }
      h += '<p><small>' + {usta: 'Bahçede topladığın toplam XP. İlk 3 üyeye sitede rozet verilir.', gun: 'Bugün bahçeden kazanılan akçe. Her gece sıfırlanır.', guzel: 'Ev ve süs puanı.', kalp: 'Komşuların bahçene bıraktığı kalpler.'}[sek] + ' İsme dokunup bahçesini gezebilirsin.</small></p>';
      return ['Sıralama', h];
    }
  };

  /* ---------- panel kabuğu ---------- */
  function cizPanel(){
    if (!panel) return;
    var k = E.kok.querySelector('.adc-bh-panelkok'), r = SAYFA[panel.ad](panel.arg, panel.sekme);
    if (!r) { kapat(); return; }
    var p = k.firstChild;
    if (!p) {
      k.innerHTML = '<div class="adc-bh-panel"><div class="adc-bh-pbas"><b></b><button type="button" aria-label="Kapat">✕</button></div><div class="adc-bh-pgovde"></div></div>';
      p = k.firstChild;
      p.querySelector('.adc-bh-pbas button').onclick = kapat;
      p.onclick = tikla;
    }
    p.querySelector('.adc-bh-pbas b').textContent = r[0];
    var g = p.querySelector('.adc-bh-pgovde');
    if (g._h !== r[1]) { var y = g.scrollTop; g.innerHTML = r[1]; g._h = r[1]; g.scrollTop = y; }
  }
  function ac(adi, arg){
    if (!S()) return;
    var sek = null;
    if (adi === 'gorev') { sek = arg; arg = null; }
    E.susKoy = false;
    if (!panel || panel.ad !== adi) { soz = {}; var k = E.kok.querySelector('.adc-bh-panelkok'); k.innerHTML = ''; }
    panel = {ad: adi, arg: arg, sekme: sek};
    cizPanel();
    if (adi === 'siralama') E.istek({action: 'adc_bh_tablo'}, function(d){ E.D.tablo = d; if (panel && panel.ad === 'siralama') cizPanel(); });
  }
  function kapat(){ panel = null; if (E.kok) E.kok.querySelector('.adc-bh-panelkok').innerHTML = ''; }
  function tikla(o){
    var b = o.target.closest('button');
    if (!b || b.disabled) return;
    var d = b.dataset, s = S();
    if (d.a) {
      var h = JSON.parse(d.a), once = s.akce, cigOnce = s.cig, envOnce = Object.assign({}, s.env);
      if (!E.yap(h)) { BH.ses.olmaz(); E.bildir(M().dolu(s) >= M().kap(s) ? 'Ambar dolu!' : 'Şu an olmuyor.'); return; }
      s = S();
      var op = h[0];
      if (s.akce > once) { BH.ses.para(); E.paraUc(s.akce - once); }
      else BH.ses[op === 'uret' || op === 'yem' ? 'ek' : op === 'topla' || op === 'al' ? 'para' : op === 'gec' || op === 'koy' ? 'sur' : 'para']();
      if (op === 'teslim' || op === 'gorev' || op === 'gunluk' || op === 'basar' || op === 'dost') E.parcacik(64, 100, [C.simge('akce'), C.simge('cig')], 14);
      if (op === 'gunluk') { var g = []; if (s.akce > once) g.push(akce(s.akce - once)); if (s.cig > cigOnce) g.push(cig(s.cig - cigOnce)); Object.keys(s.env).forEach(function(k){ var f = s.env[k] - (envOnce[k] || 0); if (f > 0) g.push(ikon(k, 22) + ' +' + f + ' ' + kac(ad(k))); }); E.kutla('Günlük armağan', g, C.simge('sandik')); }
      if (op === 'bolum') { var bl = V().bolum[s.bolum - 1]; E.kutla('Bölüm tamam: ' + bl.ad, [akce(bl.akce) + ' &nbsp; ' + cig(bl.cig), s.bolum >= V().bolum.length ? 'Dilek Ağacı açtı! Bahçen efsane oldu.' : 'Dilek Ağacı biraz daha uyandı.'], C.agac(Math.min(5, Math.floor(s.bolum / 2)))); }
      if (op === 'kur') { E.kutla(V().atolye[h[1]].ad + ' kuruldu!', ['Artık yeni ürünler yapabilirsin.'], C.atolye(h[1], 0)); }
      if (op === 'ev') { E.kutla(V().ev[s.ev].ad + '!', ['Evin yenilendi.'], C.sus('saksi')); }
      if (op === 'hayvan') E.bildir('Yeni dostun geldi!');
      if (op === 'hediye') { soz[h[1]] = V().npc[h[1]].sever.indexOf(h[2]) >= 0 ? 'Bunu çok severim! Sağ ol.' : 'Ne incesin, teşekkür ederim.'; E.parcacik(64, 100, [C.simge('kalp')], 12); }
      if (op === 'koy') { kapat(); return; }
      cizPanel();
    } else if (d.git) ac(d.git, d.arg === undefined ? null : (/^\d+$/.test(d.arg) ? +d.arg : d.arg));
    else if (d.sekme) { panel.sekme = d.sekme; cizPanel(); }
    else if (d.tohum) { E.tohumSec(d.tohum); kapat(); E.bildir(V().ekin[d.tohum].ad + ' seçildi. Sürülmüş toprağa dokun.'); }
    else if (d.yerlestir) { kapat(); E.susKoy = true; E.bildir('Bahçenin kenarındaki + yerlerine dokun.', 4000); E.tazele(); }
    else if (d.hepsi) {
      var top = s.akce;
      Object.keys(s.env).forEach(function(k){ if (!(V().urun[k] && V().urun[k].malzeme)) E.yap(['sat', k, S().env[k]]); });
      BH.ses.buyuk(); E.paraUc(S().akce - top); E.parcacik(64, 110, [C.simge('akce')], 22); cizPanel();
    } else if (d.ziyaret) {
      E.istek({action: 'adc_bh_ziyaret', uid: d.ziyaret}, function(z){
        z.s = M().duzelt(z.s); z.uid = +d.ziyaret; E.ziyaret = z; kapat(); E.tazele();
      }, function(){ E.bildir('Bu bahçe açılamadı.'); });
    }
  }

  E.panel = ac;
  E.panelKapat = kapat;
  E.panelTazele = function(){ cizPanel(); };
  E.panelCanli = function(){ if (panel && /^(parsel|siparis|atolye|hayvan)$/.test(panel.ad)) cizPanel(); };
})();
ADCJS;
    return $p;
} );
