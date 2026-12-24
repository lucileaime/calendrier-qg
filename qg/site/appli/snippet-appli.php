// QG : appli des membres (qgdesindep.fr/appli)

function qg_est_membre($uid = 0) {
    if (!$uid) $uid = get_current_user_id();
    if (!$uid) return false;
    if (user_can($uid, 'manage_options')) return true;
    global $wpdb;
    $p = $wpdb->prefix;
    $t = $p . 'fcom_space_user';
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t)) === $t) {
        $n = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM `$t` WHERE user_id = %d AND status = 'active'", $uid));
        if ($n > 0) return true;
    }
    $n = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$p}fct_subscriptions s JOIN {$p}fct_customers c ON c.id = s.customer_id WHERE c.user_id = %d AND s.status IN ('active','trialing')", $uid));
    return $n > 0;
}

function qg_est_appli() {
    return is_page('appli') || is_page('ma-fiche');
}

add_action('template_redirect', function () {
    if (isset($_GET['qg_manifest'])) {
        header('Content-Type: application/manifest+json; charset=utf-8');
        echo wp_json_encode(array(
            'name' => 'Le QG des indép’',
            'short_name' => 'Le QG',
            'description' => 'Tes conseils de la semaine, ton pipe et le QG dans ta poche.',
            'start_url' => '/appli/',
            'scope' => '/appli/',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#FFF5E3',
            'theme_color' => '#FFF5E3',
            'lang' => 'fr',
            'icons' => array(
                array('src' => get_option('qg_icone_192'), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'),
                array('src' => get_option('qg_icone_512'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'),
            ),
        ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (isset($_GET['qg_sw'])) {
        header('Content-Type: application/javascript; charset=utf-8');
        header('Cache-Control: no-cache');
        echo "self.addEventListener('install',function(e){self.skipWaiting()});self.addEventListener('activate',function(e){e.waitUntil(self.clients.claim())});self.addEventListener('fetch',function(e){});";
        exit;
    }
    if (!qg_est_appli()) return;
    if (!is_user_logged_in()) { wp_safe_redirect(wp_login_url(home_url('/appli/'))); exit; }
    if (!qg_est_membre()) { wp_safe_redirect(home_url('/le-qg/?appli=1#tarifs')); exit; }
}, 5);

add_filter('show_admin_bar', function ($show) { return qg_est_appli() ? false : $show; }, 99);

add_action('wp_head', function () {
    if (!qg_est_appli()) return;
    $u = wp_get_current_user();
    $prenom = $u->first_name ? $u->first_name : $u->display_name;
    if (strpos($prenom, '@') !== false) $prenom = '';
    $prenom = trim(explode(' ', $prenom)[0]);
    echo '<link rel="manifest" href="/?qg_manifest=1">';
    echo '<meta name="theme-color" content="#FFF5E3">';
    echo '<meta name="apple-mobile-web-app-capable" content="yes"><meta name="mobile-web-app-capable" content="yes">';
    echo '<meta name="apple-mobile-web-app-status-bar-style" content="default"><meta name="apple-mobile-web-app-title" content="Le QG">';
    echo '<link rel="apple-touch-icon" href="' . esc_url(get_option('qg_icone_180')) . '">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">';
    echo '<script>window.QG_APP=' . wp_json_encode(array('nonce' => wp_create_nonce('wp_rest'), 'prenom' => $prenom, 'admin' => current_user_can('manage_options'))) . ';</script>';
}, 1);

add_action('rest_api_init', function () {
    register_rest_route('qg/v1', '/appli', array(
        array('methods' => 'GET', 'permission_callback' => function () { return is_user_logged_in(); },
            'callback' => function () {
                $e = get_user_meta(get_current_user_id(), 'qg_appli', true);
                return array('etat' => $e ? json_decode($e, true) : null);
            }),
        array('methods' => 'POST', 'permission_callback' => function () { return is_user_logged_in(); },
            'callback' => function ($req) {
                $e = $req->get_param('etat');
                if (!is_array($e)) return new WP_Error('etat', 'Données invalides', array('status' => 400));
                $json = wp_json_encode($e);
                if (strlen($json) > 200000) return new WP_Error('etat', 'Trop de données', array('status' => 400));
                update_user_meta(get_current_user_id(), 'qg_appli', wp_slash($json));
                return array('ok' => true);
            }),
        array('methods' => 'PUT', 'permission_callback' => function () { return current_user_can('manage_options'); },
            'callback' => function ($req) {
                foreach (array('192', '512', '180') as $s) {
                    $v = esc_url_raw($req->get_param('icone_' . $s));
                    if ($v) update_option('qg_icone_' . $s, $v);
                }
                return array('ok' => true);
            }),
    ));
});


// Ma fiche : annuaire + infos pour le Mag et les réseaux (membres)
function qg_ma_fiche_id($uid) {
    $p = get_posts(array('post_type' => 'qg_fiche', 'post_status' => array('publish', 'pending', 'draft', 'private'), 'numberposts' => 1, 'meta_key' => 'user_id', 'meta_value' => $uid));
    return $p ? $p[0]->ID : 0;
}
function qg_fiche_champs() {
    return array(
        'prenom' => 'text', 'metier' => 'text', 'ville' => 'text', 'texte' => 'textarea', 'lien' => 'url',
        'google' => 'url', 'instagram' => 'url', 'facebook' => 'url', 'linkedin' => 'url', 'tiktok' => 'url',
        'tel' => 'text', 'email_pro' => 'email', 'adresse' => 'text',
        'mag_histoire' => 'textarea', 'mag_unique' => 'textarea', 'mag_client' => 'textarea', 'mag_actu' => 'textarea',
    );
}
add_action('rest_api_init', function () {
    register_rest_route('qg/v1', '/ma-fiche', array(
        array('methods' => 'GET', 'permission_callback' => function () { return qg_est_membre(); },
            'callback' => function () {
                $uid = get_current_user_id();
                $id = qg_ma_fiche_id($uid);
                $u = wp_get_current_user();
                $out = array('statut' => $id ? get_post_status($id) : 'aucune', 'email_compte' => $u->user_email);
                foreach (qg_fiche_champs() as $k => $t) $out[$k] = $id ? get_post_meta($id, $k, true) : '';
                $out['photo'] = $id ? get_post_meta($id, 'photo', true) : '';
                $out['mag_photos'] = $id ? (array) get_post_meta($id, 'mag_photos', true) : array();
                $out['mag_ok'] = $id ? get_post_meta($id, 'mag_ok', true) : '';
                return $out;
            }),
        array('methods' => 'POST', 'permission_callback' => function () { return qg_est_membre(); },
            'callback' => function ($req) {
                $uid = get_current_user_id();
                $p = $req->get_params();
                if (empty($p['prenom']) || empty($p['metier']) || empty($p['ville'])) return new WP_Error('champs', 'Ton nom, ton métier et ta ville sont obligatoires.', array('status' => 400));
                if (empty($p['consent'])) return new WP_Error('champs', 'Coche la case pour accepter la publication de ta fiche.', array('status' => 400));
                $id = qg_ma_fiche_id($uid);
                $nouveau = !$id;
                $titre = sanitize_text_field($p['prenom']) . ' - ' . sanitize_text_field($p['metier']) . ' - ' . sanitize_text_field($p['ville']);
                if ($nouveau) {
                    $id = wp_insert_post(array('post_type' => 'qg_fiche', 'post_status' => 'pending', 'post_title' => $titre));
                    update_post_meta($id, 'user_id', $uid);
                } else {
                    wp_update_post(array('ID' => $id, 'post_title' => $titre));
                }
                update_post_meta($id, 'type', 'membre');
                update_post_meta($id, 'email', wp_get_current_user()->user_email);
                foreach (qg_fiche_champs() as $k => $t) {
                    $v = isset($p[$k]) ? $p[$k] : '';
                    if ($t === 'url') $v = esc_url_raw($v);
                    elseif ($t === 'email') $v = sanitize_email($v);
                    elseif ($t === 'textarea') $v = mb_substr(sanitize_textarea_field($v), 0, 1500);
                    else $v = sanitize_text_field($v);
                    if ($k === 'texte') $v = mb_substr($v, 0, 300);
                    update_post_meta($id, $k, $v);
                }
                update_post_meta($id, 'consentement', current_time('mysql'));
                update_post_meta($id, 'mag_ok', empty($p['mag_ok']) ? '' : current_time('mysql'));
                $files = $req->get_file_params();
                if (!empty($files)) {
                    require_once ABSPATH . 'wp-admin/includes/file.php';
                    require_once ABSPATH . 'wp-admin/includes/media.php';
                    require_once ABSPATH . 'wp-admin/includes/image.php';
                    $ok = array('image/jpeg', 'image/png', 'image/webp');
                    $up = function ($key) use ($files, $ok) {
                        if (empty($files[$key]['tmp_name']) || $files[$key]['error'] !== 0) return '';
                        if ($files[$key]['size'] > 8 * 1024 * 1024) return '';
                        $ft = wp_check_filetype_and_ext($files[$key]['tmp_name'], $files[$key]['name']);
                        if (!in_array($ft['type'], $ok, true)) return '';
                        $_FILES[$key] = $files[$key];
                        $att = media_handle_upload($key, 0);
                        return is_wp_error($att) ? '' : wp_get_attachment_url($att);
                    };
                    $ph = $up('photo');
                    if ($ph) update_post_meta($id, 'photo', $ph);
                    $mp = (array) get_post_meta($id, 'mag_photos', true);
                    $mp = array_values(array_filter($mp));
                    foreach (array('mag_photo_1', 'mag_photo_2', 'mag_photo_3') as $k) { $u = $up($k); if ($u) $mp[] = $u; }
                    update_post_meta($id, 'mag_photos', array_slice($mp, -6));
                }
                $lignes = array();
                foreach (qg_fiche_champs() as $k => $t) { $v = get_post_meta($id, $k, true); if ($v) $lignes[] = $k . ' : ' . $v; }
                $ph = get_post_meta($id, 'photo', true); if ($ph) $lignes[] = 'photo : ' . $ph;
                foreach ((array) get_post_meta($id, 'mag_photos', true) as $u) if ($u) $lignes[] = 'photo mag : ' . $u;
                $lignes[] = 'Accord Mag et réseaux : ' . (get_post_meta($id, 'mag_ok', true) ? 'oui' : 'non');
                wp_mail('qgdesindep@gmail.com', ($nouveau ? 'Nouvelle fiche membre à valider : ' : 'Fiche membre mise à jour : ') . $titre, implode(PHP_EOL, $lignes) . PHP_EOL . PHP_EOL . ($nouveau ? 'A valider dans WordPress, menu Fiches annuaire (statut « En attente »).' : 'La fiche est déjà en ligne, les changements sont visibles.'));
                return array('ok' => true, 'statut' => get_post_status($id));
            }),
    ));
});
