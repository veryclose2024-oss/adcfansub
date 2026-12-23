<?php

/**
 * Funsub Tower - veri (2026-12-23)
 * Birimler, düşmanlar, 15 bölüm, yetenekler, atölye ve görünüm (CSS).
 * Oyun kodu parçası; gelistirme/funsub-tower/build.py üretir, elle değiştirme. Gerekir: Funsub Tower çekirdeği.
 */
add_filter( 'adc_ft_js', function( $p ) {
    $p[10] = <<<'ADCJS'
/* FUNSUB TOWER veri: birimler, düşmanlar, bölümler (mesafeler kare cinsinden; alan 9x13) */
var FT = window.FT = window.FT || {};

FT.BIRIM = {
  okcu: { ad:'Okçu', renk:'#2bd97a', fiyat:70, acilis:1, yazi:'Hızlı ok atar. Uçanları da vurur.', sev:[
      {has:9, bek:.6, menzil:2.4}, {fiyat:70, has:15, bek:.55, menzil:2.6}, {fiyat:110, has:23, bek:.5, menzil:2.8}],
    ozel:[ {ad:'Keskin Nişancı', fiyat:190, yazi:'Çok uzaktan, zırh delen dev ok.', has:120, bek:1.6, menzil:4.4, del:.7},
           {ad:'Yaylım Okçusu', fiyat:180, yazi:'Makineli gibi ok yağdırır.', has:17, bek:.18, menzil:2.8} ] },
  nobet: { ad:'Nöbetçi', renk:'#3d7bff', fiyat:80, acilis:1, yazi:'Yola 2 asker diker, düşmanı durdurur.', sev:[
      {adet:2, can:70, has:9, bek:1, menzil:2}, {fiyat:80, adet:2, can:120, has:15, bek:1, menzil:2.1}, {fiyat:120, adet:3, can:160, has:20, bek:1, menzil:2.2}],
    ozel:[ {ad:'Şövalyeler', fiyat:200, yazi:'3 zırhlı şövalye. Duvar gibi.', adet:3, can:520, has:30, bek:1, menzil:2.4, zirhli:.5},
           {ad:'Kılıç Ustaları', fiyat:200, yazi:'3 hızlı usta. Çok hasar verir.', adet:3, can:240, has:34, bek:.5, menzil:2.4} ] },
  topcu: { ad:'Topçu', renk:'#ff8a00', fiyat:100, acilis:2, yazi:'Alan hasarı. Uçanları vuramaz.', sev:[
      {has:24, bek:1.7, menzil:2.3, alan:1.0}, {fiyat:100, has:42, bek:1.65, menzil:2.45, alan:1.1}, {fiyat:150, has:68, bek:1.6, menzil:2.6, alan:1.2}],
    ozel:[ {ad:'Dev Gülle', fiyat:240, yazi:'Koca gülle, ezer ve sersemletir.', has:200, bek:2.4, menzil:2.7, alan:1.5, sers:.7},
           {ad:'Havan', fiyat:220, yazi:'Haritanın yarısına yetişir.', has:88, bek:1.5, menzil:4.6, alan:1.2} ] },
  buyucu: { ad:'Büyücü', renk:'#a64dff', fiyat:110, acilis:3, yazi:'Büyü hasarı: zırhı yok sayar.', sev:[
      {has:28, bek:1.2, menzil:2.3, buyu:1}, {fiyat:110, has:48, bek:1.15, menzil:2.45, buyu:1}, {fiyat:160, has:76, bek:1.1, menzil:2.6, buyu:1}],
    ozel:[ {ad:'Şimşek Ustası', fiyat:250, yazi:'Şimşek 4 düşmana zıplar.', has:80, bek:1.1, menzil:2.7, buyu:1, zincir:4},
           {ad:'Zırh Kıran', fiyat:240, yazi:'Dev ışın; zırhı kalıcı olarak siler.', has:260, bek:2.2, menzil:3, buyu:1, kir:1} ] },
  buz: { ad:'Buz Cadısı', renk:'#35c9ff', fiyat:90, acilis:5, yazi:'Etrafındakileri yavaşlatır.', sev:[
      {has:5, bek:1.1, menzil:1.9, yavas:.35}, {fiyat:80, has:9, bek:1.05, menzil:2.1, yavas:.45}, {fiyat:120, has:15, bek:1, menzil:2.3, yavas:.52}],
    ozel:[ {ad:'Buz Fırtınası', fiyat:210, yazi:'Arada bir herkesi dondurur.', has:26, bek:1, menzil:2.4, yavas:.55, don:1.1},
           {ad:'Kristal Küre', fiyat:200, yazi:'Yavaşlayanlar %30 fazla hasar alır.', has:22, bek:.9, menzil:3, yavas:.5, kirilgan:.3} ] },
  balyoz: { ad:'Moderatör', renk:'#ff2bd6', fiyat:130, acilis:8, yazi:'Balyozu yere vurur, sersemletir. Yakın menzil.', sev:[
      {has:42, bek:2, menzil:1.5, sers:.5}, {fiyat:110, has:74, bek:1.9, menzil:1.6, sers:.6}, {fiyat:170, has:120, bek:1.8, menzil:1.7, sers:.7}],
    ozel:[ {ad:'Ban Çekici', fiyat:260, yazi:'Canı azalan düşmanı anında banlar.', has:170, bek:1.7, menzil:1.8, sers:.7, ban:.3},
           {ad:'Deprem', fiyat:250, yazi:'Geniş alan, uzun sersemletme.', has:135, bek:2.2, menzil:2.4, sers:1.2} ] }
};
FT.SIRA = ['okcu','nobet','topcu','buyucu','buz','balyoz'];

/* can, hız (kare/sn), zirh (ok/gülle azaltır), direnc (büyü azaltır), altın, kale canı, askere vuruş, bütçe değeri */
FT.DUSMAN = {
  bot:    { ad:'Spam Botu',        can:42,  hiz:.95, altin:5,  kalp:1, vur:6,  d:1 },
  kosucu: { ad:'Tık Tuzağı',       can:30,  hiz:1.8, altin:5,  kalp:1, vur:4,  d:1.1 },
  popup:  { ad:'Reklam Penceresi', can:95,  hiz:.75, altin:10, kalp:1, vur:9,  d:2.8, zirh:.65, not:'zırhlı: büyü kullan' },
  trol:   { ad:'Trol',             can:170, hiz:.65, altin:12, kalp:2, vur:18, d:3.6 },
  hayalet:{ ad:'Spoiler Hayaleti', can:55,  hiz:1.05,altin:8,  kalp:1, vur:0,  d:2, ucar:1, not:'uçar: okçu ve büyücü' },
  virus:  { ad:'Virüs',            can:90,  hiz:.85, altin:7,  kalp:1, vur:8,  d:2.6, boluner:'mini', not:'ölünce ikiye bölünür' },
  mini:   { ad:'Mini Virüs',       can:24,  hiz:1.35,altin:1,  kalp:1, vur:3,  d:.6 },
  hacker: { ad:'Hacker',           can:140, hiz:.85, altin:13, kalp:2, vur:12, d:3.6, direnc:.75, not:'büyüye dirençli' },
  lag:    { ad:'Lag Salyangozu',   can:300, hiz:.45, altin:20, kalp:3, vur:20, d:9, zirh:.25, lag:1, not:'yanındaki birimleri yavaşlatır' },
  popkral:{ ad:'DEV POP-UP',       can:1900,hiz:.42, altin:120,kalp:10,vur:45, d:30, zirh:.4, boss:1, cagir:'popup', cagirBek:9 },
  trolkral:{ad:'TROL KRAL',        can:4200,hiz:.4,  altin:200,kalp:12,vur:90, d:50, boss:1, sustur:7 },
  dortyuzdort:{ad:'404 CANAVARI',  can:7800,hiz:.38, altin:300,kalp:20,vur:110,d:80, zirh:.25, direnc:.25, boss:1, cagir:'hayalet', cagirBek:7, atla:11 }
};

FT.DUNYA = ['Akış Vadisi', 'Spoiler Mezarlığı', '404 Çölü'];
/* yol: [sütun,satır] köşeleri; -1 ve 9 ekran dışı giriş. Son köşe kale. havuz: o bölümde gelenler */
var K = [4,11];
FT.BOLUM = [
  { ad:'İlk Nöbet', dalga:6, altin:220, havuz:['bot'], yol:[[[4,-1],[4,2],[1,2],[1,5],[7,5],[7,8],[4,8],K]] },
  { ad:'Hızlı Tıklar', dalga:7, altin:240, havuz:['bot','kosucu'], yol:[[[-1,1],[6,1],[6,4],[2,4],[2,7],[6,7],[6,10],[4,10],K]] },
  { ad:'Reklam Akını', dalga:8, altin:260, havuz:['bot','kosucu','popup'], yol:[[[7,-1],[7,3],[1,3],[1,9],[4,9],K]] },
  { ad:'Trol Köprüsü', dalga:9, altin:270, havuz:['bot','popup','trol','kosucu'], yol:[[[1,-1],[1,2],[7,2],[7,6],[1,6],[1,9],[4,9],K]] },
  { ad:'Dev Pop-up', dalga:10, altin:290, boss:'popkral', havuz:['bot','popup','kosucu','trol'], yol:[[[-1,1],[7,1],[7,4],[1,4],[1,7],[7,7],[7,9],[4,9],K]] },
  { ad:'Çifte Kapı', dalga:9, altin:300, havuz:['bot','hayalet','kosucu','trol'], yol:[[[1,-1],[1,5],[4,5],K],[[7,-1],[7,5],[4,5],K]] },
  { ad:'Virüs Bahçesi', dalga:10, altin:300, havuz:['virus','hayalet','popup','bot'], yol:[[[4,-1],[4,1],[1,1],[1,4],[7,4],[7,7],[1,7],[1,10],[4,10],K]] },
  { ad:'Gölge Sunucu', dalga:11, altin:320, havuz:['hacker','bot','virus','hayalet','popup'], yol:[[[-1,2],[2,2],[2,6],[4,6],K],[[9,4],[6,4],[6,8],[4,8],K]] },
  { ad:'Ağır Bağlantı', dalga:11, altin:340, havuz:['lag','kosucu','hacker','trol','hayalet'], yol:[[[8,-1],[8,2],[0,2],[0,6],[8,6],[8,9],[4,9],K]] },
  { ad:'Trol Kral', dalga:12, altin:450, boss:'trolkral', havuz:['bot','virus','popup','trol','hayalet','kosucu'], yol:[[[0,-1],[0,4],[3,4],[3,8],[4,8],K],[[8,-1],[8,4],[5,4],[5,8],[4,8],K]] },
  { ad:'Sarmal', dalga:12, altin:380, havuz:['popup','hacker','kosucu','lag','virus'], yol:[[[-1,0],[8,0],[8,9],[6,9],[6,2],[2,2],[2,9],[4,9],K]] },
  { ad:'Kesişen Yollar', dalga:12, altin:480, havuz:['kosucu','popup','hacker','trol','hayalet'], yol:[[[-1,1],[2,1],[2,5],[6,5],[6,9],[4,9],K],[[9,1],[6,1],[6,3],[2,3],[2,9],[4,9],K]] },
  { ad:'Spoiler Fırtınası', dalga:13, altin:420, havuz:['hayalet','virus','lag','hacker','trol'], yol:[[[7,-1],[7,2],[1,2],[1,5],[4,5],[4,7],[7,7],[7,10],[4,10],K]] },
  { ad:'Üç Cephe', dalga:13, altin:480, havuz:['kosucu','popup','trol','hacker','virus','hayalet'], yol:[[[-1,3],[2,3],[2,7],[4,7],K],[[9,3],[6,3],[6,7],[4,7],K],[[4,-1],[4,1],[7,1],[7,5],[4,5],K]] },
  { ad:'404: Son Savunma', dalga:15, altin:500, boss:'dortyuzdort', havuz:['popup','trol','hayalet','virus','hacker','lag','kosucu'], yol:[[[0,-1],[0,3],[7,3],[7,6],[1,6],[1,9],[4,9],K],[[8,-1],[8,1],[4,1],[4,3],[7,3],[7,6],[1,6],[1,9],[4,9],K]] }
];

FT.YETENEK = [
  { id:'yagmur', ad:'Altyazı Yağmuru', ikon:'💬', acilis:2, bek:38, hedef:1, yazi:'Dokunduğun yere harf yağar.' },
  { id:'filtre', ad:'Spam Filtresi', ikon:'🧊', acilis:4, bek:60, yazi:'Herkesi 3 saniye dondurur.' },
  { id:'cagri', ad:'Topluluk Çağrısı', ikon:'📣', acilis:6, bek:45, hedef:1, yazi:'3 üye yardıma koşar (15 sn).' }
];
/* Atölye: yıldızla kalıcı güçlenme (sadece bölümlerde; sıralama modları herkese eşit) */
FT.ATOLYE = [
  { id:'ok', ad:'Sivri Oklar', yazi:'Okçu hasarı +%8' },
  { id:'top', ad:'Barutlu Gülle', yazi:'Topçu alanı +%7' },
  { id:'buyu', ad:'Büyü Kitabı', yazi:'Büyücü hasarı +%8' },
  { id:'altin', ad:'Bağış Kumbarası', yazi:'Başlangıç altını +25' },
  { id:'kale', ad:'Kalın Surlar', yazi:'Kale canı +3' },
  { id:'yet', ad:'Hızlı Parmak', yazi:'Yetenek beklemesi -%10' }
];
FT.ATOLYE_FIYAT = [1, 2, 3];
FT.RUTBE = [[0,'Çaylak Nöbetçi'],[300,'Kale Muhafızı'],[1500,'Burç Bekçisi'],[5000,'Sur Komutanı'],[12000,'Funsub Koruyucusu'],[30000,'Efsane Kalkan']];
(function(){var s=document.createElement('style');s.textContent=".adc-ft{position:fixed;inset:0;z-index:99999;background:#1a1650;display:none;justify-content:center;align-items:stretch;font-family:monospace;color:#241c4a;font-size:13px;line-height:1.4}\n.adc-ft *{box-sizing:border-box}\n.adc-ft-panel{width:100%;max-width:440px;display:flex;flex-direction:column;min-height:0;background:#f1edff;position:relative}\n.adc-ft button{font-family:monospace;line-height:1.25;cursor:pointer;margin:0;text-transform:none;letter-spacing:0;min-height:0;width:auto;-webkit-tap-highlight-color:transparent;touch-action:manipulation}\n.adc-ft-btn{border:2px solid #0000ee!important;border-radius:0!important;background:#fff!important;color:#0000ee!important;padding:6px 10px!important;font-weight:700;font-size:13px!important;box-shadow:2px 2px 0 #0000ee!important}\n.adc-ft-btn:active{transform:translate(2px,2px);box-shadow:none!important}\n.adc-ft-btn.adc-ft-ana{background:#2bd97a!important;color:#002a10!important;font-size:15px!important;padding:9px 14px!important}\n.adc-ft-btn.adc-ft-secili{background:#0000ee!important;color:#fff!important}\n.adc-ft-btn:disabled{opacity:.45;cursor:default}\n.adc-ft-bas{display:flex;align-items:center;gap:6px;background:#0000ee;color:#fff;padding:5px 8px;font-weight:700;flex:none}\n.adc-ft-bas strong{flex:1;letter-spacing:1px;font-size:14px}\n.adc-ft-bas button{background:none!important;border:2px solid rgba(255,255,255,.5)!important;border-radius:0!important;box-shadow:none!important;color:#fff!important;font-size:13px!important;padding:2px 7px!important;min-width:30px}\n.adc-ft-govde{flex:1;overflow:auto;padding:10px 12px 20px;-webkit-overflow-scrolling:touch;text-align:center}\n.adc-ft-logo{display:block;margin:0 auto 4px}\n.adc-ft-ad{font-size:24px;font-weight:900;color:#0000ee;letter-spacing:2px;text-shadow:2px 2px 0 #f0a0ff;line-height:1.1}\n.adc-ft-alt{color:#5a4a8a;margin:2px 0 10px}\n.adc-ft-menu{display:flex;flex-direction:column;gap:9px;max-width:300px;margin:0 auto}\n.adc-ft-menu small{display:block;font-weight:400;font-size:11px;opacity:.8}\n.adc-ft-ikili{display:grid;grid-template-columns:1fr 1fr;gap:9px}\n.adc-ft-kart{border:2px solid #0000ee;background:#fff;box-shadow:3px 3px 0 #0000ee;padding:8px 10px;margin:12px 0 0;text-align:left}\n.adc-ft-cubuk{height:10px;border:2px solid #0000ee;background:#efeaff;margin:4px 0}\n.adc-ft-cubuk i{display:block;height:100%;background:#ff2bd6}\n.adc-ft-dunya{margin:12px 0 6px;font-weight:700;color:#0000ee;letter-spacing:1px;text-align:left}\n.adc-ft-bolumler{display:grid;grid-template-columns:repeat(5,1fr);gap:7px}\n.adc-ft-bolumler button{padding:6px 0!important;font-size:17px!important}\n.adc-ft-bolumler small{display:block;font-size:10px;letter-spacing:-1px;color:#e0a000}\n.adc-ft-satir{display:flex;align-items:center;gap:8px;padding:6px 8px;border-bottom:1px solid #c8b6ff;text-align:left}\n.adc-ft-satir:last-child{border-bottom:0}\n.adc-ft-satir>span{flex:1;min-width:0}\n.adc-ft-satir img{width:28px;height:28px;border:2px solid #0000ee;object-fit:cover}\n.adc-ft-satir.adc-ft-ben{background:#efeaff}\n.adc-ft-liste{border:2px solid #0000ee;background:#fff;margin-top:10px}\n.adc-ft-sira{width:24px;font-weight:700;color:#0000ee;flex:none}\n.adc-ft-hud{display:flex;align-items:center;gap:8px;background:#241c4a;color:#fff;padding:4px 8px;font-weight:700;flex:none;white-space:nowrap}\n.adc-ft-hud span{font-size:13px}\n.adc-ft-hud em{flex:1;font-style:normal}\n.adc-ft-hud button{background:#fff!important;border:0!important;border-radius:0!important;color:#241c4a!important;padding:4px 0!important;width:32px!important;font-size:12px!important;font-weight:700;box-shadow:none!important}\n.adc-ft-sahne{flex:1;min-height:0;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}\n.adc-ft-sahne canvas{display:block;touch-action:manipulation;user-select:none;-webkit-user-select:none}\n.adc-ft-bildiri{position:absolute;left:50%;top:10px;transform:translateX(-50%);background:#fff;border:2px solid #0000ee;box-shadow:3px 3px 0 #0000ee;padding:5px 12px;font-weight:700;color:#0000ee;text-align:center;pointer-events:none;white-space:nowrap;max-width:96%;overflow:hidden;display:none;font-size:12px}\n.adc-ft-alt-cubuk{flex:none;height:126px;background:#f1edff;border-top:3px solid #0000ee;padding:6px 8px;overflow:hidden;position:relative}\n.adc-ft-dalga{display:flex;gap:8px;align-items:stretch;height:100%}\n.adc-ft-yetler{display:flex;gap:6px}\n.adc-ft-yet{position:relative;width:54px;padding:2px!important;overflow:hidden;font-size:22px!important}\n.adc-ft-yet small{display:block;font-size:8.5px;line-height:1.1;font-weight:700}\n.adc-ft-yet i{position:absolute;left:0;right:0;bottom:0;background:rgba(36,28,74,.55);pointer-events:none}\n.adc-ft-yet:disabled{opacity:1}\n.adc-ft-cagir{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;min-width:0}\n.adc-ft-gelen{display:flex;flex-wrap:wrap;justify-content:center;gap:2px 6px;font-size:11px;font-weight:700}\n.adc-ft-gelen span{display:inline-flex;align-items:center}\n.adc-ft-not{font-size:10.5px;color:#c2185b;line-height:1.2;text-align:center}\n.adc-ft-kurlar{display:grid;grid-template-columns:repeat(6,1fr);gap:4px}\n.adc-ft-kurlar button{padding:1px 0!important;font-size:11px!important;box-shadow:none!important}\n.adc-ft-kurlar canvas{display:block;margin:0 auto}\n.adc-ft-aciklama{display:flex;align-items:center;gap:8px;margin-top:6px;font-size:11.5px;text-align:left;line-height:1.25}\n.adc-ft-aciklama span{flex:1}\n.adc-ft-secim{display:flex;flex-direction:column;gap:5px;height:100%;font-size:11.5px}\n.adc-ft-secim>div{display:flex;gap:6px;align-items:center}\n.adc-ft-secim b{color:#0000ee}\n.adc-ft-secim .adc-ft-btn{padding:4px 7px!important;font-size:11.5px!important}\n.adc-ft-secim .adc-ft-genis{flex:1;min-width:0;text-align:left}\n.adc-ft-genis small{display:block;font-weight:400;font-size:9.5px;line-height:1.15}\n.adc-ft-perde{position:absolute;inset:0;background:rgba(26,22,80,.72);display:flex;align-items:center;justify-content:center;padding:16px;z-index:3}\n.adc-ft-pencere{background:#fff;border:3px solid #0000ee;box-shadow:4px 4px 0 #0000ee;padding:14px;width:100%;max-width:320px;text-align:center;display:flex;flex-direction:column;gap:8px;max-height:100%;overflow:auto}\n.adc-ft-yildizlar{font-size:40px;color:#ffb800;letter-spacing:6px;text-shadow:2px 2px 0 #241c4a}\n.adc-ft-yildizlar span{display:inline-block;animation:adc-ft-pat .45s steps(5) both}\n.adc-ft-yildizlar span:nth-child(2){animation-delay:.25s}.adc-ft-yildizlar span:nth-child(3){animation-delay:.5s}\n@keyframes adc-ft-pat{from{transform:scale(3);opacity:0}to{transform:none;opacity:1}}\n@media (max-height:640px){.adc-ft-alt-cubuk{height:112px;padding:4px 6px}.adc-ft-kurlar canvas{width:30px!important;height:30px!important}}\n@media (prefers-reduced-motion:reduce){.adc-ft-yildizlar span{animation:none}}\n";document.head.appendChild(s);})();
ADCJS;
    return $p;
} );
