<?php

/**
 * Şekerim - kurallar (2026-12-23)
 * Oyun kurallarının sunucu kopyası. Puan tarayıcıdan ALINMAZ: tarayıcı sadece hamle listesini yollar,
 * sunucu aynı tohumla tahtayı kurup hamleleri tek tek yeniden oynar ve puanı kendi hesaplar.
 * motor.js ile birebir aynı olmalı (test: gelistirme/sekerim/parite.js). Sadece oyun bitince çalışır.
 * Gerekir: PHP 7+. Tek başına bir şey yapmaz.
 */

if ( ! class_exists( 'ADC_SK_Oyun' ) ) {
class ADC_SK_Oyun {
    public $s, $renk, $hamle, $hedef;
    public $c = array(), $o = array(), $j = array(), $buz = array(), $kutu = array(), $bos = array();
    public $puan = 0, $top = array( 0, 0, 0, 0, 0, 0 ), $bitti = false, $kazandi = false;

    public function __construct( $b, $tohum, $ek = 0 ) {
        $this->s = ( $tohum % 2147483646 ) + 1;
        $this->renk = (int) $b['r'];
        $this->hamle = (int) $b['h'] + (int) $ek;
        $this->hedef = $b['g'];
        for ( $i = 0; $i < 64; $i++ ) {
            $h = $b['m'][ $i ];
            $this->bos[ $i ]  = '#' === $h ? 1 : 0;
            $this->j[ $i ]    = ( 'j' === $h || 'b' === $h ) ? 1 : ( 'J' === $h ? 2 : 0 );
            $this->buz[ $i ]  = ( 'i' === $h || 'b' === $h ) ? 1 : 0;
            $this->kutu[ $i ] = 'k' === $h ? 1 : ( 'K' === $h ? 2 : 0 );
            $this->c[ $i ]    = -1;
            $this->o[ $i ]    = 0;
        }
        for ( $i = 0; $i < 64; $i++ ) {
            if ( $this->bos[ $i ] || $this->kutu[ $i ] ) { continue; }
            for ( $d = 0; $d < 20; $d++ ) { $this->c[ $i ] = $this->rast( $this->renk ); if ( ! $this->uclu( $i ) ) { break; } }
        }
        if ( ! $this->hamle_var() ) { $this->karistir(); }
    }
    private function rast( $n ) { $this->s = ( $this->s * 48271 ) % 2147483647; return $this->s % $n; }
    private function uclu( $i ) {
        $c = $this->c[ $i ];
        if ( $c < 0 ) { return false; }
        if ( $i % 8 > 1 && $this->c[ $i - 1 ] === $c && $this->c[ $i - 2 ] === $c ) { return true; }
        return $i >= 16 && $this->c[ $i - 8 ] === $c && $this->c[ $i - 16 ] === $c;
    }
    private function eslesmeler() {
        $yol = array();
        for ( $dik = 0; $dik < 2; $dik++ ) {
            for ( $y = 0; $y < 8; $y++ ) {
                $x = 0;
                while ( $x < 8 ) {
                    $c = $this->c[ $dik ? $x * 8 + $y : $y * 8 + $x ]; $bas = $x; $x++;
                    while ( $x < 8 && $c >= 0 && $this->c[ $dik ? $x * 8 + $y : $y * 8 + $x ] === $c ) { $x++; }
                    if ( $c >= 0 && $x - $bas >= 3 ) {
                        $a = array();
                        for ( $k = $bas; $k < $x; $k++ ) { $a[] = $dik ? $k * 8 + $y : $y * 8 + $k; }
                        $yol[] = array( 'h' => $a, 'dik' => $dik, 'c' => $c );
                    }
                }
            }
        }
        return $yol;
    }
    private function gruplar( $yol ) {
        $gr = array();
        foreach ( $yol as $y ) {
            $g1 = array( 'h' => $y['h'], 'y' => array( $y ), 'c' => $y['c'] );
            for ( $m = count( $gr ) - 1; $m >= 0; $m-- ) {
                if ( ! array_intersect( $g1['h'], $gr[ $m ]['h'] ) ) { continue; }
                $hedef = array_splice( $gr, $m, 1 )[0];
                foreach ( $hedef['h'] as $k ) { if ( ! in_array( $k, $g1['h'], true ) ) { $g1['h'][] = $k; } }
                $g1['y'] = array_merge( $g1['y'], $hedef['y'] );
            }
            $gr[] = $g1;
        }
        return $gr;
    }
    private function oynar( $i ) { return ! $this->bos[ $i ] && ! $this->kutu[ $i ] && ! $this->buz[ $i ] && -1 !== $this->c[ $i ]; }
    private function komsu( $a, $b ) {
        if ( $a < 0 || $b < 0 || $a >= 64 || $b >= 64 ) { return false; }
        return abs( $a % 8 - $b % 8 ) + abs( intdiv( $a, 8 ) - intdiv( $b, 8 ) ) === 1;
    }
    private function degis( $a, $b ) {
        $t = $this->c[ $a ]; $this->c[ $a ] = $this->c[ $b ]; $this->c[ $b ] = $t;
        $t = $this->o[ $a ]; $this->o[ $a ] = $this->o[ $b ]; $this->o[ $b ] = $t;
    }
    private function gecerli( $a, $b ) {
        if ( ! $this->komsu( $a, $b ) || ! $this->oynar( $a ) || ! $this->oynar( $b ) ) { return false; }
        $oa = $this->o[ $a ]; $ob = $this->o[ $b ];
        if ( 4 === $oa || 4 === $ob || ( $oa && $ob ) ) { return true; }
        $this->degis( $a, $b ); $v = $this->yol_var( $a ) || $this->yol_var( $b ); $this->degis( $a, $b );
        return $v;
    }
    private function yol_var( $i ) {
        $c = $this->c[ $i ];
        if ( $c < 0 ) { return false; }
        $x = $i % 8; $y = intdiv( $i, 8 ); $n = 1;
        for ( $k = $x - 1; $k >= 0 && $this->c[ $y * 8 + $k ] === $c; $k-- ) { $n++; }
        for ( $k = $x + 1; $k < 8 && $this->c[ $y * 8 + $k ] === $c; $k++ ) { $n++; }
        if ( $n >= 3 ) { return true; }
        $n = 1;
        for ( $k = $y - 1; $k >= 0 && $this->c[ $k * 8 + $x ] === $c; $k-- ) { $n++; }
        for ( $k = $y + 1; $k < 8 && $this->c[ $k * 8 + $x ] === $c; $k++ ) { $n++; }
        return $n >= 3;
    }
    private function hamle_var() {
        for ( $i = 0; $i < 64; $i++ ) {
            if ( $i % 8 < 7 && $this->gecerli( $i, $i + 1 ) ) { return true; }
            if ( $i < 56 && $this->gecerli( $i, $i + 8 ) ) { return true; }
        }
        return false;
    }
    private function karistir() {
        $yer = array();
        for ( $i = 0; $i < 64; $i++ ) { if ( $this->oynar( $i ) ) { $yer[] = $i; } }
        for ( $t = 0; $t < 40; $t++ ) {
            for ( $n = count( $yer ) - 1; $n > 0; $n-- ) { $k = $this->rast( $n + 1 ); $this->degis( $yer[ $n ], $yer[ $k ] ); }
            if ( ! $this->eslesmeler() && $this->hamle_var() ) { return; }
        }
        for ( $t = 0; $t < 60; $t++ ) {
            foreach ( $yer as $i ) {
                if ( 4 === $this->o[ $i ] ) { continue; }
                for ( $v = 0; $v < 20; $v++ ) { $this->c[ $i ] = $this->rast( $this->renk ); if ( ! $this->uclu( $i ) ) { break; } }
            }
            if ( ! $this->eslesmeler() && $this->hamle_var() ) { return; }
        }
    }
    private function cok_renk() {
        $s = array( 0, 0, 0, 0, 0, 0 );
        for ( $i = 0; $i < 64; $i++ ) { if ( $this->c[ $i ] >= 0 ) { $s[ $this->c[ $i ] ]++; } }
        $en = 0;
        for ( $i = 1; $i < 6; $i++ ) { if ( $s[ $i ] > $s[ $en ] ) { $en = $i; } }
        return $en;
    }
    private function alan( &$l, $x, $y, $r ) {
        for ( $b = $y - $r; $b <= $y + $r; $b++ ) { for ( $a = $x - $r; $a <= $x + $r; $a++ ) { if ( $a >= 0 && $a < 8 && $b >= 0 && $b < 8 ) { $l[] = $b * 8 + $a; } } }
    }
    private function satir( &$l, $y ) { if ( $y >= 0 && $y < 8 ) { for ( $k = 0; $k < 8; $k++ ) { $l[] = $y * 8 + $k; } } }
    private function sutun( &$l, $x ) { if ( $x >= 0 && $x < 8 ) { for ( $k = 0; $k < 8; $k++ ) { $l[] = $k * 8 + $x; } } }
    private function etki( $i, $o ) {
        $l = array(); $x = $i % 8; $y = intdiv( $i, 8 );
        if ( 1 === $o ) { $this->satir( $l, $y ); }
        elseif ( 2 === $o ) { $this->sutun( $l, $x ); }
        elseif ( 3 === $o ) { $this->alan( $l, $x, $y, 1 ); }
        elseif ( 4 === $o ) { $r = $this->cok_renk(); for ( $k = 0; $k < 64; $k++ ) { if ( $this->c[ $k ] === $r ) { $l[] = $k; } } }
        return $l;
    }
    private function patlat( $kuyruk, $kat ) {
        $bitmis = array();
        for ( $n = 0; $n < count( $kuyruk ); $n++ ) {
            $i = $kuyruk[ $n ];
            if ( $this->bos[ $i ] || isset( $bitmis[ $i ] ) ) { continue; }
            $bitmis[ $i ] = 1;
            if ( $this->kutu[ $i ] ) { $this->kutu[ $i ]--; $this->puan += 40; continue; }
            if ( $this->buz[ $i ] ) { $this->buz[ $i ] = 0; $this->puan += 30; continue; }
            if ( -1 === $this->c[ $i ] ) { continue; }
            $o = $this->o[ $i ];
            $ek = $o ? $this->etki( $i, $o ) : array();
            if ( $this->j[ $i ] ) { $this->j[ $i ]--; $this->puan += 50; }
            if ( $this->c[ $i ] >= 0 ) { $this->top[ $this->c[ $i ] ]++; }
            $this->c[ $i ] = -1; $this->o[ $i ] = 0; $this->puan += 10 * $kat;
            foreach ( $ek as $e ) { $kuyruk[] = $e; }
        }
    }
    private function kutu_komsu( $hucreler ) {
        $vur = array(); $l = array();
        foreach ( $hucreler as $i ) {
            foreach ( array( $i % 8 > 0 ? $i - 1 : -1, $i % 8 < 7 ? $i + 1 : -1, $i - 8, $i + 8 ) as $y ) {
                if ( $y >= 0 && $y < 64 && $this->kutu[ $y ] && ! isset( $vur[ $y ] ) ) { $vur[ $y ] = 1; $l[] = $y; }
            }
        }
        foreach ( $l as $y ) { $this->kutu[ $y ]--; $this->puan += 40; }
    }
    private function dus() {
        for ( $x = 0; $x < 8; $x++ ) {
            $yer = array(); $dolu = array();
            for ( $y = 7; $y >= 0; $y-- ) {
                $i = $y * 8 + $x;
                if ( $this->bos[ $i ] || $this->kutu[ $i ] || $this->buz[ $i ] ) { continue; }
                $yer[] = $i;
                if ( -1 !== $this->c[ $i ] ) { $dolu[] = array( $this->c[ $i ], $this->o[ $i ] ); }
            }
            foreach ( $yer as $k => $i ) {
                if ( isset( $dolu[ $k ] ) ) { $this->c[ $i ] = $dolu[ $k ][0]; $this->o[ $i ] = $dolu[ $k ][1]; }
                else { $this->c[ $i ] = $this->rast( $this->renk ); $this->o[ $i ] = 0; }
            }
        }
    }
    private function akit( $kaydir = null, $kat = 1 ) {
        for ( $tur = 0; $tur < 60; $tur++ ) {
            $yol = $this->eslesmeler();
            if ( ! $yol ) { break; }
            $yap = array(); $hepsi = array();
            foreach ( $this->gruplar( $yol ) as $gg ) {
                $uzun = null; $yatay = 0; $dikey = 0;
                foreach ( $gg['y'] as $y ) {
                    if ( ! $uzun || count( $y['h'] ) > count( $uzun['h'] ) ) { $uzun = $y; }
                    if ( $y['dik'] ) { $dikey = 1; } else { $yatay = 1; }
                }
                $boy = count( $uzun['h'] );
                $tip = $boy >= 5 ? 4 : ( ( $yatay && $dikey ) ? 3 : ( 4 === $boy ? ( $uzun['dik'] ? 1 : 2 ) : 0 ) );
                if ( $tip ) {
                    $yer = -1;
                    if ( $kaydir ) { foreach ( $kaydir as $k ) { if ( in_array( $k, $gg['h'], true ) && ! $this->o[ $k ] && ! $this->buz[ $k ] ) { $yer = $k; break; } } }
                    if ( $yer < 0 ) {
                        for ( $k = 0; $k < $boy; $k++ ) { $u = $uzun['h'][ ( $k + ( $boy >> 1 ) ) % $boy ]; if ( ! $this->o[ $u ] && ! $this->buz[ $u ] ) { $yer = $u; break; } }
                    }
                    if ( $yer >= 0 ) { $yap[] = array( $yer, $tip, $gg['c'] ); }
                }
                foreach ( $gg['h'] as $k ) { $hepsi[] = $k; }
            }
            $this->patlat( $hepsi, $kat );
            $this->kutu_komsu( $hepsi );
            foreach ( $yap as $p ) {
                list( $yer, $tip, $renk ) = $p;
                if ( -1 !== $this->c[ $yer ] ) { continue; }
                $this->c[ $yer ] = 4 === $tip ? -2 : $renk; $this->o[ $yer ] = $tip; $this->puan += 60;
            }
            $this->dus();
            $kaydir = null;
            if ( $kat < 6 ) { $kat++; }
        }
    }
    private function birlesim( $a, $b ) {
        $oa = $this->o[ $a ]; $ob = $this->o[ $b ]; $l = array(); $x = $b % 8; $y = intdiv( $b, 8 );
        if ( 4 === $oa || 4 === $ob ) {
            $bomba = 4 === $ob ? $b : $a; $diger = 4 === $ob ? $a : $b;
            $o = $this->o[ $diger ];
            if ( 4 === $o ) {
                for ( $k = 0; $k < 64; $k++ ) { $l[] = $k; $this->o[ $k ] = 0; }
                $this->puan += 1000;
            } else {
                $r = $this->c[ $diger ];
                $this->o[ $bomba ] = 0;
                $l[] = $bomba; $l[] = $diger;
                for ( $k = 0; $k < 64; $k++ ) {
                    if ( $this->c[ $k ] !== $r ) { continue; }
                    if ( $o && ! $this->buz[ $k ] && ! $this->o[ $k ] ) { $this->o[ $k ] = 3 === $o ? 3 : 1 + $this->rast( 2 ); }
                    $l[] = $k;
                }
            }
        } else {
            $this->o[ $a ] = 0; $this->o[ $b ] = 0; $l[] = $a; $l[] = $b;
            if ( $oa < 3 && $ob < 3 ) { $this->satir( $l, $y ); $this->sutun( $l, $x ); }
            elseif ( 3 === $oa && 3 === $ob ) { $this->alan( $l, $x, $y, 2 ); }
            else { for ( $k = -1; $k <= 1; $k++ ) { $this->satir( $l, $y + $k ); $this->sutun( $l, $x + $k ); } }
            $this->puan += 200;
        }
        $this->patlat( $l, 2 );
        $this->dus();
    }
    public function tamam() {
        $h = $this->hedef;
        if ( ! empty( $h['p'] ) && $this->puan < $h['p'] ) { return false; }
        for ( $i = 0; $i < 64; $i++ ) {
            if ( ( ! empty( $h['j'] ) && $this->j[ $i ] ) || ( ! empty( $h['k'] ) && $this->kutu[ $i ] ) || ( ! empty( $h['i'] ) && $this->buz[ $i ] ) ) { return false; }
        }
        if ( ! empty( $h['c'] ) ) { foreach ( $h['c'] as $c ) { if ( $this->top[ $c[0] ] < $c[1] ) { return false; } } }
        return true;
    }
    private function yagmur() {
        $n = min( 12, $this->hamle ); $secilen = 0;
        $this->puan += $this->hamle * 100; $this->hamle = 0;
        for ( $k = 0; $k < $n; $k++ ) {
            $yer = array();
            for ( $i = 0; $i < 64; $i++ ) { if ( $this->c[ $i ] >= 0 && ! $this->o[ $i ] && ! $this->buz[ $i ] ) { $yer[] = $i; } }
            if ( ! $yer ) { break; }
            $i = $yer[ $this->rast( count( $yer ) ) ];
            $this->o[ $i ] = 1 + $this->rast( 2 );
        }
        for ( $tur = 0; $tur < 8; $tur++ ) {
            $l = array();
            for ( $i = 0; $i < 64; $i++ ) { if ( $this->o[ $i ] ) { $l[] = $i; } }
            if ( ! $l ) { break; }
            $this->patlat( $l, 2 );
            $this->dus();
            $this->akit( null, 2 );
        }
    }
    private function son_kontrol( $puan_modu ) {
        if ( ! $puan_modu && $this->tamam() ) { $this->bitti = true; $this->kazandi = true; $this->yagmur(); return; }
        if ( $this->hamle <= 0 ) { $this->bitti = true; return; }
        if ( ! $this->hamle_var() ) { $this->karistir(); if ( ! $this->hamle_var() ) { $this->bitti = true; } }
    }
    public function oyna( $a, $b, $puan_modu = false ) {
        if ( $this->bitti ) { return false; }
        if ( -1 === $a ) {
            if ( $b < 0 || $b >= 64 || $this->bos[ $b ] || ( -1 === $this->c[ $b ] && ! $this->kutu[ $b ] ) ) { return false; }
            $this->patlat( array( $b ), 1 ); $this->dus(); $this->akit();
            $this->son_kontrol( $puan_modu ); return true;
        }
        if ( -2 === $a ) { $this->karistir(); $this->akit(); $this->son_kontrol( $puan_modu ); return true; }
        if ( ! $this->gecerli( $a, $b ) ) { return false; }
        $ozel = 4 === $this->o[ $a ] || 4 === $this->o[ $b ] || ( $this->o[ $a ] && $this->o[ $b ] );
        $this->degis( $a, $b ); $this->hamle--;
        if ( $ozel ) { $this->birlesim( $a, $b ); $this->akit( null, 3 ); }
        else { $this->akit( array( $b, $a ) ); }
        $this->son_kontrol( $puan_modu );
        return true;
    }
}
}
