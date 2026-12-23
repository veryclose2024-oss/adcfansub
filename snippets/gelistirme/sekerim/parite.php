<?php
require __DIR__.'/kurallar.php';
$in = json_decode(file_get_contents('php://stdin'), true);
$out = [];
foreach ($in as $t) {
  $o = new ADC_SK_Oyun($t['b'], $t['seed'], 0); $ok = true;
  foreach ($t['m'] as $m) { if (!$o->oyna($m[0], $m[1], $t['pm'])) { $ok = false; break; } }
  $out[] = [$ok, $o->puan, $o->kazandi, $o->hamle, implode(',', $o->c), implode(',', $o->o), implode('', $o->j), implode(',', $o->top), $o->s];
}
echo json_encode($out);
