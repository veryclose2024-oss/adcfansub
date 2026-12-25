#!/usr/bin/env python3
"""Bahçem: kaynaklardan Code Snippets PHP dosyalarını üretir. Kullanım: python3 build.py <çıkış klasörü>"""
import sys, os, shutil, json
BU = os.path.dirname(os.path.abspath(__file__))
CIK = sys.argv[1] if len(sys.argv) > 1 else os.path.join(BU, '..', '..')
oku = lambda f: open(os.path.join(BU, f), encoding='utf-8').read()

def yaz(ad, php):
    open(os.path.join(CIK, ad), 'w', encoding='utf-8').write(php)
    print(ad, len(php.encode()))

def parca(ad, sira, js, baslik, aciklama):
    assert "\nADCJS;" not in js
    yaz(ad, ("<?php\n\n/**\n * Bahçem - %s (2026-12-25)\n * %s\n * Oyun kodu parçası; gelistirme/bahcem/build.py üretir, elle değiştirme. Gerekir: Bahçem çekirdeği.\n */\n"
             "add_filter( 'adc_bh_js', function( $p ) {\n    $p[%d] = <<<'ADCJS'\n%s\nADCJS;\n    return $p;\n} );\n") % (baslik, aciklama, sira, js.rstrip('\n')))

css = oku('stil.css')
parca('bahcem-stil.php', 5, "(function(){var s=document.createElement('style');s.textContent=" + json.dumps(css, ensure_ascii=False) + ";document.head.appendChild(s);})();", 'görünüm', 'Oyun penceresinin CSS görünümü.')
parca('bahcem-motor.php', 10, oku('motor.js'), 'motor', 'Oyun kurallarının tarayıcıdaki karşılığı.')
parca('bahcem-cizim.php', 20, oku('cizim.js'), 'çizim', 'Ekinler, hayvanlar, köylüler, süsler, ev, ağaç (hepsi kodla çizilir).')
# ekran 1 iki snippet'e bölünür: tarayıcıda parçalar sırayla birleştiği için tek dosya gibi çalışır
e1 = oku('ekran1.js')
i = e1.index('  /* ---------- sahne düzeni')
parca('bahcem-ekran-1.php', 30, e1[:i], 'ekran 1', 'Pencere, ses, kayıt, üst ve alt çubuk. (ekran 3 ile birlikte çalışır)')
parca('bahcem-ekran-3.php', 31, e1[i:], 'ekran 3', 'Bahçe sahnesi, dokunma ve kaydırma, efektler. (ekran 1 ile birlikte çalışır)')
e2 = oku('ekran2.js')
j = e2.index('    npc: function(id, sek){')
parca('bahcem-ekran-2.php', 40, e2[:j], 'ekran 2', 'Paneller: tohum, parsel, ambar, sipariş, görev. (ekran 4 ile birlikte çalışır)')
parca('bahcem-ekran-4.php', 41, e2[j:], 'ekran 4', 'Paneller: köy, atölye, hayvan, süs, sıralama. (ekran 2 ile birlikte çalışır)')
for kaynak, ad in (('core.php', 'bahcem.php'), ('veri.php', 'bahcem-veri.php'), ('kural.php', 'bahcem-kurallar.php'), ('rozet.php', 'rozet-bahcem-pro.php')):
    yaz(ad, oku(kaynak))
