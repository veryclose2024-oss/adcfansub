<?php

/**
 * Bahçem (Mini Games, yeni 2026-12-25) - çekirdek
 * Piksel çiftlik oyunu: ot temizle, toprağı sür, ek, sula, hasat et; sipariş, hayvan, atölye, köylüler,
 * 10 bölümlük hikâye (Dilek Ağacı), sıralama, komşu bahçe gezme ve kalp bırakma. Kendi parası: akçe + çiğ damlası.
 *
 * Akış sayfasını yormaz: sayfaya sadece kutucuk ve minik bir yükleyici girer. Oyunun kodu kutucuğa dokununca
 * admin-ajax'tan bir kez iner ve tarayıcıda saklanır. Oyun açıkken "Oyun modu" arkadaki sayfayı gizler.
 *
 * Kayıt sunucuda (meta adc_bh); her hamleyi sunucu kendi kurallarıyla yeniden uygular, puan tarayıcıdan alınmaz.
 * Snippet'ler: çekirdek (bu), veri, kurallar, görünüm, motor, çizim, ekran 1-4, rozet (bahcem*.php).
 * Kaynak: gelistirme/bahcem/ (build.py). Kod snippet'lerini elle değiştirme.
 * Diğer kayıtlar: meta adc_bh_rekor (XP), adc_bh_guzel, adc_bh_kalp, adc_bh_kalp_gun, adc_bh_odul, adc_bh_xp_gun;
 * option adc_bh_gunluk. Önek adc_bh_ / adc-bh.
 */

function adc_bh_ayar() {
    return apply_filters( 'adc_bh_ayar', array(
        'site_xp'  => 5,                                 // günün 3 görevini bitirene site XP'si (günde bir)
        'coin_sev' => array( 10 => 1, 20 => 2, 30 => 3 ), // bahçe seviyesi => ADCoin (üye başı bir kere)
        'coin_son' => 5,                                 // hikâyeyi bitirene ADCoin (bir kere)
    ) );
}
function adc_bh_hazir() { return function_exists( 'adc_bh_veri' ) && function_exists( 'adc_bh_uygula' ); }

function adc_bh_ikon( $px = 32 ) {
    $r = function( $x, $y, $w, $h, $c ) { return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="' . $c . '"/>'; };
    return '<svg width="' . (int) $px . '" height="' . (int) $px . '" viewBox="0 0 16 16" shape-rendering="crispEdges" aria-hidden="true" style="display:block;flex:none;">'
        . $r( 0, 0, 16, 16, '#a8dcff' ) . $r( 0, 9, 16, 7, '#8fd47a' ) . $r( 2, 11, 12, 4, '#8a5530' ) . $r( 2, 12, 12, 1, '#6e4022' )
        . $r( 7, 6, 2, 6, '#2c8a3c' ) . $r( 4, 5, 3, 2, '#7ddc5a' ) . $r( 9, 4, 3, 2, '#7ddc5a' ) . $r( 6, 2, 4, 4, '#ff2e6d' ) . $r( 7, 3, 2, 2, '#ffe14d' )
        . $r( 12, 1, 3, 3, '#ffcc00' ) . $r( 2, 9, 1, 2, '#2c8a3c' ) . $r( 13, 9, 1, 2, '#2c8a3c' )
        . '</svg>';
}

add_filter( 'adc_mini_oyunlar', function( $o ) {
    if ( adc_bh_hazir() ) { $o[] = array( 'id' => 'bahcem', 'ad' => 'Bahçem', 'ikon' => adc_bh_ikon( 32 ) ); }
    return $o;
} );
add_filter( 'adc_oyun_modu_kokleri', function( $k ) { $k[] = 'adc-bh'; return $k; } );
add_filter( 'adc_oyun_duyuru_oyunlar', function( $o ) {
    $o['bahcem'] = array( 'ad' => 'Bahçem', 'meta' => 'adc_bh_rekor', 'rekor' => false );
    return $o;
} );
add_filter( 'adc_hg_oyunlar', function( $o ) {
    $o['bahcem'] = array( 'ad' => 'Bahçem', 'gunluk' => 'adc_bh_gunluk', 'alan' => 'skorlar', 'ikon' => 'adc_bh_pro_ikon' );
    return $o;
} );
add_filter( 'adc_uk_oyunlar', function( $o ) {
    $o['bahcem'] = array( 'ad' => '🌱 Bahçem', 'meta' => 'adc_bh_rekor', 'birim' => 'bahçe XP', 'ek' => array(), 'gunluk' => 'adc_bh_gunluk', 'onbellek' => 'adc_bh_pro_ilk3' );
    return $o;
} );
add_filter( 'adc_oa_oyunlar', function( $o ) {
    $o['bahcem'] = array( 'ad' => '🌱 Bahçem', 'hg' => 'bahcem', 'fn' => 'adc_bh_ayar', 'meta' => 'adc_bh_rekor', 'ajax' => array( 'adc_bh_ac' ) );
    return $o;
} );
add_filter( 'adc_coin_kazanma', function( $l ) {
    $l[] = array( 'sira' => 40, 'ikon' => '🌱', 'baslik' => 'Bahçem', 'yazi' => 'Bahçe seviyen 10, 20 ve 30 olunca 1, 2 ve 3 ADCoin; hikâyeyi bitirince 5 ADCoin (birer kez).' );
    return $l;
} );

/* ===== Yükleyici: akışta sadece bu kadar ===== */
add_action( 'wp_footer', function() {
    if ( ! function_exists( 'bp_is_activity_directory' ) || ! bp_is_activity_directory() || ! adc_bh_hazir() ) { return; }
    $parcalar = apply_filters( 'adc_bh_js', array() );
    if ( count( $parcalar ) < 7 ) { return; }
    $v = array(
        'ajax'  => admin_url( 'admin-ajax.php' ),
        'kod'   => add_query_arg( array( 'action' => 'adc_bh_kod', 'v' => substr( md5( implode( '', $parcalar ) ), 0, 10 ) ), admin_url( 'admin-ajax.php' ) ),
        'giris' => wp_login_url( home_url( '/' ) ),
    );
    echo '<style>.adc-mg-oyunlar .adc-mg-oyun[data-adc-oyun="bahcem"]{--r:#dcffd2;--g:#2c8a3c;}</style>';
    echo '<script>(function(){window.adcBH=' . wp_json_encode( $v ) . ';var y=0;'
        . 'function ac(){if(window.BH&&BH.ac){BH.ac();return;}if(y)return;y=1;var s=document.createElement("script");s.src=adcBH.kod;'
        . 's.onload=function(){y=0;if(window.BH&&BH.ac)BH.ac();};s.onerror=function(){y=0;alert("Bahçem yüklenemedi, tekrar dene.");};document.body.appendChild(s);}'
        . 'document.addEventListener("click",function(e){var a=e.target.closest?e.target.closest("[data-adc-oyun=\'bahcem\']"):null;if(a){e.preventDefault();ac();}});'
        . 'if(location.hash==="#bahcem")ac();})();</script>';
} );

function adc_bh_kod_ver() {
    $p = apply_filters( 'adc_bh_js', array() );
    ksort( $p );
    header_remove( 'Expires' );
    header_remove( 'Pragma' );
    header( 'Content-Type: application/javascript; charset=utf-8' );
    header( 'Cache-Control: public, max-age=31536000, immutable' );
    echo implode( "\n", $p );
    exit;
}
add_action( 'wp_ajax_adc_bh_kod', 'adc_bh_kod_ver' );
add_action( 'wp_ajax_nopriv_adc_bh_kod', 'adc_bh_kod_ver' );

/* ===== Kayıt ===== */
function adc_bh_kayit( $uid ) {
    $k = get_user_meta( (int) $uid, 'adc_bh', true );
    return is_array( $k ) && isset( $k['s'], $k['surum'] ) ? $k : null;
}
// Aynı üyenin iki isteği aynı anda kaydı yazmasın
function adc_bh_kilitle( $uid ) {
    $ad = 'adc_bh_kilit_' . (int) $uid;
    if ( add_option( $ad, time(), '', false ) ) { return true; }
    if ( time() - (int) get_option( $ad ) > 15 ) { delete_option( $ad ); return add_option( $ad, time(), '', false ); }
    return false;
}
function adc_bh_coz( $uid ) { delete_option( 'adc_bh_kilit_' . (int) $uid ); }

function adc_bh_gunluk_tablo() {
    $g = get_option( 'adc_bh_gunluk' );
    if ( ! is_array( $g ) || ! isset( $g['tarih'], $g['skorlar'] ) || $g['tarih'] !== current_time( 'Y-m-d' ) ) {
        $g = array( 'tarih' => current_time( 'Y-m-d' ), 'skorlar' => array() );
    }
    return $g;
}

/* ===== Sıralama ===== */
function adc_bh_satir( $uid, $p ) {
    $u = get_userdata( (int) $uid );
    if ( ! $u ) { return null; }
    return array( 'uid' => (int) $u->ID, 'ad' => $u->display_name, 'resim' => get_avatar_url( $u->ID, array( 'size' => 56 ) ), 'p' => (int) $p, 'ben' => $u->ID === get_current_user_id() );
}
function adc_bh_tablo() {
    global $wpdb;
    $t = array( 'gun' => array() );
    $gun = adc_bh_gunluk_tablo()['skorlar'];
    arsort( $gun );
    foreach ( array_slice( $gun, 0, 10, true ) as $uid => $p ) { $s = adc_bh_satir( $uid, $p ); if ( $s ) { $t['gun'][] = $s; } }
    foreach ( array( 'usta' => 'adc_bh_rekor', 'guzel' => 'adc_bh_guzel', 'kalp' => 'adc_bh_kalp' ) as $ad => $meta ) {
        $t[ $ad ] = array();
        foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT user_id, CAST( meta_value AS UNSIGNED ) AS p FROM {$wpdb->usermeta} WHERE meta_key = %s AND CAST( meta_value AS UNSIGNED ) > 0 ORDER BY p DESC, user_id ASC LIMIT 10", $meta ) ) as $r ) {
            $s = adc_bh_satir( $r->user_id, $r->p ); if ( $s ) { $t[ $ad ][] = $s; }
        }
    }
    return $t;
}

/* ===== Ajax ===== */
function adc_bh_ac() {
    if ( ! adc_bh_hazir() ) { wp_send_json_error(); }
    $uid = get_current_user_id();
    $s = null; $surum = 0; $ilk = false;
    if ( $uid ) {
        $k = adc_bh_kayit( $uid );
        if ( ! $k ) {
            $s = adc_bh_yeni( wp_rand( 1, 90000 ), time() );
            adc_bh_hazirla( $s, time() );
            $k = array( 'surum' => 1, 's' => $s );
            update_user_meta( $uid, 'adc_bh', $k );
            $ilk = true;
        }
        $s = $k['s']; $surum = $k['surum'];
    }
    nocache_headers();
    wp_send_json_success( array(
        'uid' => $uid, 'nonce' => $uid ? wp_create_nonce( 'adc_bh' ) : '', 'veri' => adc_bh_veri(),
        's' => $s, 'surum' => $surum, 'ilk' => $ilk, 'simdi' => time(), 'tablo' => adc_bh_tablo(),
    ) );
}
add_action( 'wp_ajax_adc_bh_ac', 'adc_bh_ac' );
add_action( 'wp_ajax_nopriv_adc_bh_ac', 'adc_bh_ac' );

// Hamle paketi: [ [zaman, işlem, p1, p2], ... ]
add_action( 'wp_ajax_adc_bh_is', function() {
    check_ajax_referer( 'adc_bh', 'n' );
    if ( ! adc_bh_hazir() ) { wp_send_json_error(); }
    $uid = get_current_user_id();
    $h = json_decode( wp_unslash( $_POST['h'] ?? '' ), true );
    if ( ! is_array( $h ) ) { wp_send_json_error(); }
    if ( ! adc_bh_kilitle( $uid ) ) { wp_send_json_error( 'mesgul' ); }
    wp_cache_delete( $uid, 'user_meta' );
    $k = adc_bh_kayit( $uid );
    if ( ! $k ) { adc_bh_coz( $uid ); wp_send_json_error(); }
    $now = time();
    if ( absint( $_POST['surum'] ?? 0 ) !== (int) $k['surum'] ) {
        adc_bh_coz( $uid );
        wp_send_json_success( array( 's' => $k['s'], 'surum' => $k['surum'], 'simdi' => $now, 'cakisma' => true ) );
    }
    $s = $k['s'];
    foreach ( array_slice( $h, 0, 150 ) as $x ) {
        if ( ! is_array( $x ) || count( $x ) < 2 ) { continue; }
        // Zaman tarayıcıdan gelir ama geriye gidemez, ileriye geçemez
        $t = max( (int) $s['t'], min( $now + 3, max( $now - 90, (int) $x[0] ) ) );
        adc_bh_uygula( $s, array_slice( $x, 1, 3 ), $t );
    }
    $surum = (int) $k['surum'] + 1;
    update_user_meta( $uid, 'adc_bh', array( 'surum' => $surum, 's' => $s ) );
    update_user_meta( $uid, 'adc_bh_rekor', (int) $s['xp'] );
    update_user_meta( $uid, 'adc_bh_guzel', (int) adc_bh_guzel( $s ) );
    $mesaj = adc_bh_oduller( $uid, $s );
    adc_bh_coz( $uid );

    $bugun = (int) ( $s['g']['c']['para'] ?? 0 );
    if ( $bugun > 0 && $s['g']['gun'] === adc_bh_gun( $now ) ) {
        $g = adc_bh_gunluk_tablo();
        if ( ! isset( $g['skorlar'][ $uid ] ) || $bugun > $g['skorlar'][ $uid ] ) { $g['skorlar'][ $uid ] = $bugun; update_option( 'adc_bh_gunluk', $g, false ); }
    }
    wp_send_json_success( array( 's' => $s, 'surum' => $surum, 'simdi' => $now, 'mesaj' => $mesaj ) );
} );

// ADCoin ve site XP'si: sadece sunucudaki kayda bakarak
function adc_bh_oduller( $uid, $s ) {
    $ay = adc_bh_ayar(); $m = array();
    if ( function_exists( 'adc_coin_ekle' ) ) {
        $al = get_user_meta( $uid, 'adc_bh_odul', true );
        $al = is_array( $al ) ? $al : array();
        $once = count( $al );
        $sev = adc_bh_sev( $s['xp'] );
        $liste = array();
        foreach ( $ay['coin_sev'] as $l => $c ) { if ( $sev >= $l ) { $liste[ 'sev' . $l ] = array( $c, $l . '. seviye' ); } }
        if ( $s['bolum'] >= count( adc_bh_veri()['bolum'] ) ) { $liste['son'] = array( $ay['coin_son'], 'Dilek Ağacı' ); }
        foreach ( $liste as $id => $o ) {
            if ( in_array( $id, $al, true ) ) { continue; }
            $al[] = $id;
            update_user_meta( $uid, 'adc_bh_odul', $al );
            adc_coin_ekle( $uid, $o[0], 'Bahçem: ' . $o[1], array( 'kaynak' => 'oyun' ) );
            $m[] = '🪙 +' . $o[0] . ' ADCoin (' . $o[1] . ')';
        }
    }
    if ( count( $s['g']['al'] ?? array() ) >= 3 && function_exists( 'adc_xp_ver' ) && get_user_meta( $uid, 'adc_bh_xp_gun', true ) !== current_time( 'Y-m-d' ) ) {
        update_user_meta( $uid, 'adc_bh_xp_gun', current_time( 'Y-m-d' ) );
        adc_xp_ver( $uid, (int) $ay['site_xp'] );
        $m[] = '⭐ +' . (int) $ay['site_xp'] . ' site XP';
    }
    return $m;
}

function adc_bh_tablo_ajax() { wp_send_json_success( adc_bh_tablo() ); }
add_action( 'wp_ajax_adc_bh_tablo', 'adc_bh_tablo_ajax' );
add_action( 'wp_ajax_nopriv_adc_bh_tablo', 'adc_bh_tablo_ajax' );

/* ===== Komşu bahçe ===== */
function adc_bh_kalp_verdim( $ben, $uid ) {
    $k = get_user_meta( $ben, 'adc_bh_kalp_gun', true );
    return is_array( $k ) && ( $k['gun'] ?? '' ) === current_time( 'Y-m-d' ) && in_array( (int) $uid, $k['ids'], true );
}
function adc_bh_ziyaret() {
    $uid = absint( $_POST['uid'] ?? 0 );
    $u = $uid ? get_userdata( $uid ) : null;
    $k = $u ? adc_bh_kayit( $uid ) : null;
    if ( ! $k || ! adc_bh_hazir() ) { wp_send_json_error(); }
    $s = $k['s'];
    $ben = get_current_user_id();
    wp_send_json_success( array(
        'ad' => $u->display_name, 'kalp' => (int) get_user_meta( $uid, 'adc_bh_kalp', true ),
        'ben' => $ben === $uid, 'verdim' => $ben ? adc_bh_kalp_verdim( $ben, $uid ) : false,
        // sadece bahçenin görünen kısmı
        's' => array(
            'xp' => $s['xp'], 'plot' => $s['plot'], 'sus' => $s['sus'], 'ev' => $s['ev'], 'hayvan' => $s['hayvan'], 'ist' => $s['ist'],
            'bolum' => $s['bolum'], 'usta' => $s['usta'], 'fiskiye' => $s['fiskiye'], 'alet' => $s['alet'], 'env' => array(), 'n' => array(),
            'g' => array( 'gun' => 0 ), 'sip' => array(), 'depo' => array(), 'dost' => array(), 'dostal' => array(), 'basar' => array(),
        ),
    ) );
}
add_action( 'wp_ajax_adc_bh_ziyaret', 'adc_bh_ziyaret' );
add_action( 'wp_ajax_nopriv_adc_bh_ziyaret', 'adc_bh_ziyaret' );

add_action( 'wp_ajax_adc_bh_kalp', function() {
    check_ajax_referer( 'adc_bh', 'n' );
    $ben = get_current_user_id();
    $uid = absint( $_POST['uid'] ?? 0 );
    if ( ! $uid || $uid === $ben || ! adc_bh_kayit( $uid ) || adc_bh_kalp_verdim( $ben, $uid ) ) { wp_send_json_error(); }
    $k = get_user_meta( $ben, 'adc_bh_kalp_gun', true );
    if ( ! is_array( $k ) || ( $k['gun'] ?? '' ) !== current_time( 'Y-m-d' ) ) { $k = array( 'gun' => current_time( 'Y-m-d' ), 'ids' => array() ); }
    $k['ids'][] = $uid;
    update_user_meta( $ben, 'adc_bh_kalp_gun', $k );
    $n = (int) get_user_meta( $uid, 'adc_bh_kalp', true ) + 1;
    update_user_meta( $uid, 'adc_bh_kalp', $n );
    wp_send_json_success( array( 'kalp' => $n ) );
} );
