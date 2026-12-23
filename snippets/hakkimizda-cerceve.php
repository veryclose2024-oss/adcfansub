<?php
/**
 * ADÇ Hakkımızda - kadim çerçeve (2026-12-23)
 * Sayfa 80'deki yazıyı parşömen görünümlü, çift çizgili bir çerçeveye alır.
 * Yazının sözleri ve sayfa içeriği DEĞİŞMEZ; yazıyı yine sayfa düzenleyicisinden
 * değiştirirsin. Snippet kapatılınca eski görünüm aynen geri gelir.
 * Çerçeve: ilk başlıktan ("Selam millet!") alıntı cümlesinin sonuna kadar
 * (üstündeki logo da içine alınır). Alkış ve alttaki resim dışarıda kalır.
 */

function adc_kd_kose( $yon ) {
    return '<span class="adc-kd-kose adc-kd-' . $yon . '" aria-hidden="true"></span>';
}

function adc_kd_sar( $icerik ) {
    if ( ! is_page( 80 ) || get_the_ID() !== 80 || false !== strpos( $icerik, 'class="adc-kd"' ) ) {
        return $icerik;
    }
    $h = strpos( $icerik, '<h2' );
    if ( false === $h ) {
        return $icerik;
    }

    // Bitiş: alıntı kutusunun sonu; yoksa alkıştan önce; o da yoksa en son.
    $son = strlen( $icerik );
    $q   = strpos( $icerik, '<figure class="wp-block-pullquote', $h );
    if ( false !== $q && false !== ( $k = strpos( $icerik, '</figure>', $q ) ) ) {
        $son = $k + 9;
    } elseif ( false !== ( $a = strpos( $icerik, '<div class="adc-alkis', $h ) ) ) {
        $son = $a;
    }

    $once  = substr( $icerik, 0, $h );
    $govde = substr( $icerik, $h, $son - $h );
    $sonra = (string) substr( $icerik, $son );

    // Sadece kalın yazıdan oluşan paragraf "ferman" gibi ortalanır.
    $govde = preg_replace(
        '#<p( class="wp-block-paragraph")?>(\s*<strong>(?:(?!</strong>|</p>).)*</strong>\s*)</p>#su',
        '<p class="adc-kd-ferman">$2</p>',
        $govde
    );

    return '<div class="adc-kd">'
        . '<span class="adc-kd-serlevha" aria-hidden="true">✦ Hakkımızda ✦</span>'
        . adc_kd_kose( 'su' ) . adc_kd_kose( 'gu' ) . adc_kd_kose( 'sa' ) . adc_kd_kose( 'ga' )
        . $once . $govde
        . '</div>' . $sonra;
}
add_filter( 'the_content', 'adc_kd_sar', 30 );

add_action( 'wp_head', function () {
    if ( ! is_page( 80 ) ) {
        return;
    }
    ?>
<style id="adc-kd-css">
/* Büyük sayfa başlığı yerine çerçevenin üstündeki levha görünür */
body:has(.adc-kd) .wp-block-post-title{position:absolute!important;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
body:has(.adc-kd) main.wp-block-group{margin-top:6px!important}
body:has(.adc-kd) .entry-content{margin-top:0!important}

.entry-content > .adc-kd{box-sizing:border-box;position:relative;max-width:680px!important;width:100%;margin:34px auto 26px!important;padding:34px 46px 28px;
  background:radial-gradient(ellipse at 50% 30%,#fffdf6 0%,#fbf4e2 62%,#f1e4c4 100%);
  border:3px solid #0000ee;box-shadow:6px 6px 0 #0000ee;color:#201a52;
  font-family:"Palatino Linotype",Palatino,"Book Antiqua","Iowan Old Style",Georgia,serif;font-size:16px;line-height:1.62}
.adc-kd::before{content:"";position:absolute;inset:6px;border:1px solid #b08d3c;pointer-events:none}
.adc-kd::after{content:"";position:absolute;inset:10px;border:1px solid rgba(176,141,60,.45);pointer-events:none}

.adc-kd-serlevha{position:absolute;top:-17px;left:50%;transform:translateX(-50%);z-index:2;white-space:nowrap;
  background:#0000ee;color:#fff;border:2px solid #0000ee;outline:1px solid #e8c874;outline-offset:-5px;
  padding:6px 20px;font:700 13px/18px "DM Mono",monospace;letter-spacing:.18em}
.adc-kd-kose{position:absolute;z-index:1;width:9px;height:9px;background:#0000ee;transform:rotate(45deg);box-shadow:0 0 0 2px #fbf4e2,0 0 0 3px #b08d3c}
.adc-kd-su{top:6px;left:6px}.adc-kd-gu{top:6px;right:6px}.adc-kd-sa{bottom:6px;left:6px}.adc-kd-ga{bottom:6px;right:6px}

.adc-kd figure.wp-block-image{margin:0 auto 6px!important;text-align:center}
.adc-kd figure.wp-block-image img{width:104px!important;height:auto!important}

.adc-kd h2.wp-block-heading,.adc-kd h3.wp-block-heading{font-family:inherit!important;color:#0000ee!important;text-align:center;line-height:1.3!important;letter-spacing:.01em!important}
.adc-kd h2.wp-block-heading{font-size:30px!important;font-weight:700;margin:0 0 14px!important}
.adc-kd h2.wp-block-heading::after{content:"◆";display:block;margin:4px auto 0;width:200px;max-width:70%;font-size:10px;line-height:14px;color:#b08d3c;
  background:linear-gradient(90deg,transparent,#b08d3c 30%,#b08d3c 43%,transparent 43%,transparent 57%,#b08d3c 57%,#b08d3c 70%,transparent) center/100% 1px no-repeat}
.adc-kd h3.wp-block-heading{display:flex;align-items:center;gap:12px;font-size:19px!important;font-weight:700;font-style:italic;margin:20px 0 10px!important}
.adc-kd h3.wp-block-heading::before,.adc-kd h3.wp-block-heading::after{content:"";flex:1;min-width:16px;height:3px;border-top:1px solid #b08d3c;border-bottom:1px solid #b08d3c}

.adc-kd p{margin:0 0 10px!important;color:inherit!important;font-family:inherit!important;font-size:inherit!important;line-height:inherit!important;letter-spacing:0!important}
.adc-kd strong{color:#0000ee;font-weight:700}
.adc-kd h2 + p{text-align:center}
.adc-kd h2 + p + p{display:flow-root}
.adc-kd h2 + p + p::first-letter{float:left;font-size:49px;line-height:.92;font-weight:700;color:#0000ee;margin:3px 8px 0 0;text-shadow:2px 2px 0 rgba(176,141,60,.55)}

.adc-kd p.adc-kd-ferman{text-align:center;font-size:17px!important;line-height:1.45!important;margin:14px 0!important;padding:11px 12px;
  border-top:3px double #0000ee;border-bottom:3px double #0000ee;background:rgba(0,0,238,.055)}

.adc-kd p.has-text-align-right{text-align:right;font-size:24px!important;line-height:1.2!important;color:#0000ee!important;margin:4px 6px 0 0!important}

.adc-kd figure.wp-block-pullquote{margin:14px 0 0!important;padding:12px 0 0!important;border:0!important;border-top:1px solid #b08d3c!important;background:none!important;box-shadow:none!important;font-size:16px!important;text-align:center}
.adc-kd .wp-block-pullquote blockquote{margin:0!important;padding:0!important;border:0!important}
.adc-kd .wp-block-pullquote p{margin:0!important;font-size:16px!important}
.adc-kd .wp-block-pullquote mark{color:#6b5320!important}

@media(max-width:600px){
  .entry-content > .adc-kd{padding:30px 20px 22px;font-size:15.5px;line-height:1.58;box-shadow:4px 4px 0 #0000ee}
  .adc-kd h2.wp-block-heading{font-size:26px!important}
  .adc-kd h3.wp-block-heading{font-size:17px!important;gap:8px}
}

/* Karanlık mod */
html.adc-karanlik .entry-content > .adc-kd{background:#1f1b2b!important;border-color:#625bc9!important;box-shadow:6px 6px 0 #3d3878!important;color:#ece6d6!important}
html.adc-karanlik .adc-kd-serlevha{background:#3d3878!important;border-color:#625bc9!important;color:#fff!important}
html.adc-karanlik .adc-kd-kose{background:#a9a6f2!important;box-shadow:0 0 0 2px #1f1b2b,0 0 0 3px #b08d3c!important}
html.adc-karanlik .adc-kd h2.wp-block-heading,html.adc-karanlik .adc-kd h3.wp-block-heading,html.adc-karanlik .adc-kd strong,html.adc-karanlik .adc-kd p.has-text-align-right,html.adc-karanlik .adc-kd h2 + p + p::first-letter{color:#b9b6ff!important}
html.adc-karanlik .adc-kd .wp-block-pullquote mark{color:#d9bd74!important}
</style>
    <?php
}, 40 );
