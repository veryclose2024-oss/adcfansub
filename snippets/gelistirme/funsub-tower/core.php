<?php

/**
 * Funsub Tower (Mini Games, yeni 2026-12-23) - çekirdek
 * Kule savunma: sitenin logosunu taşıyan Funsub Kalesi'ni spam, trol ve spoiler ordusundan koru.
 * 15 bölüm (3 dünya, Kolay/Normal/Zor), 6 birim (her birinde 2 uzmanlık), 3 yetenek, Atölye, Günün Nöbeti,
 * Sonsuz Nöbet, haftalık topluluk hedefi.
 *
 * Akış sayfasını yormaz: sayfaya sadece kutucuk ve minik bir yükleyici girer. Oyunun kodu (veri, motor, çizim,
 * ekran snippet'leri) kutucuğa dokununca admin-ajax'tan bir kez iner, tarayıcıda saklanır.
 *
 * Bu snippet: ayarlar, kutucuk, yükleyici, kayıt, sunucu kontrolü, sıralama, XP, ADCoin, diğer snippet'lere kayıt.
 * Snippet'ler: çekirdek (bu), veri, motor, çizim, ekran 1, ekran 2, mağaza, rozet (funsub-tower*.php).
 * Kaynak: gelistirme/funsub-tower/ (build.py). Kod snippet'lerini elle değiştirme.
 * Kayıtlar: meta adc_ft (yıldız, taç, atölye, toplam düşman), adc_ft_rekor (Sonsuz), adc_ft_sayac, adc_ft_basla,
 * adc_ft_odul, adc_ft_xp_gun; option adc_ft_gunluk, adc_ft_topluluk. Önek adc_ft_ / adc-ft.
 */

function adc_ft_ayar() {
    return apply_filters( 'adc_ft_ayar', array(
        'xp'     => 5,     // Günün Nöbeti'nde 8. dalgayı geçene günde bir kez
        'hedef'  => 25000, // haftalık topluluk hedefi (herkesin durdurduğu düşman)
        'odul'   => array( 4 => 1, 9 => 2, 14 => 3 ), // bölüm dizini => ADCoin (üye başı bir kere): 5, 10, 15
        'dalga'  => array( 6, 7, 8, 9, 10, 9, 10, 11, 11, 12, 12, 12, 13, 13, 15 ), // veri snippet'iyle aynı
    ) );
}

function adc_ft_ikon( $px = 32 ) {
    $r = function( $x, $y, $w, $h, $c ) { return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="' . $c . '"/>'; };
    return '<svg width="' . (int) $px . '" height="' . (int) $px . '" viewBox="0 0 16 16" shape-rendering="crispEdges" aria-hidden="true" style="display:block;flex:none;">'
        . $r( 0, 0, 16, 16, '#93b7ff' ) . $r( 0, 13, 16, 3, '#6fd07a' )
        . $r( 1, 6, 4, 8, '#e9e4ff' ) . $r( 11, 6, 4, 8, '#e9e4ff' ) . $r( 4, 8, 8, 6, '#c8bdf5' )
        . $r( 2, 3, 2, 1, '#0000ee' ) . $r( 1, 4, 4, 2, '#0000ee' ) . $r( 12, 3, 2, 1, '#0000ee' ) . $r( 11, 4, 4, 2, '#0000ee' )
        . $r( 3, 1, 1, 2, '#241c4a' ) . $r( 4, 1, 3, 2, '#ff2bd6' ) . $r( 13, 1, 1, 2, '#241c4a' ) . $r( 14, 1, 2, 2, '#ff2bd6' )
        . $r( 5, 6, 6, 5, '#d36be6' ) . $r( 6, 7, 4, 3, '#fff' ) . $r( 7, 8, 2, 1, '#000' )
        . $r( 7, 11, 2, 3, '#6b4326' )
        . '</svg>';
}

add_filter( 'adc_mini_oyunlar', function( $o ) {
    $o[] = array( 'id' => 'funsub-tower', 'ad' => 'Funsub Tower', 'ikon' => adc_ft_ikon( 32 ) );
    return $o;
} );
add_filter( 'adc_oyun_modu_kokleri', function( $k ) { $k[] = 'adc-ft'; return $k; } );
add_filter( 'adc_oyun_duyuru_oyunlar', function( $o ) {
    $o['funsub-tower'] = array( 'ad' => 'Funsub Tower', 'meta' => 'adc_ft_rekor', 'rekor' => true );
    return $o;
} );
add_filter( 'adc_hg_oyunlar', function( $o ) {
    $o['funsubtower'] = array( 'ad' => 'Funsub Tower', 'gunluk' => 'adc_ft_gunluk', 'alan' => 'skorlar', 'ikon' => 'adc_ft_pro_ikon' );
    return $o;
} );
add_filter( 'adc_uk_oyunlar', function( $o ) {
    $o['funsubtower'] = array( 'ad' => '🏰 Funsub Tower', 'meta' => 'adc_ft_rekor', 'birim' => 'Sonsuz rekoru', 'ek' => array(), 'gunluk' => 'adc_ft_gunluk', 'onbellek' => 'adc_ft_pro_ilk3' );
    return $o;
} );
add_filter( 'adc_oa_oyunlar', function( $o ) {
    $o['funsub-tower'] = array( 'ad' => '🏰 Funsub Tower', 'hg' => 'funsubtower', 'fn' => 'adc_ft_ayar', 'meta' => 'adc_ft', 'sayac' => array( 'adc_ft_sayac', '' ), 'ajax' => array( 'adc_ft_basla' ) );
    return $o;
} );
add_filter( 'adc_tzs_oyunlar', function( $o ) {
    $o['funsubtower'] = array( 'ad' => '🏰 Funsub Tower', 'fn' => 'adc_ft_ayar', 'k' => array( 'adc_ft_rekor' => 'buyuk' ), 'onbellek' => 'adc_ft_pro_ilk3', 'not' => 'Sonsuz Nöbet rekorları (bölüm yıldızları ve atölye kalır)' );
    return $o;
} );
add_filter( 'adc_coin_kazanma', function( $l ) {
    $l[] = array( 'sira' => 40, 'ikon' => '🏰', 'baslik' => 'Funsub Tower', 'yazi' => '5., 10. ve 15. bölümü ilk geçişinde 1, 2 ve 3 ADCoin. Haftalık mini oyun sıralamasına girersen haftalık ödül de var.' );
    return $l;
} );

/* ===== Yükleyici: akışta sadece bu kadar ===== */
add_action( 'wp_footer', function() {
    if ( ! function_exists( 'bp_is_activity_directory' ) || ! bp_is_activity_directory() ) { return; }
    $parcalar = apply_filters( 'adc_ft_js', array() );
    if ( ! $parcalar ) { return; }
    $v = array(
        'ajax'  => admin_url( 'admin-ajax.php' ),
        'kod'   => add_query_arg( array( 'action' => 'adc_ft_kod', 'v' => substr( md5( implode( '', $parcalar ) ), 0, 10 ) ), admin_url( 'admin-ajax.php' ) ),
        'logo'  => (string) get_site_icon_url( 192 ),
        'giris' => wp_login_url( home_url( '/' ) ),
    );
    echo '<style>.adc-mg-oyunlar .adc-mg-oyun[data-adc-oyun="funsub-tower"]{--r:#e4ecff;--g:#d36be6;}</style>';
    echo '<script>(function(){window.adcFT=' . wp_json_encode( $v ) . ';var y=0;'
        . 'function ac(){if(window.FT&&FT.ac){FT.ac();return;}if(y)return;y=1;var s=document.createElement("script");s.src=adcFT.kod;'
        . 's.onload=function(){y=0;if(window.FT&&FT.ac)FT.ac();};s.onerror=function(){y=0;alert("Funsub Tower yüklenemedi, tekrar dene.");};document.body.appendChild(s);}'
        . 'document.addEventListener("click",function(e){var a=e.target.closest?e.target.closest("[data-adc-oyun=\'funsub-tower\']"):null;if(a){e.preventDefault();ac();}});'
        . 'if(location.hash==="#funsub-tower")ac();})();</script>';
} );

function adc_ft_kod_ver() {
    $p = apply_filters( 'adc_ft_js', array() );
    ksort( $p );
    header_remove( 'Expires' );
    header_remove( 'Pragma' );
    header( 'Content-Type: application/javascript; charset=utf-8' );
    header( 'Cache-Control: public, max-age=31536000, immutable' );
    echo implode( "\n", $p );
    exit;
}
add_action( 'wp_ajax_adc_ft_kod', 'adc_ft_kod_ver' );
add_action( 'wp_ajax_nopriv_adc_ft_kod', 'adc_ft_kod_ver' );

/* ===== Kayıt ===== */
function adc_ft_kayit( $uid ) {
    $k = get_user_meta( (int) $uid, 'adc_ft', true );
    $k = is_array( $k ) ? $k : array();
    $y = array(); $z = array();
    for ( $i = 0; $i < 15; $i++ ) { $y[] = isset( $k['y'][ $i ] ) ? (int) $k['y'][ $i ] : 0; $z[] = empty( $k['z'][ $i ] ) ? 0 : 1; }
    return array( 'y' => $y, 'z' => $z, 'a' => isset( $k['a'] ) && is_array( $k['a'] ) ? $k['a'] : array(), 'k' => isset( $k['k'] ) ? (int) $k['k'] : 0 );
}
function adc_ft_gunluk() {
    $g = get_option( 'adc_ft_gunluk' );
    if ( ! is_array( $g ) || ! isset( $g['tarih'], $g['skorlar'] ) || $g['tarih'] !== current_time( 'Y-m-d' ) ) {
        $g = array( 'tarih' => current_time( 'Y-m-d' ), 'skorlar' => array() );
    }
    return $g;
}
function adc_ft_topluluk( $ekle = 0 ) {
    $t = get_option( 'adc_ft_topluluk' );
    $hafta = current_time( 'o-W' );
    if ( ! is_array( $t ) || ! isset( $t['hafta'] ) || $t['hafta'] !== $hafta ) { $t = array( 'hafta' => $hafta, 'n' => 0 ); }
    if ( $ekle > 0 ) { $t['n'] += $ekle; update_option( 'adc_ft_topluluk', $t, false ); }
    $hedef = (int) adc_ft_ayar()['hedef'];
    return array( 'n' => (int) $t['n'], 'hedef' => $hedef, 'tamam' => $t['n'] >= $hedef );
}

/* ===== Sıralama ===== */
function adc_ft_satir( $uid, $p ) {
    $u = get_userdata( (int) $uid );
    if ( ! $u ) { return null; }
    return array( 'ad' => $u->display_name, 'resim' => get_avatar_url( $u->ID, array( 'size' => 56 ) ), 'p' => (int) $p, 'ben' => $u->ID === get_current_user_id() );
}
function adc_ft_tablo() {
    global $wpdb;
    $gun = adc_ft_gunluk()['skorlar'];
    arsort( $gun );
    $b = array();
    foreach ( array_slice( $gun, 0, 10, true ) as $uid => $p ) { $s = adc_ft_satir( $uid, $p ); if ( $s ) { $b[] = $s; } }
    $g = array();
    foreach ( $wpdb->get_results( "SELECT user_id, CAST( meta_value AS UNSIGNED ) AS p FROM {$wpdb->usermeta} WHERE meta_key = 'adc_ft_rekor' AND CAST( meta_value AS UNSIGNED ) > 0 ORDER BY p DESC, user_id ASC LIMIT 10" ) as $r ) {
        $s = adc_ft_satir( $r->user_id, $r->p ); if ( $s ) { $g[] = $s; }
    }
    return array( 'gun' => $b, 'genel' => $g );
}

function adc_ft_gunun() {
    $h = abs( crc32( 'ft' . current_time( 'Y-m-d' ) ) );
    return array( 'bolum' => $h % 13, 'tohum' => 1 + $h % 99991 );
}

/* ===== Ajax ===== */
function adc_ft_ac() {
    $uid = get_current_user_id();
    $koz = array();
    foreach ( array( 'altin', 'neon', 'kalp', 'fisek' ) as $k ) { $koz[ $k ] = $uid && function_exists( 'adc_bk_aktif_mi' ) && adc_bk_aktif_mi( $uid, 'ft_' . $k ) ? 1 : 0; }
    $odul = $uid ? get_user_meta( $uid, 'adc_ft_odul', true ) : array();
    $ay = adc_ft_ayar();
    wp_send_json_success( array(
        'uid'      => $uid,
        'nonce'    => $uid ? wp_create_nonce( 'adc_ft' ) : '',
        'ad'       => $uid ? wp_get_current_user()->display_name : '',
        'kayit'    => $uid ? adc_ft_kayit( $uid ) : null,
        'rekor'    => $uid ? (int) get_user_meta( $uid, 'adc_ft_rekor', true ) : 0,
        'odul'     => is_array( $odul ) ? $odul : array(),
        'gun'      => adc_ft_gunun(),
        'xp'       => function_exists( 'adc_xp_ver' ) ? (int) $ay['xp'] : 0,
        'coin'     => function_exists( 'adc_coin_ekle' ) ? 1 : 0,
        'kozmetik' => $koz,
        'topluluk' => adc_ft_topluluk(),
        'tablo'    => adc_ft_tablo(),
    ) );
}
add_action( 'wp_ajax_adc_ft_ac', 'adc_ft_ac' );
add_action( 'wp_ajax_nopriv_adc_ft_ac', 'adc_ft_ac' );

add_action( 'wp_ajax_adc_ft_basla', function() {
    check_ajax_referer( 'adc_ft', 'n' );
    $mod = isset( $_POST['mod'] ) ? sanitize_key( $_POST['mod'] ) : '';
    if ( ! in_array( $mod, array( 'bolum', 'gunluk', 'sonsuz' ), true ) ) { wp_send_json_error(); }
    $jeton = wp_generate_password( 12, false );
    update_user_meta( get_current_user_id(), 'adc_ft_basla', array(
        'j'     => $jeton,
        't'     => time(),
        'mod'   => $mod,
        'bolum' => min( 14, absint( $_POST['bolum'] ?? 0 ) ),
        'z'     => min( 2, absint( $_POST['zorluk'] ?? 1 ) ),
        'gun'   => current_time( 'Y-m-d' ),
    ) );
    wp_send_json_success( array( 'jeton' => $jeton ) );
} );

add_action( 'wp_ajax_adc_ft_atolye', function() {
    check_ajax_referer( 'adc_ft', 'n' );
    $uid = get_current_user_id();
    $k = adc_ft_kayit( $uid );
    $a = json_decode( wp_unslash( $_POST['a'] ?? '{}' ), true );
    $yeni = array(); $tutar = 0;
    foreach ( array( 'ok', 'top', 'buyu', 'altin', 'kale', 'yet' ) as $id ) {
        $s = isset( $a[ $id ] ) ? max( 0, min( 3, (int) $a[ $id ] ) ) : 0;
        if ( $s ) { $yeni[ $id ] = $s; $tutar += array( 0, 1, 3, 6 )[ $s ]; }
    }
    if ( $tutar > array_sum( $k['y'] ) ) { wp_send_json_error(); }
    $k['a'] = $yeni;
    update_user_meta( $uid, 'adc_ft', $k );
    wp_send_json_success();
} );

add_action( 'wp_ajax_adc_ft_bitti', function() {
    check_ajax_referer( 'adc_ft', 'n' );
    $uid = get_current_user_id();
    $b = get_user_meta( $uid, 'adc_ft_basla', true );
    $jeton = isset( $_POST['jeton'] ) ? sanitize_text_field( wp_unslash( $_POST['jeton'] ) ) : '';
    $olmaz = function() { wp_send_json_success( array( 'sayildi' => false ) ); };
    if ( ! is_array( $b ) || '' === $jeton || $b['j'] !== $jeton ) { $olmaz(); }
    // Aynı oyun iki kere sayılmasın (çift istek)
    if ( ! delete_user_meta( $uid, 'adc_ft_basla' ) ) { $olmaz(); }
    $ay      = adc_ft_ayar();
    $mod     = $b['mod'];
    $bolum   = (int) $b['bolum'];
    $kazandi = ! empty( $_POST['kazandi'] ) && 'sonsuz' !== $mod;
    $dalga   = absint( $_POST['dalga'] ?? 0 );
    $olen    = absint( $_POST['oldurulen'] ?? 0 );
    $can     = min( 29, absint( $_POST['can'] ?? 0 ) );
    $enfazla = 'sonsuz' === $mod ? 200 : ( 'gunluk' === $mod ? 12 : $ay['dalga'][ $bolum ] );
    // Makul sınırlar. Sonsuz'da dalgalar büyüdükçe kalabalık kareyle artar (60. dalgada toplam ~10.000 düşman,
    // patronların çağırdıkları hariç); eski "dalga x 90" sınırı yüksek skorları reddediyordu (2026-12-24).
    if ( $dalga < 1 || $dalga > $enfazla || $olen > $dalga * $dalga * 10 + $dalga * 90 + 500 || time() - (int) $b['t'] < $dalga * 2 || ( $kazandi && ( $dalga !== $enfazla || $can < 1 ) ) ) { $olmaz(); }

    $mesaj = array();
    $k = adc_ft_kayit( $uid );
    $k['k'] += $olen;
    update_user_meta( $uid, 'adc_ft_sayac', (int) get_user_meta( $uid, 'adc_ft_sayac', true ) + 1 );
    $gecilen = $kazandi ? $dalga : max( 0, $dalga - 1 );
    $puan = $gecilen * 100 + $olen * 5 + ( $kazandi ? $can * 50 : 0 );

    if ( 'bolum' === $mod && $kazandi && ( 0 === $bolum || $k['y'][ $bolum - 1 ] > 0 ) ) {
        $o = $can / ( 20 + 3 * min( 3, (int) ( $k['a']['kale'] ?? 0 ) ) );
        $yildiz = $o >= 0.9 ? 3 : ( $o >= 0.5 ? 2 : 1 );
        if ( 0 === (int) $b['z'] ) { $yildiz = min( 2, $yildiz ); }
        if ( $yildiz > $k['y'][ $bolum ] ) { $mesaj[] = '★ +' . ( $yildiz - $k['y'][ $bolum ] ) . ' yıldız (Atölye\'de harca)'; $k['y'][ $bolum ] = $yildiz; }
        if ( 2 === (int) $b['z'] && ! $k['z'][ $bolum ] ) { $k['z'][ $bolum ] = 1; $mesaj[] = '👑 Zor tacı kazandın!'; }
        if ( isset( $ay['odul'][ $bolum ] ) && function_exists( 'adc_coin_ekle' ) ) {
            $alinan = get_user_meta( $uid, 'adc_ft_odul', true );
            $alinan = is_array( $alinan ) ? $alinan : array();
            if ( ! in_array( $bolum, $alinan, true ) ) {
                $alinan[] = $bolum;
                update_user_meta( $uid, 'adc_ft_odul', $alinan );
                adc_coin_ekle( $uid, $ay['odul'][ $bolum ], 'Funsub Tower: ' . ( $bolum + 1 ) . '. bölüm ilk geçiş', array( 'kaynak' => 'oyun' ) );
                $mesaj[] = '🪙 +' . $ay['odul'][ $bolum ] . ' ADCoin';
            }
        }
    }
    update_user_meta( $uid, 'adc_ft', $k );

    if ( 'sonsuz' === $mod && $puan > (int) get_user_meta( $uid, 'adc_ft_rekor', true ) ) {
        update_user_meta( $uid, 'adc_ft_rekor', $puan );
        delete_transient( 'adc_ft_pro_ilk3' );
        $mesaj[] = '🏆 Yeni rekor!';
    }
    if ( 'gunluk' === $mod && $b['gun'] === current_time( 'Y-m-d' ) ) {
        $g = adc_ft_gunluk();
        if ( $puan > 0 && ( ! isset( $g['skorlar'][ $uid ] ) || $puan > $g['skorlar'][ $uid ] ) ) {
            $g['skorlar'][ $uid ] = $puan;
            update_option( 'adc_ft_gunluk', $g, false );
            $mesaj[] = '📅 Bugünkü puanın sıralamaya yazıldı';
        }
        if ( $gecilen >= 8 && function_exists( 'adc_xp_ver' ) && get_user_meta( $uid, 'adc_ft_xp_gun', true ) !== current_time( 'Y-m-d' ) ) {
            update_user_meta( $uid, 'adc_ft_xp_gun', current_time( 'Y-m-d' ) );
            adc_xp_ver( $uid, (int) $ay['xp'] );
            $mesaj[] = '⭐ +' . (int) $ay['xp'] . ' XP';
        }
    }
    $odul = get_user_meta( $uid, 'adc_ft_odul', true );
    wp_send_json_success( array(
        'sayildi'  => true,
        'mesaj'    => $mesaj,
        'kayit'    => $k,
        'rekor'    => (int) get_user_meta( $uid, 'adc_ft_rekor', true ),
        'odul'     => is_array( $odul ) ? $odul : array(),
        'topluluk' => adc_ft_topluluk( $olen ),
        'tablo'    => adc_ft_tablo(),
    ) );
} );
