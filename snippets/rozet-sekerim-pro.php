<?php

/**
 * Rozet-Şekerim Pro (yeni, 2026-12-23)
 * Tüm zamanlar toplam puanda ilk 3'e otomatik rozet: altın, gümüş, bronz piksel şeker. Sıralama değişince rozet yeni sahibine geçer.
 */
function adc_sk_pro_ilk3() {
    $ilk3 = get_transient( 'adc_sk_pro_ilk3' );
    if ( is_array( $ilk3 ) ) { return $ilk3; }

    global $wpdb;
    $ilk3 = array_map( 'intval', $wpdb->get_col(
        "SELECT user_id FROM {$wpdb->usermeta}
         WHERE meta_key = 'adc_sk_rekor' AND CAST( meta_value AS UNSIGNED ) > 0
         ORDER BY CAST( meta_value AS UNSIGNED ) DESC, user_id ASC LIMIT 3"
    ) );
    set_transient( 'adc_sk_pro_ilk3', $ilk3, 2 * MINUTE_IN_SECONDS );
    return $ilk3;
}

// 16x16 piksel sarılı şeker + sıra noktaları
function adc_sk_pro_ikon( $no ) {
    $renk = array( 1 => array( '#ffcc00', '#a87800' ), 2 => array( '#d6d6e6', '#77778c' ), 3 => array( '#e09a5a', '#8a5a2b' ) );
    list( $ana, $koyu ) = $renk[ (int) $no ];
    $r = function( $x, $y, $w, $h, $c ) { return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="' . $c . '"/>'; };
    $s  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" shape-rendering="crispEdges">';
    $s .= $r( 0, 3, 2, 8, $koyu ) . $r( 14, 3, 2, 8, $koyu ) . $r( 2, 5, 2, 4, $koyu ) . $r( 12, 5, 2, 4, $koyu );
    $s .= $r( 5, 1, 6, 12, $koyu ) . $r( 3, 3, 10, 8, $koyu ) . $r( 5, 2, 6, 10, $ana ) . $r( 4, 3, 8, 8, $ana );
    $s .= $r( 5, 3, 2, 1, '#fff' ) . $r( 5, 5, 2, 2, '#241c4a' ) . $r( 9, 5, 2, 2, '#241c4a' ) . $r( 6, 8, 4, 1, '#241c4a' );
    for ( $i = 0; $i < (int) $no; $i++ ) { $s .= $r( 8 - (int) $no + $i * 2, 14, 1, 2, $koyu ); }
    return $s . '</svg>';
}

add_filter( 'adc_rozet_listesi', function( $liste ) {
    foreach ( adc_sk_pro_ilk3() as $i => $uid ) {
        $no = $i + 1;
        $kullanici = function_exists( 'bp_core_get_username' ) ? bp_core_get_username( $uid ) : '';
        if ( ! $kullanici ) { continue; }
        $liste[ 'sk_pro_' . $no ] = array(
            'ad'        => 'Şeker Ustası · ' . $no . '.',
            'sira'      => 3,
            'tur'       => 'ozel',
            'kullanici' => $kullanici,
            'ikon'      => adc_sk_pro_ikon( $no ),
        );
    }
    return $liste;
});
