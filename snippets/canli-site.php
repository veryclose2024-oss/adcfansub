<?php

/**
 * Canlı site
 * Sayfayı yenilemeden yeni şeylerden haberdar olmak için (Sorun bildirimi #16374):
 * - Akışta (/etkinlik): başkası yeni gönderi paylaşınca ekranın üstünde küçük bir
 *   "✨ 3 yeni gönderi ↑" balonu çıkar. Dokununca akışın başına kayar ve yeni gönderiler yüklenir.
 *   Kendiliğinden içerik eklemez, okuduğun yer kaymaz (Instagram gibi). Misafirler de görür.
 * - 🔔 zil sayısı ve listesi canlı güncellenir, yeni bildirim gelince zil bir kez sallanır.
 * - Profilim düğmesindeki kırmızı mesaj balonu canlı güncellenir (mesaj-balonu.php gerekli).
 * Siteyi yormasın diye:
 * - Sekme açık ve ekrandayken 30 saniyede bir çok küçük bir kontrol yapılır (tek AJAX isteği).
 * - Sekme arka plandaysa hiç kontrol yapılmaz; geri dönünce hemen bir kez bakar.
 * - 5 dakika dokunulmazsa 2 dakikada bire düşer, 30 dakika dokunulmazsa durur (dokununca devam).
 * - Hata olursa bekleme süresi uzar (en fazla 5 dk).
 * - BuddyPress'in kendi 15 saniyelik "yeni etkinlik" kontrolü kapatılır (aynı işi iki kez yapmasın).
 * Misafirlerde sadece akış sayfasında çalışır. AJAX: adc_canli. CSS öneki adc-canli-
 */

function adc_canli_ayar() {
    return array(
        'aralik' => 30,  // saniye: ekrandayken kaç saniyede bir bakılsın
        'yavas'  => 120, // saniye: 5 dk dokunulmazsa
    );
}

// BuddyPress'in kendi Heartbeat kontrolü ("Load Newest") kapansın, işi bu snippet yapıyor
add_filter( 'bp_activity_do_heartbeat', '__return_false', 99 );

// Akışta görünen türler (buddypressakis + oyun-duyurulari ile aynı)
function adc_canli_turler( $secim ) {
    $turler = array( 'activity_update', 'rtmedia_update' );
    if ( function_exists( 'adc_duyuru_oyunlar' ) ) { $turler[] = 'adc_oyun_duyuru'; }
    if ( in_array( $secim, array( 'activity_update', 'rtmedia_update' ), true ) ) { $turler = array( $secim ); }
    return $turler;
}

function adc_canli_son_id() {
    global $wpdb;
    if ( ! function_exists( 'buddypress' ) || empty( buddypress()->activity->table_name ) ) { return 0; }
    return (int) $wpdb->get_var( 'SELECT MAX(id) FROM ' . buddypress()->activity->table_name );
}

// Zil değişti mi? (okunmamış sayısı + en son bildirim; çok ucuz tek sorgu)
function adc_canli_zil_imza( $uid ) {
    global $wpdb;
    $bp = buddypress();
    if ( ! $uid || empty( $bp->notifications->table_name ) ) { return ''; }
    $r = $wpdb->get_row( $wpdb->prepare(
        "SELECT COALESCE(SUM(is_new),0) AS y, COALESCE(MAX(id),0) AS m, COUNT(*) AS t FROM {$bp->notifications->table_name} WHERE user_id = %d AND component_name <> 'messages'",
        $uid
    ) );
    return $r ? $r->y . '-' . $r->m . '-' . $r->t : '';
}

// Zil listesini bildirim-zili.php ile aynı biçimde çizer
function adc_canli_zil_html( $liste ) {
    if ( ! $liste ) {
        return '<div class="adc-zil-bos">Şimdilik sessiz sakin 🌙<br><small>Biri seni beğenince, oyunda geçince ya da yeni rozet kazanınca burada görünecek.</small></div>';
    }
    $h = '';
    foreach ( $liste as $s ) {
        if ( ! empty( $s['kisi'] ) ) {
            $ikon = '<img src="' . esc_url( bp_core_fetch_avatar( array( 'item_id' => (int) $s['kisi'], 'object' => 'user', 'type' => 'thumb', 'html' => false ) ) ) . '" alt="" loading="lazy"><i>' . esc_html( $s['ikon'] ) . '</i>';
        } elseif ( ! empty( $s['ikon_html'] ) ) {
            $ikon = '<b class="adc-zil-svg">' . $s['ikon_html'] . '</b>'; // sunucuda üretilen rozet SVG'si
        } else {
            $ikon = '<b>' . esc_html( $s['ikon'] ) . '</b>';
        }
        $h .= '<a class="adc-zil-satir' . ( $s['yeni'] ? ' yeni' : '' ) . '" href="' . esc_url( $s['link'] ) . '"><span class="adc-zil-ikon">' . $ikon . '</span>'
            . '<span class="adc-zil-yazi">' . esc_html( $s['text'] ) . ' <small>' . esc_html( $s['zaman'] ) . '</small></span></a>';
    }
    return $h;
}

function adc_canli_mesaj( $uid ) {
    if ( function_exists( 'adc_mb_sayi' ) ) { return adc_mb_sayi( $uid ); }
    if ( function_exists( 'bp_is_active' ) && bp_is_active( 'messages' ) && function_exists( 'bp_get_total_unread_messages_count' ) ) {
        return (int) bp_get_total_unread_messages_count( $uid );
    }
    return 0;
}

// ===== Kontrol isteği =====
function adc_canli_kontrol() {
    if ( ! function_exists( 'bp_is_active' ) ) { wp_send_json_success( array() ); }
    $uid = get_current_user_id();
    $out = array();

    // Akış: benden sonra paylaşılan, kendi gönderim olmayan, görünür gönderi sayısı (en fazla 10)
    if ( isset( $_POST['son'] ) && bp_is_active( 'activity' ) ) {
        $son   = max( 0, (int) $_POST['son'] );
        $secim = isset( $_POST['tur'] ) ? sanitize_key( wp_unslash( $_POST['tur'] ) ) : '';
        $kosul = function( $w ) use ( $son, $uid ) {
            $w['adc_canli'] = sprintf( 'a.id > %d AND a.user_id <> %d', $son, $uid );
            return $w;
        };
        add_filter( 'bp_activity_get_where_conditions', $kosul, 999 );
        $r = bp_activity_get( array(
            'per_page'          => 10,
            'page'              => 1,
            'fields'            => 'ids',
            'display_comments'  => false,
            'show_hidden'       => false,
            'spam'              => 'ham_only',
            'update_meta_cache' => false,
            'count_total'       => false,
            'filter'            => array( 'action' => adc_canli_turler( $secim ) ),
        ) );
        remove_filter( 'bp_activity_get_where_conditions', $kosul, 999 );
        $idler = array_map( 'intval', (array) ( $r['activities'] ?? array() ) );
        $out['yeni'] = count( $idler );
        $out['max']  = $idler ? max( $idler ) : $son;
    }

    if ( $uid ) {
        if ( bp_is_active( 'notifications' ) ) {
            $imza = adc_canli_zil_imza( $uid );
            if ( $imza !== ( isset( $_POST['imza'] ) ? sanitize_text_field( wp_unslash( $_POST['imza'] ) ) : '' ) ) {
                $zil = array( 'imza' => $imza );
                if ( function_exists( 'adc_bl_liste' ) ) {
                    $liste       = adc_bl_liste( $uid );
                    $zil['sayi'] = count( array_filter( $liste, function( $s ) { return $s['yeni']; } ) );
                    $zil['html'] = adc_canli_zil_html( $liste );
                } else {
                    $zil['sayi'] = (int) bp_notifications_get_unread_notification_count( $uid );
                }
                $out['zil'] = $zil;
            }
        }
        $out['mesaj'] = adc_canli_mesaj( $uid );
    }
    wp_send_json_success( $out );
}
add_action( 'wp_ajax_adc_canli', 'adc_canli_kontrol' );
add_action( 'wp_ajax_nopriv_adc_canli', 'adc_canli_kontrol' );

// ===== Sayfa tarafı =====
add_action( 'wp_footer', function() {
    if ( ! function_exists( 'bp_is_active' ) ) { return; }
    $uid  = get_current_user_id();
    $akis = function_exists( 'bp_is_activity_directory' ) && bp_is_activity_directory();
    if ( ! $uid && ! $akis ) { return; }
    $ayar = adc_canli_ayar();
    $c = array(
        'url'    => admin_url( 'admin-ajax.php' ),
        'akis'   => $akis,
        'giris'  => (bool) $uid,
        'son'    => $akis ? adc_canli_son_id() : 0,
        'imza'   => ( $uid && bp_is_active( 'notifications' ) ) ? adc_canli_zil_imza( $uid ) : '',
        'nonce'  => $uid ? wp_create_nonce( 'adc_bildirim' ) : '',
        'aralik' => (int) $ayar['aralik'] * 1000,
        'yavas'  => (int) $ayar['yavas'] * 1000,
    );
    ?>
<?php if ( $akis ) : ?>
<style id="adc-canli">
.adc-canli-hap {
  position: fixed; left: 50%; top: calc(var(--wp-admin--admin-bar--height, 0px) + 12px); z-index: 99980;
  transform: translate(-50%, -160%); opacity: 0; pointer-events: none;
  display: flex; align-items: center; gap: 6px; margin: 0; padding: 7px 14px;
  background: #fff; color: #0000ee; border: 2px solid #0000ee; border-radius: 999px;
  box-shadow: 3px 3px 0 #0000ee; font: 700 13px/1.1 monospace; letter-spacing: .3px;
  cursor: pointer; white-space: nowrap; transition: transform .25s steps(4), opacity .2s;
}
.adc-canli-hap.acik { transform: translate(-50%, 0); opacity: 1; pointer-events: auto; }
.adc-canli-hap:active { transform: translate(calc(-50% + 2px), 2px); box-shadow: 1px 1px 0 #0000ee; }
.adc-canli-hap .adc-canli-ok { display: inline-block; animation: adc-canli-zipla 1.2s steps(2) infinite; }
@keyframes adc-canli-zipla { 50% { transform: translateY(-2px); } }
@media (hover: hover) { .adc-canli-hap:hover { background: #f1ebff; } }
@media (prefers-reduced-motion: reduce) { .adc-canli-hap { transition: none; } .adc-canli-hap .adc-canli-ok { animation: none; } }
</style>
<?php endif; ?>
<script>
(function () {
  var C = <?php echo wp_json_encode( $c ); ?>;
  var BOSTA = 5 * 60 * 1000, UYKU = 30 * 60 * 1000, EN_UZUN = 5 * 60 * 1000;
  var zaman = null, hata = 0, sonKontrol = 0, sonHareket = Date.now(), istekte = false, hap = null;

  /* --- Ne zaman bakılsın --- */
  function sure() {
    var b = Date.now() - sonHareket;
    if (b > UYKU) return 0; // uzun süre dokunulmadı: dur
    var s = b > BOSTA ? C.yavas : C.aralik;
    return Math.min(s * Math.pow(2, hata), EN_UZUN);
  }
  function planla(ms) {
    clearTimeout(zaman); zaman = null;
    if (document.hidden) return;
    if (ms == null) ms = sure();
    if (ms) zaman = setTimeout(kontrol, ms);
  }
  var hareketBekle = 0;
  function hareket() {
    var n = Date.now();
    if (n - hareketBekle < 1000) return;
    hareketBekle = n;
    var uyuyordu = n - sonHareket > UYKU;
    sonHareket = n;
    if (uyuyordu || !zaman) planla(n - sonKontrol > C.aralik ? 300 : null);
  }
  ['pointerdown', 'keydown', 'scroll', 'touchstart', 'mousemove', 'wheel'].forEach(function (e) {
    window.addEventListener(e, hareket, { passive: true });
  });
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) { clearTimeout(zaman); zaman = null; return; }
    sonHareket = Date.now();
    planla(Date.now() - sonKontrol > 15000 ? 300 : null);
  });

  /* --- Akış --- */
  function domSon() {
    var m = 0;
    document.querySelectorAll('li[data-bp-activity-id], li.activity-item[id^="activity-"]').forEach(function (li) {
      var v = parseInt(li.getAttribute('data-bp-activity-id') || li.id.replace('activity-', ''), 10);
      if (v > m) m = v;
    });
    return m;
  }
  function filtreKutusu() { return document.querySelector('#activity-filter-by, select[data-bp-filter="activity"]'); }
  function akisUygun() {
    if (!C.akis || !document.querySelector('ul.activity-list, #activity-stream')) return false;
    var kapsam = document.querySelector('[data-bp-object="activity"].selected[data-bp-scope], .activity-type-tabs li.selected[data-bp-scope]');
    if (kapsam && kapsam.getAttribute('data-bp-scope') !== 'all') return false;
    var ara = document.querySelector('#dir-activity-search, .activity-search input[type=search]');
    return !(ara && ara.value.trim());
  }
  function hapKur() {
    if (hap) return hap;
    hap = document.createElement('button');
    hap.type = 'button';
    hap.className = 'adc-canli-hap';
    hap.setAttribute('aria-live', 'polite');
    hap.addEventListener('click', yukle);
    document.body.appendChild(hap);
    return hap;
  }
  var sunucuMax = 0;
  function hapGoster(n) {
    if (!n) { if (hap) hap.classList.remove('acik'); return; }
    hapKur().innerHTML = '<span>✨</span><span>' + (n > 9 ? '9+' : n) + ' yeni gönderi</span><span class="adc-canli-ok">↑</span>';
    hap.classList.add('acik');
  }
  function yukle() {
    hapGoster(0);
    C.son = Math.max(C.son, sunucuMax);
    var liste = document.querySelector('#activity-stream, ul.activity-list');
    if (liste) {
      var y = liste.getBoundingClientRect().top + window.pageYOffset - 90;
      window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
    }
    var sel = filtreKutusu();
    if (sel && window.jQuery) jQuery(sel).trigger('change'); // BuddyPress akışı baştan (yeni gönderilerle) yükler
    else window.location.reload();
  }

  /* --- Zil --- */
  var zilDugme = document.querySelector('.adc-zil-dugme');
  function zilGuncelle(z) {
    if (!zilDugme || !z) return;
    C.imza = z.imza;
    var eski = parseInt(zilDugme.getAttribute('data-sayi'), 10) || 0, n = parseInt(z.sayi, 10) || 0;
    zilDugme.setAttribute('data-sayi', n);
    var s = zilDugme.querySelector('.adc-zil-sayi');
    if (n > 0) {
      if (!s) { s = document.createElement('span'); s.className = 'adc-zil-sayi'; zilDugme.appendChild(s); }
      s.textContent = n > 9 ? '9+' : n;
    } else if (s) { s.remove(); }
    if (n > eski) {
      zilDugme.classList.remove('sallan'); void zilDugme.offsetWidth; zilDugme.classList.add('sallan');
    }
    try { localStorage.setItem('adc_zil_son', String(n)); } catch (e) {}
    var l = document.querySelector('.adc-zil-liste'), p = document.querySelector('.adc-zil-panel');
    if (l && typeof z.html === 'string' && (!p || p.hidden)) l.innerHTML = z.html;
  }
  // Zil sonradan dolduysa açınca okundu say (zilin kendi kodu sadece sayfa açılışındaki sayıyı bilir)
  if (zilDugme && C.nonce) {
    zilDugme.addEventListener('click', function () {
      var p = document.querySelector('.adc-zil-panel');
      if (!p || !p.hidden || !C.canliZil) return;
      if ((parseInt(zilDugme.getAttribute('data-sayi'), 10) || 0) < 1) return;
      var f = new FormData(); f.append('action', 'adc_bildirim_hepsi'); f.append('n', C.nonce);
      fetch(C.url, { method: 'POST', body: f, credentials: 'same-origin' });
      zilDugme.setAttribute('data-sayi', 0);
      var s = zilDugme.querySelector('.adc-zil-sayi'); if (s) s.remove();
      try { localStorage.setItem('adc_zil_son', '0'); } catch (e) {}
    }, true);
  }

  /* --- Kontrol --- */
  function kontrol() {
    zaman = null;
    if (document.hidden || istekte) return;
    if (document.documentElement.classList.contains('adc-om')) { planla(); return; } // mini oyun açık: site beklesin
    var akis = akisUygun();
    if (!akis && !C.giris) { hapGoster(0); planla(); return; }
    istekte = true; sonKontrol = Date.now();
    var f = new FormData();
    f.append('action', 'adc_canli');
    if (akis) {
      C.son = Math.max(C.son, domSon());
      f.append('son', C.son);
      var sel = filtreKutusu();
      f.append('tur', sel ? sel.value : '');
    }
    if (C.giris) f.append('imza', C.imza || '');
    fetch(C.url, { method: 'POST', body: f, credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw r; return r.json(); })
      .then(function (j) {
        var d = (j && j.data) || {};
        hata = 0;
        if (akis && typeof d.yeni === 'number') { sunucuMax = d.max || 0; hapGoster(d.yeni); }
        else hapGoster(0);
        if (d.zil) { C.canliZil = true; zilGuncelle(d.zil); }
        if (typeof d.mesaj === 'number' && window.adcMesajBalonu) window.adcMesajBalonu(d.mesaj);
      })
      .catch(function () { hata = Math.min(hata + 1, 4); })
      .then(function () { istekte = false; planla(); });
  }
  planla();
})();
</script>
    <?php
}, 40 );
