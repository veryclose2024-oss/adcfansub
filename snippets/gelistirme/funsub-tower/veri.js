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
