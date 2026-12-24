// QG : ateliers en ligne (accès, contenu, réponses) · extrait WPCode

function qg_ateliers() {
    return array(
        'cap-2027' => array(
            'titre' => 'Cap 2027 : objectifs et ventes',
            'resume' => 'Ton objectif de CA en 3 paliers, ton cycle de vente et ton plan pour signer tes clients.',
            'produits' => array(236, 238),
            'item' => 3,
            'item_membre' => 4,
            'prix' => 39,
            'prix_membre' => 19,
            'page' => '/cap-2027/',
            'fin_vente' => '2027-03-31',
            'etapes' => 7,
        ),
    );
}

function qg_a_achete($uid, $produits) {
    if (!$uid || !$produits) return false;
    global $wpdb;
    $p = $wpdb->prefix;
    $ids = implode(',', array_map('intval', $produits));
    $n = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$p}fct_orders o JOIN {$p}fct_order_items i ON i.order_id = o.id JOIN {$p}fct_customers c ON c.id = o.customer_id
         WHERE c.user_id = %d AND i.post_id IN ($ids) AND o.payment_status IN ('paid','partially_refunded')", $uid));
    return $n > 0;
}

function qg_acces_atelier($slug, $uid = 0) {
    if (!$uid) $uid = get_current_user_id();
    if (!$uid) return false;
    if (user_can($uid, 'manage_options')) return true;
    $a = qg_ateliers();
    if (empty($a[$slug])) return false;
    if (qg_a_achete($uid, $a[$slug]['produits'])) return true;
    $offerts = (array) get_user_meta($uid, 'qg_ateliers_offerts', true);
    return in_array($slug, $offerts, true);
}

function qg_a_un_atelier($uid = 0) {
    foreach (qg_ateliers() as $slug => $a) { if (qg_acces_atelier($slug, $uid)) return true; }
    return false;
}

// Le tarif membre est réservé aux membres
add_action('template_redirect', function () {
    if (empty($_GET['fluent-cart']) || $_GET['fluent-cart'] !== 'instant_checkout' || empty($_GET['item_id'])) return;
    $item = intval($_GET['item_id']);
    foreach (qg_ateliers() as $slug => $a) {
        if ($item !== intval($a['item_membre'])) continue;
        if (!is_user_logged_in()) { wp_safe_redirect(wp_login_url(home_url($a['page'] . '?membre=1'))); exit; }
        if (!function_exists('qg_est_membre') || !qg_est_membre()) { wp_safe_redirect(home_url($a['page'] . '?tarif=public#prix')); exit; }
    }
}, 1);

add_action('rest_api_init', function () {
    register_rest_route('qg/v1', '/ateliers', array(
        'methods' => 'GET', 'permission_callback' => function () { return is_user_logged_in(); },
        'callback' => function () {
            $uid = get_current_user_id();
            $membre = function_exists('qg_est_membre') ? qg_est_membre($uid) : false;
            $out = array();
            foreach (qg_ateliers() as $slug => $a) {
                $acces = qg_acces_atelier($slug, $uid);
                $r = json_decode((string) get_user_meta($uid, 'qg_at_' . $slug, true), true);
                $fait = ($r && !empty($r['fait'])) ? count($r['fait']) : 0;
                $out[] = array(
                    'slug' => $slug, 'titre' => $a['titre'], 'resume' => $a['resume'], 'acces' => $acces,
                    'prix' => $membre ? $a['prix_membre'] : $a['prix'], 'prix_public' => $a['prix'],
                    'achat' => home_url('/?fluent-cart=instant_checkout&item_id=' . ($membre ? $a['item_membre'] : $a['item']) . '&quantity=1'),
                    'page' => home_url($a['page']), 'fait' => $fait, 'etapes' => $a['etapes'],
                    'en_vente' => current_time('Y-m-d') <= $a['fin_vente'],
                );
            }
            return array('membre' => $membre, 'ateliers' => $out);
        },
    ));
    register_rest_route('qg/v1', '/atelier/(?P<slug>[a-z0-9-]+)', array(
        array('methods' => 'GET', 'permission_callback' => function ($req) { return qg_acces_atelier($req['slug']); },
            'callback' => function ($req) {
                $c = get_option('qg_atelier_' . $req['slug']);
                $r = get_user_meta(get_current_user_id(), 'qg_at_' . $req['slug'], true);
                return array('contenu' => $c ? json_decode($c, true) : null, 'reponses' => $r ? json_decode($r, true) : null);
            }),
        array('methods' => 'POST', 'permission_callback' => function ($req) { return qg_acces_atelier($req['slug']); },
            'callback' => function ($req) {
                $r = $req->get_param('reponses');
                if (!is_array($r)) return new WP_Error('reponses', 'Données invalides', array('status' => 400));
                $json = wp_json_encode($r);
                if (strlen($json) > 150000) return new WP_Error('reponses', 'Trop de données', array('status' => 400));
                update_user_meta(get_current_user_id(), 'qg_at_' . $req['slug'], wp_slash($json));
                return array('ok' => true);
            }),
        array('methods' => 'PUT', 'permission_callback' => function () { return current_user_can('manage_options'); },
            'callback' => function ($req) {
                $c = $req->get_param('contenu');
                if (!is_array($c)) return new WP_Error('contenu', 'Contenu invalide', array('status' => 400));
                update_option('qg_atelier_' . $req['slug'], wp_json_encode($c, JSON_UNESCAPED_UNICODE), false);
                return array('ok' => true);
            }),
    ));
});
