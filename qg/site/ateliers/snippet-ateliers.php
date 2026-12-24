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
            'etapes' => 10,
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
add_action('init', function () {
    if (empty($_GET['fluent-cart']) || $_GET['fluent-cart'] !== 'instant_checkout' || empty($_GET['item_id'])) return;
    $item = intval($_GET['item_id']);
    // Offre « 3 mois offerts » : uniquement avec le lien personnel
    if ($item === 5 && (empty($_GET['cle']) || strtoupper($_GET['cle']) !== 'SABINE3MOIS')) { wp_safe_redirect(home_url('/le-qg/')); exit; }
    foreach (qg_ateliers() as $slug => $a) {
        if ($item !== intval($a['item_membre'])) continue;
        if (!is_user_logged_in()) { wp_safe_redirect(wp_login_url(home_url($a['page'] . '?membre=1'))); exit; }
        if (!function_exists('qg_est_membre') || !qg_est_membre()) { wp_safe_redirect(home_url($a['page'] . '?tarif=public#prix')); exit; }
    }
}, 0);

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
                return array('contenu' => $c ? json_decode($c, true) : null, 'reponses' => $r ? json_decode($r) : null);
            }),
        array('methods' => 'POST', 'permission_callback' => function ($req) { return qg_acces_atelier($req['slug']); },
            'callback' => function ($req) {
                $r = json_decode($req->get_body());
                $r = ($r && isset($r->reponses)) ? $r->reponses : null;
                if (!is_object($r)) return new WP_Error('reponses', 'Données invalides', array('status' => 400));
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

// Rappels par e-mail : relance à J+7 si l'atelier n'est pas fini, suivi le 1er de chaque mois, point d'étape fin mars
function qg_at_mail($u, $sujet, $titre, $corps, $bouton, $lien) {
    $c = '#0038FF'; $r = '#FF008F';
    $prenom = $u->first_name ? $u->first_name : '';
    $html = '<div style="background:#FFF5E3;padding:32px 20px;font-family:Epilogue,Arial,sans-serif">'
        . '<div style="max-width:560px;margin:0 auto;background:#ffffff;border:2px solid #E8D4FF;border-radius:22px;padding:32px;color:' . $c . ';font-size:16px;line-height:1.6">'
        . '<p style="font-family:Lexend,Arial,sans-serif;font-size:22px;font-weight:700;margin:0 0 14px">' . esc_html($titre) . '</p>'
        . ($prenom ? '<p>Bonjour ' . esc_html($prenom) . ',</p>' : '<p>Bonjour,</p>') . $corps
        . '<p style="margin:26px 0"><a href="' . esc_url($lien) . '" style="background:' . $r . ';color:#ffffff;font-family:Lexend,Arial,sans-serif;font-weight:700;text-decoration:none;border-radius:999px;padding:14px 24px;display:inline-block">' . esc_html($bouton) . '</a></p>'
        . '<p>À très vite,<br>Lucile</p>'
        . '<p style="font-size:12px;opacity:.7;margin-top:24px">Tu reçois cet e-mail parce que tu as l’atelier Cap 2027. Pour ne plus recevoir les rappels mensuels, décoche l’option dans ton suivi, dans l’appli. Le QG des indép’ · Lucile Mollard EI</p>'
        . '</div></div>';
    return wp_mail($u->user_email, $sujet, $html, array('Content-Type: text/html; charset=UTF-8', 'Reply-To: Le QG des indép’ <qgdesindep@gmail.com>'));
}

function qg_ateliers_rappels() {
    global $wpdb;
    $p = $wpdb->prefix;
    $a = qg_ateliers();
    $at = $a['cap-2027'];
    $ids = implode(',', array_map('intval', $at['produits']));
    $rows = $wpdb->get_results("SELECT c.user_id AS uid, MIN(o.created_at) AS d FROM {$p}fct_orders o JOIN {$p}fct_order_items i ON i.order_id = o.id JOIN {$p}fct_customers c ON c.id = o.customer_id WHERE i.post_id IN ($ids) AND o.payment_status IN ('paid','partially_refunded') AND c.user_id > 0 GROUP BY c.user_id");
    $today = current_time('Y-m-d');
    $jour = (int) current_time('j');
    $mois = array('janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre');
    $lien = home_url('/appli/#atelier/cap-2027');
    foreach ((array) $rows as $row) {
        $u = get_userdata((int) $row->uid);
        if (!$u) continue;
        $r = json_decode((string) get_user_meta($u->ID, 'qg_at_cap-2027', true), true);
        if (!is_array($r)) $r = array();
        $sent = get_user_meta($u->ID, 'qg_at_mails', true);
        if (!is_array($sent)) $sent = array();
        $fait = !empty($r['fait']) ? count($r['fait']) : 0;
        $rappels = !isset($r['rappels']) || $r['rappels'];
        $jours = floor((current_time('timestamp') - strtotime($row->d)) / 86400);
        if ($jours >= 7 && $fait < $at['etapes'] && empty($sent['j7'])) {
            $corps = '<p>Il y a une semaine, tu as commencé Cap 2027. ' . ($fait ? 'Tu en es à ' . $fait . ' étape' . ($fait > 1 ? 's' : '') . ' sur ' . $at['etapes'] . ' : bravo, continue sur ta lancée.' : 'Tu n’as pas encore ouvert la première étape : elle prend 5 minutes.') . '</p><p>Une étape, c’est 15 à 25 minutes. Bloque un créneau cette semaine, prends un café, et avance d’une étape. Tes réponses sont enregistrées : tu reprends exactement là où tu en étais.</p>';
            if (qg_at_mail($u, 'Ton plan 2027 t’attend', 'On continue Cap 2027 ?', $corps, 'Je reprends mon atelier', $lien)) $sent['j7'] = $today;
        }
        $cle = 'm' . current_time('Y-m');
        if ($rappels && $jour === 1 && current_time('Y') === '2027' && current_time('n') > 1 && empty($sent[$cle])) {
            $prec = $mois[(int) current_time('n') - 2];
            $corps = '<p>C’est le 1er du mois : le bon moment pour noter tes chiffres de ' . $prec . ' dans ton suivi. Prévois un quart d’heure pour rassembler ton CA, tes clients signés et tes conversations.</p><p>Ton CA, tes clients signés, tes conversations : l’atelier compare avec ton objectif et te dit quoi faire ce mois-ci.</p>';
            if (!(function_exists('qg_est_membre') ? qg_est_membre($u->ID) : true)) $corps .= qg_at_qg_html();
            if (qg_at_mail($u, 'Ton rendez-vous du mois : ton suivi de ' . $prec, 'Ton point du mois', $corps, 'Je remplis mon suivi', home_url('/appli/#atelier/cap-2027/suivi'))) $sent[$cle] = $today;
        }
        if ($today >= '2027-03-31' && $today <= '2027-04-10' && empty($sent['mars'])) {
            $corps = '<p>Le 1er trimestre est terminé. Ton point d’étape est ouvert dans l’atelier : tu compares tes vrais chiffres à ton objectif et tu ajustes ton plan pour le 2e trimestre.</p><p>Compte 15 minutes. C’est ce qui fait la différence entre un plan qu’on oublie et une année qui avance.</p>';
            if (qg_at_mail($u, 'Ton point d’étape de fin mars est ouvert', 'Ton 1er trimestre, on en parle ?', $corps, 'Je fais mon point d’étape', $lien)) $sent['mars'] = $today;
        }
        update_user_meta($u->ID, 'qg_at_mails', $sent);
    }
}
add_action('qg_ateliers_rappels', 'qg_ateliers_rappels');
add_action('init', function () {
    if (!wp_next_scheduled('qg_ateliers_rappels')) {
        wp_schedule_event(strtotime('tomorrow 08:00') + 60, 'daily', 'qg_ateliers_rappels');
    }
});

function qg_at_qg_html() {
    $prix = current_time('Y-m-d') < '2027-02-01' ? '24 € par mois au tarif fondateur, jusqu’au 31 janvier' : '29 € par mois';
    return '<div style="background:#E8D4FF;border-radius:18px;padding:18px 20px;margin:22px 0 0"><p style="margin:0 0 8px;font-family:Lexend,Arial,sans-serif;font-weight:700;font-size:17px">Et si tu n’avançais plus seule ?</p>'
        . '<p style="margin:0 0 10px">Le QG des indép’, c’est 3 conseils par semaine dans ton appli, ton pipe de vente, un live par mois, l’entraide entre indépendants, l’annuaire, et tes prochains ateliers au tarif membre. ' . $prix . '.</p>'
        . '<p style="margin:0"><a href="https://qgdesindep.fr/le-qg/" style="color:#FF008F;font-weight:700">Je découvre le QG</a></p></div>';
}

// Traduction de la période d'essai (offre 3 mois offerts)
add_filter('gettext', function ($t, $o, $d) {
    if (stripos($o, 'Free Trial') !== false || stripos($t, 'Free Trial') !== false) {
        return str_ireplace(array('Free Trial', 'days', 'day'), array('Offert', 'jours', 'jour'), $t);
    }
    return $t;
}, 10, 3);
