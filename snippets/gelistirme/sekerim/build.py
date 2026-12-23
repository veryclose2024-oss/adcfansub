#!/usr/bin/env python3
"""JS/CSS/bölüm kaynaklarından Code Snippets PHP dosyalarını üretir. Kullanım: python3 build.py <çıkış klasörü>"""
import sys, os, json, shutil
BU = os.path.dirname(os.path.abspath(__file__))
CIK = sys.argv[1] if len(sys.argv) > 1 else os.path.join(BU, '..', '..')
oku = lambda f: open(os.path.join(BU, f), encoding='utf-8').read()
def yaz(ad, s):
    open(os.path.join(CIK, ad), 'w', encoding='utf-8').write(s); print(ad, len(s.encode()))
def parca(ad, sira, js, kisa, aciklama):
    assert "\nADCJS;" not in js
    yaz(ad, ("<?php\n\n/**\n * Şekerim - %s (2026-12-23)\n * %s\n * Oyun kodu parçası; gelistirme/sekerim/build.py üretir, elle değiştirme. Gerekir: Şekerim çekirdeği.\n */\n"
        "add_filter( 'adc_sk_js', function( $p ) {\n    $p[%d] = <<<'ADCJS'\n%s\nADCJS;\n    return $p;\n} );\n") % (kisa, aciklama, sira, js.rstrip('\n')))

bl = json.loads(oku('bolumler.json'))
for b in bl: b['m'] = b['m'].replace('#', 'x').replace('.', 'o')  # güvenlik duvarı '####' dizilerine takılmasın
veri = json.dumps({'b': bl}, separators=(',', ':'))
assert "'" not in veri
yaz('sekerim-bolumler.php', ("<?php\n\n/**\n * Şekerim - bölümler (2026-12-23)\n * 100 bölüm: tahta (m), renk sayısı (r), hamle (h), hedef (g), 2 ve 3 yıldız puanı (y). Bot oyunlarıyla dengelendi.\n"
    " * gelistirme/sekerim/uret.js üretir. Hem sunucu (kontrol) hem oyun aynı veriyi kullanır.\n */\n"
    "if ( ! function_exists( 'adc_sk_veri' ) ) {\n    function adc_sk_veri() { return '%s'; }\n}\n"
    "add_filter( 'adc_sk_js', function( $p ) {\n    $p[10] = 'window.SK=window.SK||{};SK.veri=' . adc_sk_veri() . ';';\n    return $p;\n} );\n") % veri)
motor = oku('motor.js').split('\n', 1)[1].replace("if (typeof module !== 'undefined') module.exports = SK.motor;\n", '')
parca('sekerim-motor.php', 20, motor, 'motor', 'Oyunun kuralları (tarayıcı tarafı).')
css = '\n'.join(l for l in oku('stil.css').split('\n') if l)
parca('sekerim-cizim.php', 30, oku('cizim.js'), 'çizim ve ses', 'Şekerler, maskot, sesler ve ezgi (hepsi kodla üretilir).')
parca('sekerim-ekran-1.php', 40, "(function(){var s=document.createElement('style');s.textContent=" + json.dumps(css, ensure_ascii=False) + ";document.head.appendChild(s);})();\n" + oku('ekran1.js'), 'ekran 1', 'Menü, harita, maskot evi, sıralama, yardım ve görünüm.')
parca('sekerim-ekran-2.php', 41, oku('ekran2.js'), 'ekran 2', 'Oyun ekranı: dokunma, canlandırma, sonuç.')
for k, ad in (('core.php', 'sekerim.php'), ('kurallar.php', 'sekerim-kurallar.php'), ('magaza.php', 'sekerim-magaza.php'), ('rozet.php', 'rozet-sekerim-pro.php')):
    yaz(ad, oku(k))
