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
    return is_page('appli');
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
