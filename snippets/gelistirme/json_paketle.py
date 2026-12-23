#!/usr/bin/env python3
"""Code Snippets "Import" dosyası üretir. Kullanım: json_paketle.py cikti.json "Snippet adı=dosya.php" ...
Ad sitedekiyle birebir aynı olmalı: içe aktarırken "Replace ... same name" bununla eşleşir. Snippet'ler kapalı gelir."""
import sys, json, time
cikti, sn = sys.argv[1], []
for arg in sys.argv[2:]:
    ad, dosya = arg.split('=', 1)
    kod = open(dosya, encoding='utf-8').read()
    assert kod.startswith('<?php'), dosya
    sn.append({'name': ad, 'desc': '', 'code': kod[5:].strip() + '\n', 'scope': 'global', 'tags': []})
json.dump({'generator': 'Code Snippets', 'date_created': time.strftime('%Y-%m-%d %H:%M'), 'snippets': sn},
          open(cikti, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(sn), 'snippet ->', cikti)
