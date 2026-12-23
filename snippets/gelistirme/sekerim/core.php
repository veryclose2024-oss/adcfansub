<?php

/**
 * Şekerim (Mini Games, yeni 2026-12-23) - çekirdek
 * Eşleştirme (3'lü) bulmaca: 100 bölüm (5 dünya), özel şekerler, Günün Şekeri, Huzur Modu, Şekerim maskotu.
 *
 * Akış sayfasını yormaz: sayfaya sadece kutucuk ve minik bir yükleyici girer. Oyunun kodu kutucuğa dokununca
 * admin-ajax'tan bir kez iner, tarayıcıda saklanır.
 * Hileye karşı: puan tarayıcıdan alınmaz. Sunucu tohumu verir, tarayıcı hamleleri yollar, sunucu
 * (Şekerim - kurallar) oyunu yeniden oynatıp sonucu kendi hesaplar.
 *
 * Snippet'ler: çekirdek (bu), kurallar, bölümler, motor, çizim, ekran 1, ekran 2, mağaza, rozet (sekerim*.php).
 * Kaynak: gelistirme/sekerim/ (build.py). Kod snippet'lerini elle değiştirme.
 * Kayıtlar: meta adc_sk (bölüm yıldızları/skorları, maskot, çekiç, karıştırıcı), adc_sk_rekor, adc_sk_sayac,
 * adc_sk_basla, adc_sk_gun, adc_sk_xp_gun; option adc_sk_gunluk. Önek adc_sk_ / adc-sk.
 */

function adc_sk_ayar() {
    return apply_filters( 'adc_sk_ayar', array(
        'xp'     => 5,    // Günün Şekeri'nde 3000 puanı geçene günde bir kez
        'xpbaraj'=> 3000,
        'odul'   => array( 19 => 1, 39 => 1, 59 => 1, 79 => 1, 99 => 2 ), // bölüm dizini => ADCoin (üye başı bir kere)
        'hak'    => 3,    // Günün Şekeri günlük deneme
    ) );
}

function adc_sk_hazir() {
    return function_exists( 'adc_sk_veri' ) && class_exists( 'ADC_SK_Oyun' ) && count( apply_filters( 'adc_sk_js', array() ) ) >= 5;
}
function adc_sk_bolumler() {
    static $v = null;
    if ( null === $v ) { $v = json_decode( adc_sk_veri(), true ); }
    return $v;
}

function adc_sk_ikon( $px = 32 ) {
    $r = function( $x, $y, $w, $h, $c ) { return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="' . $c . '"/>'; };
    return '<svg width="' . (int) $px . '" height="' . (int) $px . '" viewBox="0 0 16 16" shape-rendering="crispEdges" aria-hidden="true" style="display:block;flex:none;">'
        . $r( 0, 0, 16, 16, '#ffd9ef' )
        . $r( 1, 5, 2, 6, '#e0559a' ) . $r( 13, 5, 2, 6, '#e0559a' ) . $r( 3, 7, 1, 2, '#e0559a' ) . $r( 12, 7, 1, 2, '#e0559a' )
        . $r( 5, 3, 6, 10, '#ff6fae' ) . $r( 4, 4, 8, 8, '#ff6fae' ) . $r( 3, 5, 10, 6, '#ff6fae' )
        . $r( 5, 4, 2, 1, '#fff' ) . $r( 4, 5, 1, 2, '#fff' )
        . $r( 5, 7, 2, 2, '#2b1638' ) . $r( 9, 7, 2, 2, '#2b1638' ) . $r( 7, 10, 2, 1, '#2b1638' )
        . $r( 4, 9, 1, 1, '#ffc2d8' ) . $r( 11, 9, 1, 1, '#ffc2d8' )
        . '</svg>';
}

add_filter( 'adc_mini_oyunlar', function( $o ) {
    if ( adc_sk_hazir() ) { $o[] = array( 'id' => 'sekerim', 'ad' => 'Şekerim', 'ikon' => adc_sk_ikon( 32 ) ); }
    return $o;
} );
add_filter( 'adc_oyun_modu_kokleri', function( $k ) { $k[] = 'adc-sk'; return $k; } );
add_filter( 'adc_oyun_duyuru_oyunlar', function( $o ) {
    $o['sekerim'] = array( 'ad' => 'Şekerim', 'meta' => 'adc_sk_rekor', 'rekor' => false );
    return $o;
} );
add_filter( 'adc_hg_oyunlar', function( $o ) {
    $o['sekerim'] = array( 'ad' => 'Şekerim', 'gunluk' => 'adc_sk_gunluk', 'alan' => 'skorlar', 'ikon' => 'adc_sk_pro_ikon' );
    return $o;
} );
add_filter( 'adc_uk_oyunlar', function( $o ) {
    $o['sekerim'] = array( 'ad' => '🍬 Şekerim', 'meta' => 'adc_sk_rekor', 'birim' => 'toplam puan', 'ek' => array(), 'gunluk' => 'adc_sk_gunluk', 'onbellek' => 'adc_sk_pro_ilk3' );
    return $o;
} );
add_filter( 'adc_oa_oyunlar', function( $o ) {
    $o['sekerim'] = array( 'ad' => '🍬 Şekerim', 'hg' => 'sekerim', 'fn' => 'adc_sk_ayar', 'meta' => 'adc_sk', 'sayac' => array( 'adc_sk_sayac', '' ), 'ajax' => array( 'adc_sk_basla' ) );
    return $o;
} );
add_filter( 'adc_tzs_oyunlar', function( $o ) {
    $o['sekerim'] = array( 'ad' => '🍬 Şekerim', 'fn' => 'adc_sk_ayar', 'k' => array( 'adc_sk_rekor' => 'buyuk' ), 'onbellek' => 'adc_sk_pro_ilk3', 'not' => 'Sıralama puanı (bölüm yıldızları kalır; o üye yeni bir bölüm kazanınca puanı yeniden hesaplanır)' );
    return $o;
} );
add_filter( 'adc_coin_kazanma', function( $l ) {
    $l[] = array( 'sira' => 41, 'ikon' => '🍬', 'baslik' => 'Şekerim', 'yazi' => '20, 40, 60 ve 80. bölümü ilk geçişinde 1, 100. bölümde 2 ADCoin. Haftalık mini oyun sıralamasına girersen haftalık ödül de var.' );
    return $l;
} );

/* ===== Yükleyici: akışta sadece bu kadar ===== */
add_action( 'wp_footer', function() {
    if ( ! function_exists( 'bp_is_activity_directory' ) || ! bp_is_activity_directory() || ! adc_sk_hazir() ) { return; }
    $parcalar = apply_filters( 'adc_sk_js', array() );
    $v = array(
        'ajax'  => admin_url( 'admin-ajax.php' ),
        'kod'   => add_query_arg( array( 'action' => 'adc_sk_kod', 'v' => substr( md5( implode( '', $parcalar ) ), 0, 10 ) ), admin_url( 'admin-ajax.php' ) ),
        'giris' => wp_login_url( home_url( '/' ) ),
    );
    echo '<style>.adc-mg-oyunlar .adc-mg-oyun[data-adc-oyun="sekerim"]{--r:#ffe0f0;--g:#f0378a;}</style>';
    echo '<script>(function(){window.adcSK=' . wp_json_encode( $v ) . ';var y=0;'
        . 'function ac(){if(window.SK&&SK.ac){SK.ac();return;}if(y)return;y=1;var s=document.createElement("script");s.src=adcSK.kod;'
        . 's.onload=function(){y=0;if(window.SK&&SK.ac)SK.ac();};s.onerror=function(){y=0;s.remove();alert("Şekerim yüklenemedi, tekrar dene.");};document.body.appendChild(s);}'
        . 'document.addEventListener("click",function(e){var a=e.target.closest?e.target.closest("[data-adc-oyun=\'sekerim\']"):null;if(a){e.preventDefault();ac();}});'
        . 'if(location.hash==="#sekerim")ac();})();</script>';
} );

function adc_sk_kod_ver() {
    $p = apply_filters( 'adc_sk_js', array() );
    ksort( $p );
    header_remove( 'Expires' );
    header_remove( 'Pragma' );
    header( 'Content-Type: application/javascript; charset=utf-8' );
    header( 'Cache-Control: public, max-age=31536000, immutable' );
    echo implode( "\n", $p );
    exit;
}
add_action( 'wp_ajax_adc_sk_kod', 'adc_sk_kod_ver' );
add_action( 'wp_ajax_nopriv_adc_sk_kod', 'adc_sk_kod_ver' );

/* ===== Kayıt ===== */
function adc_sk_kayit( $uid ) {
    $k = get_user_meta( (int) $uid, 'adc_sk', true );
    $k = is_array( $k ) ? $k : array();
    $varsayilan = array( 'y' => array(), 's' => array(), 'maskot' => 0, 'renk' => 0, 'aks' => 0, 'cekic' => 3, 'kar' => 2, 'top' => 0 );
    return array_merge( $varsayilan, $k );
}
function adc_sk_gunluk() {
    wp_cache_delete( 'adc_sk_gunluk', 'options' );
    $g = get_option( 'adc_sk_gunluk' );
    if ( ! is_array( $g ) || ! isset( $g['tarih'], $g['skorlar'] ) || $g['tarih'] !== current_time( 'Y-m-d' ) ) {
        $g = array( 'tarih' => current_time( 'Y-m-d' ), 'skorlar' => array() );
    }
    return $g;
}
/* İki üye aynı anda bitirirse birinin puanı ezilmesin: her puan önce üyenin kendi kaydına yazılır,
   günün listesi her seferinde bu kayıtlardan yeniden kurulur. */
function adc_sk_gunluk_yaz( $uid, $puan ) {
    global $wpdb;
    $gun = current_time( 'Y-m-d' );
    $g = adc_sk_gunluk();
    if ( $puan <= 0 || $puan <= (int) ( $g['skorlar'][ $uid ] ?? 0 ) ) { return; }
    update_user_meta( $uid, 'adc_sk_gunpuan', $gun . ':' . (int) $puan );
    $satirlar = $wpdb->get_results( $wpdb->prepare( "SELECT user_id, meta_value FROM {$wpdb->usermeta} WHERE meta_key = 'adc_sk_gunpuan' AND meta_value LIKE %s", $wpdb->esc_like( $gun . ':' ) . '%' ) );
    foreach ( $satirlar as $r ) {
        $p = (int) substr( $r->meta_value, strlen( $gun ) + 1 );
        if ( $p > (int) ( $g['skorlar'][ $r->user_id ] ?? 0 ) ) { $g['skorlar'][ (int) $r->user_id ] = $p; }
    }
    update_option( 'adc_sk_gunluk', $g, false );
}
function adc_sk_gun_durum( $uid ) {
    $d = get_user_meta( (int) $uid, 'adc_sk_gun', true );
    $say = is_array( $d ) && isset( $d['t'] ) && $d['t'] === current_time( 'Y-m-d' ) ? (int) $d['n'] : 0;
    $g = adc_sk_gunluk();
    return array( 'kalan' => max( 0, (int) adc_sk_ayar()['hak'] - $say ), 'benim' => (int) ( $g['skorlar'][ $uid ] ?? 0 ) );
}

/* ===== Sıralama ===== */
function adc_sk_satir( $uid, $p ) {
    $u = get_userdata( (int) $uid );
    if ( ! $u ) { return null; }
    return array( 'ad' => $u->display_name, 'resim' => get_avatar_url( $u->ID, array( 'size' => 56 ) ), 'p' => (int) $p, 'ben' => $u->ID === get_current_user_id() );
}
function adc_sk_tablo() {
    global $wpdb;
    $gun = adc_sk_gunluk()['skorlar'];
    arsort( $gun );
    $b = array();
    foreach ( array_slice( $gun, 0, 10, true ) as $uid => $p ) { $s = adc_sk_satir( $uid, $p ); if ( $s ) { $b[] = $s; } }
    $g = array();
    foreach ( $wpdb->get_results( "SELECT user_id, CAST( meta_value AS UNSIGNED ) AS p FROM {$wpdb->usermeta} WHERE meta_key = 'adc_sk_rekor' AND CAST( meta_value AS UNSIGNED ) > 0 ORDER BY p DESC, user_id ASC LIMIT 10" ) as $r ) {
        $s = adc_sk_satir( $r->user_id, $r->p ); if ( $s ) { $g[] = $s; }
    }
    return array( 'gun' => $b, 'genel' => $g );
}

/* Günün tahtası: herkese aynı, tarihi bilen biri önceden tahmin edemesin diye site anahtarıyla karışık */
function adc_sk_gunun() {
    $h = hexdec( substr( wp_hash( 'adc_sk' . current_time( 'Y-m-d' ) ), 0, 7 ) );
    $sekil = array(
        'oooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo',
        'xooooooxooooooooooooooooooooooooooooooooooooooooooooooooxoooooox',
        'xxooooxxxooooooxooooooooooooooooooooooooooooooooooooooooxoooooox',
        'oooooooooooxxooooooxxooooooxxooooooxxooooooooooooooooooooooooooo',
        'ooooooooooooooooooooooooooxxooooooxxoooooooooooooooooooooooooooo',
        'xxxxxxooooooooooooooooooooooooooooooooooooooooooooooooooxxooxxxx',
    );
    return array(
        'tahta' => array( 'm' => $sekil[ $h % count( $sekil ) ], 'r' => 5, 'h' => 25, 'g' => array( 'p' => 999999999 ) ),
        'tohum' => 1 + $h,
    );
}

/* ===== Ajax ===== */
function adc_sk_ac() {
    $uid = get_current_user_id();
    $koz = array();
    foreach ( array( 'gece', 'altin', 'tac', 'kalp' ) as $k ) { $koz[ $k ] = $uid && function_exists( 'adc_bk_aktif_mi' ) && adc_bk_aktif_mi( $uid, 'sk_' . $k ) ? 1 : 0; }
    wp_send_json_success( array(
        'uid'    => $uid,
        'nonce'  => $uid ? wp_create_nonce( 'adc_sk' ) : '',
        'ad'     => $uid ? wp_get_current_user()->display_name : '',
        'kayit'  => $uid ? adc_sk_kayit( $uid ) : null,
        'gunluk' => $uid ? adc_sk_gun_durum( $uid ) : null,
        'xp'     => function_exists( 'adc_xp_ver' ) ? (int) adc_sk_ayar()['xp'] : 0,
        'coin'   => function_exists( 'adc_coin_ekle' ) ? 1 : 0,
        'koz'    => $koz,
        'tablo'  => adc_sk_tablo(),
    ) );
}
add_action( 'wp_ajax_adc_sk_ac', 'adc_sk_ac' );
add_action( 'wp_ajax_nopriv_adc_sk_ac', 'adc_sk_ac' );

add_action( 'wp_ajax_adc_sk_basla', function() {
    check_ajax_referer( 'adc_sk', 'n' );
    $uid = get_current_user_id();
    if ( ! adc_sk_hazir() ) { wp_send_json_error(); }
    $mod = isset( $_POST['mod'] ) ? sanitize_key( $_POST['mod'] ) : '';
    if ( 'bolum' !== $mod && 'gunluk' !== $mod ) { wp_send_json_error(); }
    // Dakikada en fazla 30 başlatma
    $hk = 'adc_sk_hiz_' . $uid;
    $hn = (int) get_transient( $hk );
    if ( $hn >= 30 ) { wp_send_json_error( array( 'mesaj' => 'Biraz hızlı gittin, bir dakika sonra tekrar dene.' ) ); }
    set_transient( $hk, $hn + 1, MINUTE_IN_SECONDS );

    $b = array( 'mod' => $mod, 'j' => wp_generate_password( 12, false ), 'gun' => current_time( 'Y-m-d' ) );
    $cevap = array( 'jeton' => $b['j'] );
    if ( 'gunluk' === $mod ) {
        $d = adc_sk_gun_durum( $uid );
        if ( $d['kalan'] < 1 ) { wp_send_json_error( array( 'mesaj' => 'Bugünkü hakların bitti. Yarın yeni tahta!' ) ); }
        update_user_meta( $uid, 'adc_sk_gun', array( 't' => $b['gun'], 'n' => (int) adc_sk_ayar()['hak'] - $d['kalan'] + 1 ) );
        $g = adc_sk_gunun();
        $b['tohum'] = $g['tohum']; $b['tahta'] = $g['tahta'];
        $cevap['tahta'] = $g['tahta']; $cevap['kalan'] = $d['kalan'] - 1;
    } else {
        $n = absint( $_POST['bolum'] ?? 0 );
        $k = adc_sk_kayit( $uid );
        if ( $n >= count( adc_sk_bolumler()['b'] ) || ( $n > 0 && empty( $k['y'][ $n - 1 ] ) ) ) { wp_send_json_error( array( 'mesaj' => 'Bu bölüm henüz kilitli.' ) ); }
        $b['bolum'] = $n;
        $b['tohum'] = wp_rand( 1, 2000000000 );
    }
    $cevap['tohum'] = $b['tohum'];
    update_user_meta( $uid, 'adc_sk_basla', $b );
    wp_send_json_success( $cevap );
} );

add_action( 'wp_ajax_adc_sk_maskot', function() {
    check_ajax_referer( 'adc_sk', 'n' );
    $uid = get_current_user_id();
    $k = adc_sk_kayit( $uid );
    $yildiz = array_sum( $k['y'] );
    $gerek = array( 'maskot' => array( 0, 0, 0, 0, 0, 0 ), 'renk' => array( 0, 20, 50, 80, 130 ), 'aks' => array( 0, 8, 25, 50, 90, 140, 200, 260 ) );
    foreach ( $gerek as $a => $l ) {
        $v = absint( $_POST[ $a ] ?? 0 );
        if ( isset( $l[ $v ] ) && $yildiz >= $l[ $v ] ) { $k[ $a ] = $v; }
    }
    update_user_meta( $uid, 'adc_sk', $k );
    wp_send_json_success();
} );

add_action( 'wp_ajax_adc_sk_bitti', function() {
    check_ajax_referer( 'adc_sk', 'n' );
    $uid = get_current_user_id();
    $olmaz = function() { wp_send_json_success( array( 'sayildi' => false ) ); };
    $b = get_user_meta( $uid, 'adc_sk_basla', true );
    $jeton = isset( $_POST['jeton'] ) ? sanitize_text_field( wp_unslash( $_POST['jeton'] ) ) : '';
    $ham = isset( $_POST['m'] ) ? (string) wp_unslash( $_POST['m'] ) : '';
    if ( ! adc_sk_hazir() || ! is_array( $b ) || '' === $jeton || $b['j'] !== $jeton || strlen( $ham ) > 2000 ) { $olmaz(); }
    $hamleler = json_decode( $ham, true );
    if ( ! is_array( $hamleler ) || count( $hamleler ) > 90 ) { $olmaz(); }
    // Aynı tur iki kere sayılmasın (çift istek): jetonu ilk silen sayar
    if ( ! delete_user_meta( $uid, 'adc_sk_basla' ) ) { $olmaz(); }

    $ay = adc_sk_ayar();
    $gunluk = 'gunluk' === $b['mod'];
    $n = $gunluk ? 0 : (int) $b['bolum'];
    $k = adc_sk_kayit( $uid );
    $oyun = new ADC_SK_Oyun( $gunluk ? $b['tahta'] : adc_sk_bolumler()['b'][ $n ], (int) $b['tohum'] );
    $cekic = 0; $kar = 0;
    foreach ( $hamleler as $m ) {
        if ( ! is_array( $m ) || ! isset( $m[0], $m[1] ) || ! is_int( $m[0] ) || ! is_int( $m[1] ) || $m[0] < -2 || $m[0] > 63 || $m[1] < 0 || $m[1] > 63 ) { $olmaz(); }
        if ( -1 === $m[0] ) { $cekic++; }
        if ( -2 === $m[0] ) { $kar++; }
        // Güçlendirici: elinde olandan fazlası ve Günün Şekeri'nde hiç olmaz
        if ( ( $gunluk && $m[0] < 0 ) || $cekic > $k['cekic'] || $kar > $k['kar'] || ! $oyun->oyna( $m[0], $m[1], $gunluk ) ) { $olmaz(); }
    }
    $k['cekic'] -= $cekic; $k['kar'] -= $kar;
    $k['top'] += array_sum( $oyun->top );
    $puan = (int) $oyun->puan;
    $mesaj = array();
    update_user_meta( $uid, 'adc_sk_sayac', (int) get_user_meta( $uid, 'adc_sk_sayac', true ) + 1 );

    // Günün ilk biten turu: 1 güçlendirici hediye (seri yok, kaçırınca bir şey kaybedilmez)
    if ( get_user_meta( $uid, 'adc_sk_hediye', true ) !== current_time( 'Y-m-d' ) ) {
        update_user_meta( $uid, 'adc_sk_hediye', current_time( 'Y-m-d' ) );
        if ( (int) current_time( 'j' ) % 2 ) { $k['cekic']++; $mesaj[] = '🎁 Günün hediyesi: 1 çekiç'; }
        else { $k['kar']++; $mesaj[] = '🎁 Günün hediyesi: 1 karıştırıcı'; }
    }

    if ( ! $gunluk && $oyun->kazandi ) {
        $y = adc_sk_bolumler()['b'][ $n ]['y'];
        $yildiz = $puan >= $y[1] ? 3 : ( $puan >= $y[0] ? 2 : 1 );
        for ( $i = 0; $i <= $n; $i++ ) { $k['y'][ $i ] = (int) ( $k['y'][ $i ] ?? 0 ); $k['s'][ $i ] = (int) ( $k['s'][ $i ] ?? 0 ); }
        if ( ! $k['y'][ $n ] ) {
            if ( 0 === ( $n + 1 ) % 5 ) { $k['cekic']++; $mesaj[] = '🔨 +1 çekiç'; }
            if ( 0 === ( $n + 1 ) % 10 ) { $k['kar']++; $mesaj[] = '🔀 +1 karıştırıcı'; }
        }
        $k['y'][ $n ] = max( $k['y'][ $n ], $yildiz );
        $k['s'][ $n ] = max( $k['s'][ $n ], $puan );
        $toplam = array_sum( $k['s'] );
        if ( $toplam > (int) get_user_meta( $uid, 'adc_sk_rekor', true ) ) {
            update_user_meta( $uid, 'adc_sk_rekor', $toplam );
            delete_transient( 'adc_sk_pro_ilk3' );
        }
        if ( isset( $ay['odul'][ $n ] ) && function_exists( 'adc_coin_ekle' ) ) {
            $alinan = get_user_meta( $uid, 'adc_sk_odul', true );
            $alinan = is_array( $alinan ) ? $alinan : array();
            if ( ! in_array( $n, $alinan, true ) ) {
                $alinan[] = $n;
                update_user_meta( $uid, 'adc_sk_odul', $alinan );
                adc_coin_ekle( $uid, $ay['odul'][ $n ], 'Şekerim: ' . ( $n + 1 ) . '. bölüm ilk geçiş', array( 'kaynak' => 'oyun' ) );
                $mesaj[] = '🪙 +' . $ay['odul'][ $n ] . ' ADCoin';
            }
        }
    }
    $k['cekic'] = min( 20, $k['cekic'] ); $k['kar'] = min( 20, $k['kar'] );
    update_user_meta( $uid, 'adc_sk', $k );

    if ( $gunluk && $b['gun'] === current_time( 'Y-m-d' ) ) {
        adc_sk_gunluk_yaz( $uid, $puan );
        $mesaj[] = '📅 Bugünkü puanın sıralamaya yazıldı';
        if ( $puan >= $ay['xpbaraj'] && function_exists( 'adc_xp_ver' ) && get_user_meta( $uid, 'adc_sk_xp_gun', true ) !== current_time( 'Y-m-d' ) ) {
            update_user_meta( $uid, 'adc_sk_xp_gun', current_time( 'Y-m-d' ) );
            adc_xp_ver( $uid, (int) $ay['xp'] );
            $mesaj[] = '⭐ +' . (int) $ay['xp'] . ' XP';
        }
    }
    wp_send_json_success( array(
        'sayildi' => true,
        'puan'    => $puan,
        'kazandi' => $oyun->kazandi,
        'mesaj'   => $mesaj,
        'kayit'   => $k,
        'gunluk'  => adc_sk_gun_durum( $uid ),
        'tablo'   => adc_sk_tablo(),
    ) );
} );
