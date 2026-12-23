<?php

/**
 * Funsub Tower - mağaza (2026-12-23)
 * Bakkal'da sadece GÖRÜNÜŞ ürünleri (güç satılmaz, oyunda avantaj vermez): Altın Kale, Gece Neonu Kale,
 * Kalp Okları, Zafer Havai Fişeği. 30 gün. Gerekir: bakkal.php, Funsub Tower çekirdeği.
 * Fiyatlar ADÇ Panel → Bakkal'dan değiştirilebilir.
 */
add_filter( 'adc_bk_urunler', function( $u ) {
    if ( ! function_exists( 'adc_ft_ikon' ) ) { return $u; }
    $r = function( $x, $y, $w, $h, $c ) { return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" fill="' . $c . '"/>'; };
    $svg = function( $ic ) { return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" shape-rendering="crispEdges" aria-hidden="true">' . $ic . '</svg>'; };
    $kale = function( $tas, $cati, $kapi ) use ( $r, $svg ) {
        return $svg( $r( 1, 6, 4, 9, $tas ) . $r( 11, 6, 4, 9, $tas ) . $r( 4, 8, 8, 7, $tas ) . $r( 2, 3, 2, 1, $cati ) . $r( 1, 4, 4, 2, $cati )
            . $r( 12, 3, 2, 1, $cati ) . $r( 11, 4, 4, 2, $cati ) . $r( 5, 7, 1, 1, $tas ) . $r( 7, 7, 2, 1, $tas ) . $r( 10, 7, 1, 1, $tas ) . $r( 7, 11, 2, 4, $kapi ) );
    };
    $urunler = array(
        array( 'ft_altin', 'Altın Kale', $kale( '#ffcc00', '#e8552f', '#6b3500' ), 8, 'Funsub Tower kalen baştan aşağı altın olur.', 61 ),
        array( 'ft_neon', 'Neon Kale', $kale( '#2a2058', '#ff2bd6', '#35ffd0' ), 6, 'Funsub Tower kalen gece neonu gibi parlar.', 62 ),
        array( 'ft_kalp', 'Kalp Okları', $svg( $r( 2, 3, 4, 2, '#ff2b7a' ) . $r( 9, 3, 4, 2, '#ff2b7a' ) . $r( 1, 5, 13, 3, '#ff2b7a' ) . $r( 3, 8, 9, 2, '#ff2b7a' ) . $r( 5, 10, 5, 2, '#ff2b7a' ) . $r( 7, 12, 1, 2, '#ff2b7a' ) . $r( 3, 5, 2, 2, '#fff' ) ), 5, 'Funsub Tower okçuların ok yerine kalp atar. Düşman yine aynı acıyı çeker.', 63 ),
        array( 'ft_fisek', 'Zafer Fişeği', $svg( $r( 7, 1, 2, 4, '#ff2bd6' ) . $r( 7, 11, 2, 4, '#35ffd0' ) . $r( 1, 7, 4, 2, '#ffcc00' ) . $r( 11, 7, 4, 2, '#3d5cff' ) . $r( 3, 3, 2, 2, '#ff8a00' ) . $r( 11, 3, 2, 2, '#2bd97a' ) . $r( 3, 11, 2, 2, '#a64dff' ) . $r( 11, 11, 2, 2, '#ff4d4d' ) . $r( 7, 7, 2, 2, '#ffcc00' ) ), 4, 'Funsub Tower\'da bölümü kazanınca kalenin üstünde havai fişek patlar.', 64 ),
    );
    foreach ( $urunler as $x ) {
        $u[] = array( 'id' => $x[0], 'ad' => $x[1], 'ikon' => $x[2], 'fiyat' => $x[3], 'sure' => 30 * DAY_IN_SECONDS, 'birikme' => 90 * DAY_IN_SECONDS, 'yazi' => '30 gün. ' . $x[4] . ' Sadece görünüş, güç vermez.', 'sira' => $x[5] );
    }
    return $u;
} );
