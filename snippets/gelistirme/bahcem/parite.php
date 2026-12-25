<?php
// Kullanım: php parite.php < senaryo.json  (parite.js çağırır)
function apply_filters( $a, $v ) { return $v; }
require __DIR__ . '/veri.php';
require __DIR__ . '/kural.php';
$in = json_decode( stream_get_contents( STDIN ), true );
$out = array();
foreach ( $in as $sen ) {
    $s = adc_bh_yeni( $sen['tohum'], $sen['t0'] );
    adc_bh_hazirla( $s, $sen['t0'] );
    $sonuc = '';
    foreach ( $sen['h'] as $h ) {
        if ( isset( $h['ver'] ) ) { foreach ( $h['ver'] as $k => $q ) { if ( 'xp' === $k || 'akce' === $k || 'cig' === $k ) { $s[ $k ] += $q; } else { adc_bh_env( $s, $k, $q ); } } continue; }
        $sonuc .= adc_bh_uygula( $s, $h['a'], $h['t'] ) ? '1' : '0';
    }
    $out[] = array( 's' => $s, 'r' => $sonuc, 'v' => adc_bh_veri() );
    if ( count( $out ) > 1 ) { unset( $out[ count( $out ) - 1 ]['v'] ); }
}
echo json_encode( $out );
