<?php

/**
 * Rozet-Funsub Tower Pro (yeni, 2026-12-23)
 * Sonsuz Nöbet (tüm zamanlar) ilk 3'üne otomatik rozet: altın, gümüş, bronz piksel kalkan. Sıralama değişince rozet yeni sahibine geçer.
 */
function adc_ft_pro_ilk3() {
    $ilk3 = get_transient( 'adc_ft_pro_ilk3' );
    if ( is_array( $ilk3 ) ) { return $ilk3; }

    global $wpdb;
    $ilk3 = array_map( 'intval', $wpdb->get_col(
        "SELECT user_id FROM {$wpdb->usermeta}
         WHERE meta_key = 'adc_ft_rekor' AND CAST( meta_value AS UNSIGNED ) > 0
         ORDER BY CAST( meta_value AS UNSIGNED ) DESC, user_id ASC LIMIT 3"
    ) );
    set_transient( 'adc_ft_pro_ilk3', $ilk3, 2 * MINUTE_IN_SECONDS );
    return $ilk3;
}

// 16x16 piksel kalkan: ortasında küçük kale + sıra noktaları
function adc_ft_pro_ikon( $no ) {
    $renk = array( 1 => array( '#ffcc00', '#c79400' ), 2 => array( '#d6d6e6', '#8a8aa0' ), 3 => array( '#e09a5a', '#8a5a2b' ) );
    list( $ana, $koyu ) = $renk[ (int) $no ];
    $r = function( $x, $y, $w, $h, $c ) { return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="' . $c . '"/>'; };
    $s  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" shape-rendering="crispEdges">';
    $s .= $r( 1, 0, 14, 9, $koyu ) . $r( 2, 9, 12, 2, $koyu ) . $r( 3, 11, 10, 2, $koyu ) . $r( 5, 13, 6, 2, $koyu ) . $r( 7, 15, 2, 1, $koyu );
    $s .= $r( 2, 1, 12, 8, $ana ) . $r( 3, 9, 10, 2, $ana ) . $r( 4, 11, 8, 2, $ana ) . $r( 6, 13, 4, 1, $ana );
    $s .= $r( 4, 3, 1, 1, '#241c4a' ) . $r( 6, 3, 1, 1, '#241c4a' ) . $r( 9, 3, 1, 1, '#241c4a' ) . $r( 11, 3, 1, 1, '#241c4a' ) . $r( 4, 4, 8, 5, '#241c4a' ) . $r( 7, 6, 2, 3, $ana );
    for ( $i = 0; $i < (int) $no; $i++ ) { $s .= $r( 8 - (int) $no + $i * 2, 10, 1, 1, '#241c4a' ); }
    return $s . '</svg>';
}

add_filter( 'adc_rozet_listesi', function( $liste ) {
    foreach ( adc_ft_pro_ilk3() as $i => $uid ) {
        $no = $i + 1;
        $kullanici = function_exists( 'bp_core_get_username' ) ? bp_core_get_username( $uid ) : '';
        if ( ! $kullanici ) { continue; }
        $liste[ 'ft_pro_' . $no ] = array(
            'ad'        => 'Funsub Koruyucusu · ' . $no . '.',
            'sira'      => 3,
            'tur'       => 'ozel',
            'kullanici' => $kullanici,
            'ikon'      => adc_ft_pro_ikon( $no ),
        );
    }
    return $liste;
});
