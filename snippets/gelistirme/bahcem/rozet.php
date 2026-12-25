<?php

/**
 * Rozet-Bahçem Pro (yeni, 2026-12-25)
 * Bahçe XP'si (tüm zamanlar) ilk 3'üne otomatik rozet: altın, gümüş, bronz piksel saksı. Sıralama değişince rozet yeni sahibine geçer.
 */
function adc_bh_pro_ilk3() {
    $ilk3 = get_transient( 'adc_bh_pro_ilk3' );
    if ( is_array( $ilk3 ) ) { return $ilk3; }

    global $wpdb;
    $ilk3 = array_map( 'intval', $wpdb->get_col(
        "SELECT user_id FROM {$wpdb->usermeta}
         WHERE meta_key = 'adc_bh_rekor' AND CAST( meta_value AS UNSIGNED ) > 0
         ORDER BY CAST( meta_value AS UNSIGNED ) DESC, user_id ASC LIMIT 3"
    ) );
    set_transient( 'adc_bh_pro_ilk3', $ilk3, 2 * MINUTE_IN_SECONDS );
    return $ilk3;
}

// 16x16 piksel saksıda çiçek + sıra noktaları
function adc_bh_pro_ikon( $no ) {
    $renk = array( 1 => array( '#ffcc00', '#c79400' ), 2 => array( '#d6d6e6', '#8a8aa0' ), 3 => array( '#e09a5a', '#8a5a2b' ) );
    list( $ana, $koyu ) = $renk[ (int) $no ];
    $r = function( $x, $y, $w, $h, $c ) { return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="' . $c . '"/>'; };
    $s  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" shape-rendering="crispEdges">';
    $s .= $r( 5, 0, 6, 6, $koyu ) . $r( 6, 1, 4, 4, $ana ) . $r( 7, 2, 2, 2, '#241c4a' ) . $r( 7, 6, 2, 3, '#2c8a3c' ) . $r( 4, 6, 3, 2, '#7ddc5a' ) . $r( 9, 6, 3, 2, '#7ddc5a' );
    $s .= $r( 2, 9, 12, 3, $koyu ) . $r( 3, 10, 10, 1, $ana ) . $r( 3, 12, 10, 4, $koyu ) . $r( 4, 12, 8, 3, $ana );
    for ( $i = 0; $i < (int) $no; $i++ ) { $s .= $r( 8 - (int) $no + $i * 2, 13, 1, 1, '#241c4a' ); }
    return $s . '</svg>';
}

add_filter( 'adc_rozet_listesi', function( $liste ) {
    foreach ( adc_bh_pro_ilk3() as $i => $uid ) {
        $no = $i + 1;
        $kullanici = function_exists( 'bp_core_get_username' ) ? bp_core_get_username( $uid ) : '';
        if ( ! $kullanici ) { continue; }
        $liste[ 'bh_pro_' . $no ] = array(
            'ad'        => 'Baş Bahçıvan · ' . $no . '.',
            'sira'      => 3,
            'tur'       => 'ozel',
            'kullanici' => $kullanici,
            'ikon'      => adc_bh_pro_ikon( $no ),
        );
    }
    return $liste;
});
