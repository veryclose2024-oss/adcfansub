#!/usr/bin/env python3
"""JS/CSS kaynaklarından Code Snippets PHP dosyalarını üretir. Kullanım: python3 build.py <çıkış klasörü>"""
import sys, os, shutil, json
BU = os.path.dirname(os.path.abspath(__file__))
CIK = sys.argv[1] if len(sys.argv) > 1 else os.path.join(BU, '..', '..')
oku = lambda f: open(os.path.join(BU, f), encoding='utf-8').read()

def parca(ad, sira, js, aciklama):
    assert "\nADCJS;" not in js
    php = ("<?php\n\n/**\n * Funsub Tower - %s (2026-12-23)\n * %s\n * Oyun kodu parçası; gelistirme/funsub-tower/build.py üretir, elle değiştirme. Gerekir: Funsub Tower çekirdeği.\n */\n"
           "add_filter( 'adc_ft_js', function( $p ) {\n    $p[%d] = <<<'ADCJS'\n%s\nADCJS;\n    return $p;\n} );\n") % (aciklama[0], aciklama[1], sira, js.rstrip('\n'))
    open(os.path.join(CIK, ad), 'w', encoding='utf-8').write(php)
    print(ad, len(php.encode()))

css = oku('stil.css')
parca('funsub-tower-veri.php', 10, oku('veri.js') + "(function(){var s=document.createElement('style');s.textContent=" + json.dumps(css, ensure_ascii=False) + ";document.head.appendChild(s);})();", ('veri', 'Birimler, düşmanlar, 15 bölüm, yetenekler, atölye ve görünüm (CSS).'))
parca('funsub-tower-motor.php', 20, oku('motor.js'), ('motor', 'Oyunun kuralları: dalgalar, savaş, hedefleme, yetenekler.'))
parca('funsub-tower-cizim.php', 30, oku('cizim.js'), ('çizim', 'Kale, birimler, düşmanlar, harita (hepsi kodla çizilir).'))
satirlar = oku('ekran.js').split('\n')
i = next(n for n, s in enumerate(satirlar) if '/* ---------- oyun ----------' in s)
parca('funsub-tower-ekran-1.php', 40, '\n'.join(satirlar[:i]), ('ekran 1', 'Menü, bölümler, atölye, sıralama, yardım.'))
parca('funsub-tower-ekran-2.php', 41, '\n'.join(satirlar[i:]), ('ekran 2', 'Oyun ekranı: döngü, efektler, paneller, dokunma, sonuç.'))
for kaynak, ad in (('core.php', 'funsub-tower.php'), ('magaza.php', 'funsub-tower-magaza.php'), ('rozet.php', 'rozet-funsub-tower-pro.php')):
    shutil.copy(os.path.join(BU, kaynak), os.path.join(CIK, ad))
    print(ad, os.path.getsize(os.path.join(CIK, ad)))
