<?php

/**
 * Şekerim - mağaza (2026-12-23)
 * Bakkal'da sadece GÖRÜNÜŞ ürünleri (güç satılmaz): Gece Tahtası, Altın Tahta, Maskot Tacı, Kalp Patlaması. 30 gün.
 * Gerekir: bakkal.php, Şekerim çekirdeği. Fiyatlar ADÇ Panel → Bakkal'dan değiştirilebilir.
 */
add_filter( 'adc_bk_urunler', function( $u ) {
    if ( ! function_exists( 'adc_sk_ikon' ) ) { return $u; }
    $r = function( $x, $y, $w, $h, $c ) { return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="' . $c . '"/>'; };
    $svg = function( $ic ) { return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" shape-rendering="crispEdges" aria-hidden="true">' . $ic . '</svg>'; };
    $tahta = function( $a, $b ) use ( $r, $svg ) {
        $s = '';
        for ( $y = 0; $y < 4; $y++ ) { for ( $x = 0; $x < 4; $x++ ) { $s .= $r( $x * 4, $y * 4, 4, 4, ( $x + $y ) % 2 ? $b : $a ); } }
        return $svg( $s . $r( 5, 5, 6, 6, '#ff4d7a' ) . $r( 6, 6, 2, 1, '#fff' ) );
    };
    $urunler = array(
        array( 'sk_gece', 'Gece Tahtası', $tahta( '#2a1b4f', '#3d2a6e' ), 5, 'Şekerim tahtan gece mavisine döner, gözü yormaz.', 71 ),
        array( 'sk_altin', 'Altın Tahta', $tahta( '#fff0b8', '#ffd84d' ), 7, 'Şekerim tahtan altın olur.', 72 ),
        array( 'sk_tac', 'Şeker Tacı', $svg( $r( 2, 5, 2, 7, '#ffcc00' ) . $r( 7, 3, 2, 9, '#ffcc00' ) . $r( 12, 5, 2, 7, '#ffcc00' ) . $r( 2, 9, 12, 4, '#ffcc00' ) . $r( 7, 10, 2, 2, '#ff2bd6' ) ), 6, 'Şekerim maskotun altın taç takar.', 73 ),
        array( 'sk_kalp', 'Kalp Patlaması', $svg( $r( 2, 3, 4, 2, '#ff2b7a' ) . $r( 9, 3, 4, 2, '#ff2b7a' ) . $r( 1, 5, 13, 3, '#ff2b7a' ) . $r( 3, 8, 9, 2, '#ff2b7a' ) . $r( 5, 10, 5, 2, '#ff2b7a' ) . $r( 7, 12, 1, 2, '#ff2b7a' ) ), 4, 'Şekerim\'de patlayan şekerlerden kalpler saçılır.', 74 ),
    );
    foreach ( $urunler as $x ) {
        $u[] = array( 'id' => $x[0], 'ad' => $x[1], 'ikon' => $x[2], 'fiyat' => $x[3], 'sure' => 30 * DAY_IN_SECONDS, 'birikme' => 90 * DAY_IN_SECONDS, 'yazi' => '30 gün. ' . $x[4] . ' Sadece görünüş, güç vermez.', 'sira' => $x[5] );
    }
    return $u;
} );
