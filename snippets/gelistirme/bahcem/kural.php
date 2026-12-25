<?php

/**
 * Bahçem - kurallar (2026-12-25)
 * Oyunun bütün hamleleri sunucuda burada uygulanır: ekme, sulama, hasat, satış, alışveriş, üretim, sipariş...
 * Tarayıcıdaki "motor" snippet'i aynı kuralların JavaScript karşılığıdır (parite.js ile karşılaştırılır).
 * Gerekir: Bahçem çekirdeği + veri.
 */
function adc_bh_tz() { return 10800; } // Türkiye saati (UTC+3)
function adc_bh_gun( $t ) { return intdiv( $t + adc_bh_tz(), 86400 ); }
function adc_bh_hafta( $t ) { return intdiv( adc_bh_gun( $t ) + 3, 7 ); } // Pazartesi başlar
function adc_bh_hava_gun( $g ) { $h = ( $g * 7919 + 13 ) % 100; return $h < 22 ? 'yagmur' : ( $h < 40 ? 'ruzgar' : 'gunes' ); }
function adc_bh_gozde( $t ) { $k = array_keys( adc_bh_veri()['ekin'] ); return $k[ ( adc_bh_hafta( $t ) * 7 ) % count( $k ) ]; }
function adc_bh_rng( $tohum, $n ) { return ( $tohum * 131 + $n * 7919 + ( ( $n * $n ) % 9973 ) * 31 ) % 10007; }
function adc_bh_zar( &$s ) { $s['sayac']++; return adc_bh_rng( $s['tohum'], $s['sayac'] ); }
function adc_bh_esik( $l ) { $n = $l - 1; return 2 * $n * $n * $n + 20 * $n * $n + 30 * $n; }
function adc_bh_sev( $xp ) { $l = 1; while ( $xp >= adc_bh_esik( $l + 1 ) ) { $l++; } return $l; }

function adc_bh_yeni( $tohum, $t ) {
    $plot = array();
    for ( $i = 0; $i < 6; $i++ ) { $plot[] = array( 'd' => $i < 2 ? 1 : 0, 'e' => '', 'p' => 0, 'u' => 0, 'k' => 0, 'g' => 0 ); }
    return array(
        'akce' => 60, 'cig' => 3, 'xp' => 0, 'kazanc' => 0, 't' => $t, 'tohum' => (int) $tohum, 'sayac' => 0,
        'plot' => $plot, 'env' => array(), 'alet' => array( 'ibrik' => 0, 'capa' => 0, 'orak' => 0, 'sepet' => 0 ), 'fiskiye' => 0,
        'hayvan' => array(), 'ist' => array(), 'sus' => array_fill( 0, 24, '' ), 'depo' => array(), 'ev' => 0,
        'sip' => array(), 'sipno' => 0, 'usta' => array(), 'n' => array(),
        'g' => array( 'gun' => 0 ), 'gunsay' => 0, 'dost' => array(), 'dostal' => array(), 'bolum' => 0, 'basar' => array(), 'sevson' => 1,
    );
}

function adc_bh_say( &$s, $k, $n = 1 ) {
    $s['n'][ $k ] = ( $s['n'][ $k ] ?? 0 ) + $n;
    $s['g']['c'][ $k ] = ( $s['g']['c'][ $k ] ?? 0 ) + $n;
}
function adc_bh_env( &$s, $k, $n ) {
    $s['env'][ $k ] = ( $s['env'][ $k ] ?? 0 ) + $n;
    if ( $s['env'][ $k ] <= 0 ) { unset( $s['env'][ $k ] ); }
}
function adc_bh_dolu( $s ) {
    $u = adc_bh_veri()['urun'];
    $n = 0;
    foreach ( $s['env'] as $k => $q ) { if ( empty( $u[ $k ]['malzeme'] ) ) { $n += $q; } }
    return $n;
}
function adc_bh_kap( $s ) { return adc_bh_veri()['ambar'][ $s['alet']['sepet'] ]; }
function adc_bh_deger( $id ) { $v = adc_bh_veri(); return $v['ekin'][ $id ]['deger'] ?? ( $v['urun'][ $id ]['deger'] ?? 0 ); }

function adc_bh_guzel( $s ) {
    $v = adc_bh_veri();
    $g = $v['ev'][ $s['ev'] ]['guzel'];
    foreach ( $s['sus'] as $id ) { if ( $id && isset( $v['sus'][ $id ] ) ) { $g += $v['sus'][ $id ]['guzel']; } }
    return $g;
}
function adc_bh_carpan( $s, $id, $t ) {
    $m = 100 + min( 25, intdiv( adc_bh_guzel( $s ), 40 ) );
    if ( $id === adc_bh_gozde( $t ) ) { $m += 50; }
    $u = $s['usta'][ $id ] ?? 0;
    if ( $u >= 400 ) { $m += 20; } elseif ( $u >= 25 ) { $m += 10; }
    return $m;
}

/* Ekinin gereken sulanmış süresi ve bir sulamanın dayanma süresi */
function adc_bh_gerek( $s, $id ) {
    $sure = adc_bh_veri()['ekin'][ $id ]['sure'];
    return ( $s['usta'][ $id ] ?? 0 ) >= 100 ? intdiv( $sure * 9, 10 ) : $sure;
}
function adc_bh_su_sure( $s, $id ) {
    $sure = adc_bh_veri()['ekin'][ $id ]['sure'];
    $d = $sure <= 180 ? $sure + 60 : intdiv( $sure, 2 ) + 60;
    return intdiv( $d * ( 10 + 4 * $s['alet']['ibrik'] ), 10 );
}
/* t anında parselin ilerlemesi: sadece sulu (ya da yağmurlu, fıskiyeli) geçen süre sayılır */
function adc_bh_ilerleme( $s, $i, $t ) {
    $p = $s['plot'][ $i ];
    if ( 3 !== $p['d'] ) { return 0; }
    $gerek = adc_bh_gerek( $s, $p['e'] );
    $k = $p['k']; $ek = 0;
    if ( $i < $s['fiskiye'] ) {
        $ek = max( 0, $t - $k );
    } elseif ( $t > $k ) {
        $son = adc_bh_gun( $t );
        for ( $d = max( adc_bh_gun( $k ), $son - 40 ); $d <= $son; $d++ ) {
            $bas = $d * 86400 - adc_bh_tz();
            $a = max( $k, $bas ); $b = min( $t, $bas + 86400 );
            if ( 'yagmur' === adc_bh_hava_gun( $d ) ) { $ek += max( 0, $b - $a ); } else { $ek += max( 0, min( $b, $p['u'] ) - $a ); }
        }
    }
    return min( $gerek, $p['p'] + $ek );
}
function adc_bh_oturt( &$s, $i, $t ) {
    $s['plot'][ $i ]['p'] = adc_bh_ilerleme( $s, $i, $t );
    $s['plot'][ $i ]['k'] = $t;
}

/* Sipariş üret: oyuncunun yapabildiği ürünlerden 1-3 kalem */
function adc_bh_siparis( &$s, $yuva ) {
    $v = adc_bh_veri();
    $sev = adc_bh_sev( $s['xp'] );
    $havuz = array();
    foreach ( $v['ekin'] as $id => $e ) { if ( $e['sev'] <= $sev ) { $havuz[] = $id; } }
    foreach ( $v['hayvan'] as $id => $h ) { if ( ! empty( $s['hayvan'][ $id ] ) ) { $havuz[] = $h['urun']; } }
    foreach ( $v['tarif'] as $id => $tr ) {
        if ( ! isset( $s['ist'][ $tr['yer'] ] ) ) { continue; }
        $olur = true;
        foreach ( $tr['girdi'] as $g => $q ) { if ( ! in_array( $g, $havuz, true ) ) { $olur = false; } }
        if ( $olur ) { $havuz[] = $id; }
    }
    $s['sipno']++;
    $no = $s['sipno'];
    $h = adc_bh_rng( $s['tohum'], $no * 13 + $yuva );
    $len = count( $havuz );
    $adet = min( $len, 1 + $h % 3 );
    // İlk üç sipariş kolay olsun
    if ( $no <= 3 ) { $adet = 1; }
    $ist = array(); $toplam = 0;
    for ( $j = 0; $j < $adet; $j++ ) {
        $z = adc_bh_rng( $s['tohum'], $no * 131 + $yuva * 17 + $j * 53 + 7 );
        $x = $z % $len;
        // Ürün çeşitlendikçe üçte bir siparişin ilk kalemi listenin ikinci yarısından (değerlilerden)
        if ( 0 === $j && $len > 4 && 0 === $h % 3 ) { $x = intdiv( $len, 2 ) + $z % ( $len - intdiv( $len, 2 ) ); }
        if ( $no <= 3 ) { $x = $z % min( 3, $len ); }
        $id = $havuz[ $x ];
        if ( isset( $ist[ $id ] ) ) { continue; }
        $d = adc_bh_deger( $id );
        $r = adc_bh_rng( $s['tohum'], $no * 31 + $j );
        $q = $d > 1000 ? 1 : ( $d > 300 ? 1 + $r % 2 : ( $d > 60 ? 2 + $r % 4 : 4 + $r % 7 ) );
        $ist[ $id ] = $q;
        $toplam += $d * $q;
    }
    return array(
        'no' => $no, 'ist' => $ist, 'akce' => intdiv( $toplam * 175, 100 ) + 10, 'xp' => intdiv( $toplam, 12 ) + 5,
        'cig' => 0 === $no % 6 ? 2 : 0, 'kim' => $h % count( $v['musteri'] ), 'bekle' => 0,
    );
}

/* Her istekte: gün değiştiyse günlük sayaçları sıfırla, eksik siparişleri tamamla */
function adc_bh_hazirla( &$s, $t ) {
    $g = adc_bh_gun( $t );
    if ( ( $s['g']['gun'] ?? 0 ) !== $g ) {
        $s['g'] = array( 'gun' => $g, 'c' => array(), 'al' => array(), 'hediye' => array(), 'gelen' => 0, 'kedi' => 0, 'kelebek' => 0, 'kt' => 0 );
    }
    for ( $i = 0; $i < 3; $i++ ) {
        if ( ! isset( $s['sip'][ $i ] ) || ( $s['sip'][ $i ]['bekle'] && $t >= $s['sip'][ $i ]['bekle'] ) ) { $s['sip'][ $i ] = adc_bh_siparis( $s, $i ); }
    }
}

/* Bugünün 3 görevi */
function adc_bh_gorevler( $s, $t ) {
    $havuz = adc_bh_veri()['gorev'];
    $g = adc_bh_gun( $t );
    $sev = adc_bh_sev( $s['xp'] );
    $l = array();
    for ( $i = 0; $i < 3; $i++ ) {
        $x = $havuz[ ( $g + $i * 2 ) % count( $havuz ) ];
        $l[] = array( 'k' => $x[0], 'hedef' => $x[1] + $x[2] * $sev, 'ad' => $x[3] );
    }
    return $l;
}
function adc_bh_hedef( $s, $h ) {
    list( $tur, $k ) = $h;
    if ( 'n' === $tur ) { return $s['n'][ $k ] ?? 0; }
    if ( 'sev' === $tur ) { return adc_bh_sev( $s['xp'] ); }
    if ( 'hayvan' === $tur ) { return count( $s['hayvan'][ $k ] ?? array() ); }
    if ( 'atolye' === $tur ) { return isset( $s['ist'][ $k ] ) ? 1 : 0; }
    return adc_bh_guzel( $s );
}
function adc_bh_ode( &$s, $akce, $cig = 0, $odun = 0, $tas = 0 ) {
    if ( $s['akce'] < $akce || $s['cig'] < $cig || ( $s['env']['odun'] ?? 0 ) < $odun || ( $s['env']['tas'] ?? 0 ) < $tas ) { return false; }
    $s['akce'] -= $akce; $s['cig'] -= $cig;
    if ( $odun ) { adc_bh_env( $s, 'odun', -$odun ); }
    if ( $tas ) { adc_bh_env( $s, 'tas', -$tas ); }
    return true;
}
function adc_bh_kazan( &$s, $akce ) {
    $s['akce'] += $akce; $s['kazanc'] += $akce;
    adc_bh_say( $s, 'para', $akce );
}
function adc_bh_kalan_cig( $kalan ) { return 1 + intdiv( $kalan, 1800 ); }

/**
 * Tek hamle. $a = array( işlem, p1, p2 ), $t = hamlenin zamanı (sn).
 * Geçersizse false döner ve hiçbir şey değişmez.
 */
function adc_bh_uygula( &$s, $a, $t ) {
    $ok = adc_bh_hamle( $s, $a, $t );
    $l = adc_bh_sev( $s['xp'] ); // seviye atlayınca seviye başı 2 çiğ damlası
    if ( $l > $s['sevson'] ) { $s['cig'] += 2 * ( $l - $s['sevson'] ); $s['sevson'] = $l; }
    return $ok;
}
function adc_bh_hamle( &$s, $a, $t ) {
    $s['t'] = $t;
    adc_bh_hazirla( $s, $t );
    $v = adc_bh_veri();
    $op = is_array( $a ) && isset( $a[0] ) ? (string) $a[0] : '';
    $x = $a[1] ?? 0;
    $y = $a[2] ?? 0;
    $i = is_numeric( $x ) ? (int) $x : -1;
    $sx = is_string( $x ) ? $x : '';
    $sy = is_string( $y ) ? $y : '';
    $sev = adc_bh_sev( $s['xp'] );
    $plot = isset( $s['plot'][ $i ] ) ? $s['plot'][ $i ] : null;

    switch ( $op ) {
    case 'temizle':
        if ( ! $plot || 0 !== $plot['d'] ) { return false; }
        $s['plot'][ $i ]['d'] = 1;
        $m = adc_bh_zar( $s ) % 2 ? 'odun' : 'tas';
        adc_bh_env( $s, $m, 1 + $s['alet']['capa'] );
        $s['xp'] += 2; adc_bh_say( $s, 'temizle' );
        return true;
    case 'sur':
        if ( ! $plot || 1 !== $plot['d'] ) { return false; }
        $s['plot'][ $i ]['d'] = 2; $s['xp'] += 1; adc_bh_say( $s, 'sur' );
        return true;
    case 'ek':
        if ( ! $plot || 2 !== $plot['d'] || ! isset( $v['ekin'][ $sy ] ) ) { return false; }
        $e = $v['ekin'][ $sy ];
        $f = 'turp' === $sy ? min( $e['tohum'], $s['akce'] ) : $e['tohum']; // parası biten turp ekebilsin
        if ( $e['sev'] > $sev || ! adc_bh_ode( $s, $f ) ) { return false; }
        $s['plot'][ $i ] = array( 'd' => 3, 'e' => $sy, 'p' => 0, 'u' => 0, 'k' => $t, 'g' => 0 );
        adc_bh_say( $s, 'ek' );
        return true;
    case 'sula':
        if ( ! $plot || 3 !== $plot['d'] || $i < $s['fiskiye'] ) { return false; }
        adc_bh_oturt( $s, $i, $t );
        if ( $s['plot'][ $i ]['p'] >= adc_bh_gerek( $s, $plot['e'] ) || $plot['u'] - $t > intdiv( adc_bh_su_sure( $s, $plot['e'] ), 2 ) || 'yagmur' === adc_bh_hava_gun( adc_bh_gun( $t ) ) ) { return false; }
        $s['plot'][ $i ]['u'] = $t + adc_bh_su_sure( $s, $plot['e'] );
        adc_bh_say( $s, 'sula' );
        return true;
    case 'gubre':
        if ( ! $plot || 3 !== $plot['d'] || $plot['g'] || empty( $s['env']['gubre'] ) ) { return false; }
        adc_bh_env( $s, 'gubre', -1 );
        $s['plot'][ $i ]['g'] = 1;
        return true;
    case 'hasat':
        if ( ! $plot || 3 !== $plot['d'] || adc_bh_ilerleme( $s, $i, $t ) < adc_bh_gerek( $s, $plot['e'] ) ) { return false; }
        $id = $plot['e']; $e = $v['ekin'][ $id ];
        $usta = $s['usta'][ $id ] ?? 0;
        if ( adc_bh_dolu( $s ) + 1 > adc_bh_kap( $s ) ) { return false; }
        $q = 1 + $plot['g'];
        if ( adc_bh_zar( $s ) % 100 < $s['alet']['orak'] * 12 ) { $q++; }
        $q = min( $q, adc_bh_kap( $s ) - adc_bh_dolu( $s ) );
        adc_bh_env( $s, $id, $q );
        if ( adc_bh_zar( $s ) % 100 < ( $usta >= 400 ? 10 : 5 ) ) {
            adc_bh_kazan( $s, $e['deger'] * 5 );
            adc_bh_say( $s, 'altin' );
        }
        if ( adc_bh_zar( $s ) % 100 < 10 ) { adc_bh_env( $s, 'gubre', 1 ); }
        $s['xp'] += $e['xp'];
        $s['usta'][ $id ] = $usta + 1;
        adc_bh_say( $s, 'hasat' ); adc_bh_say( $s, 'h_' . $id );
        $bos = adc_bh_zar( $s ) % 100 < 12 ? 0 : 1; // bazen yerinde ot biter
        $s['plot'][ $i ] = array( 'd' => $bos, 'e' => '', 'p' => 0, 'u' => 0, 'k' => 0, 'g' => 0 );
        return true;
    case 'sat':
        $q = (int) $y;
        if ( $q < 1 || ( $s['env'][ $sx ] ?? 0 ) < $q || adc_bh_deger( $sx ) < 1 ) { return false; }
        $tut = intdiv( adc_bh_deger( $sx ) * $q * adc_bh_carpan( $s, $sx, $t ), 100 );
        adc_bh_env( $s, $sx, -$q );
        adc_bh_kazan( $s, $tut );
        adc_bh_say( $s, 'satis', $tut );
        return true;
    case 'parsel':
        $n = count( $s['plot'] ) - 6;
        if ( $n >= 30 || ! adc_bh_ode( $s, $v['parsel'][ $n ] ) ) { return false; }
        $s['plot'][] = array( 'd' => 0, 'e' => '', 'p' => 0, 'u' => 0, 'k' => 0, 'g' => 0 );
        adc_bh_say( $s, 'parsel' );
        return true;
    case 'alet':
        if ( ! isset( $v['alet'][ $sx ] ) ) { return false; }
        $al = $v['alet'][ $sx ]; $l = $s['alet'][ $sx ];
        if ( $l >= count( $al['fiyat'] ) || $al['sev'][ $l ] > $sev || ! adc_bh_ode( $s, $al['fiyat'][ $l ] ) ) { return false; }
        $s['alet'][ $sx ] = $l + 1;
        return true;
    case 'fiskiye':
        $f = $v['fiskiye'];
        if ( $s['fiskiye'] >= count( $s['plot'] ) || $f['sev'] > $sev || ! adc_bh_ode( $s, $f['taban'] + $f['artis'] * $s['fiskiye'] ) ) { return false; }
        $y2 = $s['fiskiye'];
        if ( 3 === $s['plot'][ $y2 ]['d'] ) { adc_bh_oturt( $s, $y2, $t ); }
        $s['fiskiye']++;
        return true;
    case 'hayvan':
        if ( ! isset( $v['hayvan'][ $sx ] ) ) { return false; }
        $h = $v['hayvan'][ $sx ];
        if ( $h['sev'] > $sev || count( $s['hayvan'][ $sx ] ?? array() ) >= $h['max'] || ! adc_bh_ode( $s, $h['fiyat'] * ( 1 + count( $s['hayvan'][ $sx ] ?? array() ) ) ) ) { return false; }
        $s['hayvan'][ $sx ][] = 0;
        return true;
    case 'yem':
        $j = (int) $y;
        if ( ! isset( $v['hayvan'][ $sx ], $s['hayvan'][ $sx ][ $j ] ) || $s['hayvan'][ $sx ][ $j ] ) { return false; }
        foreach ( $v['hayvan'][ $sx ]['yem'] as $k => $q ) { if ( ( $s['env'][ $k ] ?? 0 ) < $q ) { return false; } }
        foreach ( $v['hayvan'][ $sx ]['yem'] as $k => $q ) { adc_bh_env( $s, $k, -$q ); }
        $s['hayvan'][ $sx ][ $j ] = $t;
        return true;
    case 'topla':
        $j = (int) $y;
        if ( ! isset( $v['hayvan'][ $sx ], $s['hayvan'][ $sx ][ $j ] ) ) { return false; }
        $h = $v['hayvan'][ $sx ]; $b = $s['hayvan'][ $sx ][ $j ];
        if ( ! $b || $t - $b < $h['sure'] || adc_bh_dolu( $s ) + 1 > adc_bh_kap( $s ) ) { return false; }
        adc_bh_env( $s, $h['urun'], 1 );
        $s['hayvan'][ $sx ][ $j ] = 0;
        $s['xp'] += $h['xp'];
        adc_bh_say( $s, 'hayvanc' ); adc_bh_say( $s, 'h_' . $h['urun'] );
        return true;
    case 'kur':
        if ( ! isset( $v['atolye'][ $sx ] ) || isset( $s['ist'][ $sx ] ) ) { return false; }
        $k = $v['atolye'][ $sx ];
        if ( $k['sev'] > $sev || ! adc_bh_ode( $s, $k['fiyat'], 0, $k['odun'], $k['tas'] ) ) { return false; }
        $s['ist'][ $sx ] = array( 't' => 0, 'r' => '' );
        return true;
    case 'uret':
        if ( ! isset( $v['tarif'][ $sy ] ) || ! isset( $s['ist'][ $sx ] ) || $v['tarif'][ $sy ]['yer'] !== $sx || $s['ist'][ $sx ]['t'] ) { return false; }
        foreach ( $v['tarif'][ $sy ]['girdi'] as $k => $q ) { if ( ( $s['env'][ $k ] ?? 0 ) < $q ) { return false; } }
        foreach ( $v['tarif'][ $sy ]['girdi'] as $k => $q ) { adc_bh_env( $s, $k, -$q ); }
        $s['ist'][ $sx ] = array( 't' => $t, 'r' => $sy );
        return true;
    case 'al':
        if ( ! isset( $s['ist'][ $sx ] ) || ! $s['ist'][ $sx ]['t'] ) { return false; }
        $r = $s['ist'][ $sx ]['r']; $tr = $v['tarif'][ $r ];
        if ( $t - $s['ist'][ $sx ]['t'] < $tr['sure'] || adc_bh_dolu( $s ) + 1 > adc_bh_kap( $s ) ) { return false; }
        adc_bh_env( $s, $r, 1 );
        $s['ist'][ $sx ] = array( 't' => 0, 'r' => '' );
        $s['xp'] += $tr['xp'];
        adc_bh_say( $s, 'uret' ); adc_bh_say( $s, 'h_' . $r );
        return true;
    case 'hiz': // çiğ damlasıyla hemen bitir: ['hiz','p',parsel] | ['hiz','ist',atölye]
        if ( 'p' === $sx ) {
            $j = (int) $y;
            if ( ! isset( $s['plot'][ $j ] ) || 3 !== $s['plot'][ $j ]['d'] ) { return false; }
            $gerek = adc_bh_gerek( $s, $s['plot'][ $j ]['e'] );
            $kalan = $gerek - adc_bh_ilerleme( $s, $j, $t );
            if ( $kalan <= 0 || ! adc_bh_ode( $s, 0, adc_bh_kalan_cig( $kalan ) ) ) { return false; }
            $s['plot'][ $j ]['p'] = $gerek; $s['plot'][ $j ]['k'] = $t;
            return true;
        }
        if ( 'ist' === $sx && ! empty( $s['ist'][ $sy ]['t'] ) ) {
            $sure = $v['tarif'][ $s['ist'][ $sy ]['r'] ]['sure'];
            $kalan = $sure - ( $t - $s['ist'][ $sy ]['t'] );
            if ( $kalan <= 0 || ! adc_bh_ode( $s, 0, adc_bh_kalan_cig( $kalan ) ) ) { return false; }
            $s['ist'][ $sy ]['t'] = $t - $sure;
            return true;
        }
        return false;
    case 'teslim':
        if ( $i < 0 || $i > 2 || $s['sip'][ $i ]['bekle'] ) { return false; }
        $sp = $s['sip'][ $i ];
        foreach ( $sp['ist'] as $k => $q ) { if ( ( $s['env'][ $k ] ?? 0 ) < $q ) { return false; } }
        foreach ( $sp['ist'] as $k => $q ) { adc_bh_env( $s, $k, -$q ); }
        $tut = intdiv( $sp['akce'] * ( 100 + min( 25, intdiv( adc_bh_guzel( $s ), 40 ) ) ), 100 );
        adc_bh_kazan( $s, $tut );
        $s['xp'] += $sp['xp']; $s['cig'] += $sp['cig'];
        adc_bh_say( $s, 'teslim' );
        $s['sip'][ $i ] = adc_bh_siparis( $s, $i );
        return true;
    case 'gec':
        if ( $i < 0 || $i > 2 || $s['sip'][ $i ]['bekle'] ) { return false; }
        $s['sip'][ $i ]['bekle'] = $t + 300;
        return true;
    case 'gorev':
        $l = adc_bh_gorevler( $s, $t );
        if ( ! isset( $l[ $i ] ) || ! empty( $s['g']['al'][ 'g' . $i ] ) || ( $s['g']['c'][ $l[ $i ]['k'] ] ?? 0 ) < $l[ $i ]['hedef'] ) { return false; }
        $s['g']['al'][ 'g' . $i ] = 1;
        adc_bh_kazan( $s, 30 + 20 * $sev );
        $s['cig'] += 1; $s['xp'] += 10 + 3 * $sev;
        if ( count( $s['g']['al'] ) >= 3 ) { $s['cig'] += 3; adc_bh_say( $s, 'gorevgun' ); }
        return true;
    case 'gunluk': // günlük armağan: gün atlamak seriyi bozmaz
        if ( $s['g']['gelen'] ) { return false; }
        $s['g']['gelen'] = 1;
        $k = $s['gunsay'] % 7;
        $s['gunsay']++;
        if ( 0 === $k ) { adc_bh_kazan( $s, 40 + 10 * $sev ); }
        elseif ( 1 === $k ) { adc_bh_env( $s, 'gubre', 3 ); }
        elseif ( 2 === $k ) { $s['cig'] += 2; }
        elseif ( 3 === $k ) { adc_bh_env( $s, 'odun', 4 ); adc_bh_env( $s, 'tas', 4 ); }
        elseif ( 4 === $k ) { adc_bh_kazan( $s, 100 + 25 * $sev ); }
        elseif ( 5 === $k ) { adc_bh_env( $s, 'gubre', 5 ); }
        else { $s['cig'] += 8; }
        return true;
    case 'hediye': // köylüye hediye: ['hediye', köylü, ürün], köylü başı günde bir
        if ( ! isset( $v['npc'][ $sx ] ) || ! empty( $s['g']['hediye'][ $sx ] ) || empty( $s['env'][ $sy ] ) || adc_bh_deger( $sy ) < 1 ) { return false; }
        adc_bh_env( $s, $sy, -1 );
        $s['g']['hediye'][ $sx ] = 1;
        $s['dost'][ $sx ] = ( $s['dost'][ $sx ] ?? 0 ) + ( in_array( $sy, $v['npc'][ $sx ]['sever'], true ) ? 15 : 6 );
        $s['xp'] += 5;
        adc_bh_say( $s, 'hediye' );
        return true;
    case 'dost': // dostluk ödülü: ['dost', köylü, kalp 1|3|5]
        $k = (int) $y;
        if ( ! isset( $v['npc'][ $sx ] ) || ! in_array( $k, array( 1, 3, 5 ), true ) || ! empty( $s['dostal'][ $sx . $k ] ) || intdiv( $s['dost'][ $sx ] ?? 0, 30 ) < $k ) { return false; }
        $s['dostal'][ $sx . $k ] = 1;
        if ( 1 === $k ) { adc_bh_kazan( $s, 150 ); adc_bh_env( $s, 'gubre', 3 ); }
        elseif ( 3 === $k ) { $s['cig'] += 8; }
        else { $s['depo'][ 'h_' . $sx ] = ( $s['depo'][ 'h_' . $sx ] ?? 0 ) + 1; }
        return true;
    case 'bolum':
        $b = $v['bolum'][ $s['bolum'] ] ?? null;
        if ( ! $b ) { return false; }
        foreach ( $b['hedef'] as $h ) { if ( adc_bh_hedef( $s, $h ) < $h[2] ) { return false; } }
        adc_bh_kazan( $s, $b['akce'] );
        $s['cig'] += $b['cig'];
        $s['bolum']++;
        return true;
    case 'basar':
        if ( ! isset( $v['basar'][ $sx ] ) ) { return false; }
        $k = $s['basar'][ $sx ] ?? 0;
        if ( $k >= 3 || ( $s['n'][ $sx ] ?? 0 ) < $v['basar'][ $sx ][ $k ] ) { return false; }
        $s['basar'][ $sx ] = $k + 1;
        $s['cig'] += $v['basar_cig'][ $k ];
        return true;
    case 'susal':
        if ( ! isset( $v['sus'][ $sx ] ) || ! empty( $v['sus'][ $sx ]['ozel'] ) ) { return false; }
        if ( ! adc_bh_ode( $s, $v['sus'][ $sx ]['akce'] ?? 0, $v['sus'][ $sx ]['cig'] ?? 0 ) ) { return false; }
        $s['depo'][ $sx ] = ( $s['depo'][ $sx ] ?? 0 ) + 1;
        return true;
    case 'koy': // ['koy', yer, süs] ; süs '' ise kaldır
        if ( $i < 0 || $i > 23 ) { return false; }
        if ( '' !== $sy && empty( $s['depo'][ $sy ] ) ) { return false; }
        $eski = $s['sus'][ $i ];
        if ( '' === $sy && '' === $eski ) { return false; }
        if ( $eski ) { $s['depo'][ $eski ] = ( $s['depo'][ $eski ] ?? 0 ) + 1; }
        if ( $sy ) { $s['depo'][ $sy ]--; if ( $s['depo'][ $sy ] <= 0 ) { unset( $s['depo'][ $sy ] ); } }
        $s['sus'][ $i ] = $sy;
        return true;
    case 'ev':
        $n = $s['ev'] + 1;
        if ( ! isset( $v['ev'][ $n ] ) ) { return false; }
        $e = $v['ev'][ $n ];
        if ( ! adc_bh_ode( $s, $e['akce'], 0, $e['odun'], $e['tas'] ) ) { return false; }
        $s['ev'] = $n;
        return true;
    case 'tuccar': // Gezgin Mirza, sadece hafta sonu: ['tuccar', 'gubre'|'malzeme'|'kristal']
        $hg = ( adc_bh_gun( $t ) + 4 ) % 7; // 0 = Pazar, 6 = Cumartesi
        if ( 0 !== $hg && 6 !== $hg ) { return false; }
        if ( 'gubre' === $sx ) { if ( ! adc_bh_ode( $s, 0, 4 ) ) { return false; } adc_bh_env( $s, 'gubre', 8 ); return true; }
        if ( 'malzeme' === $sx ) { if ( ! adc_bh_ode( $s, 0, 6 ) ) { return false; } adc_bh_env( $s, 'odun', 10 ); adc_bh_env( $s, 'tas', 10 ); return true; }
        if ( 'kristal' === $sx ) { if ( ! adc_bh_ode( $s, 0, $v['sus']['kristal']['cig'] ) ) { return false; } $s['depo']['kristal'] = ( $s['depo']['kristal'] ?? 0 ) + 1; return true; }
        return false;
    case 'kedi':
        if ( $s['g']['kedi'] ) { return false; }
        $s['g']['kedi'] = 1;
        adc_bh_kazan( $s, 10 + 3 * $sev ); $s['xp'] += 3;
        return true;
    case 'kelebek':
        if ( $s['g']['kelebek'] >= 20 || $t - $s['g']['kt'] < 60 ) { return false; }
        $s['g']['kelebek']++; $s['g']['kt'] = $t;
        adc_bh_kazan( $s, 5 + 2 * $sev ); $s['xp'] += 2;
        if ( adc_bh_zar( $s ) % 100 < 8 ) { $s['cig'] += 1; }
        return true;
    }
    return false;
}
