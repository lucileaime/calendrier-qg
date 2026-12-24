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
    nocache_headers();
    if (!is_user_logged_in()) { wp_safe_redirect(wp_login_url(home_url('/appli/'))); exit; }
    $membre = qg_est_membre();
    if (is_page('ma-fiche')) { if (!$membre) { wp_safe_redirect(home_url('/le-qg/?appli=1#tarifs')); exit; } }
    if (!$membre) { $atelier = function_exists('qg_a_un_atelier') ? qg_a_un_atelier() : false; if (!$atelier) { wp_safe_redirect(home_url('/le-qg/?appli=1#tarifs')); exit; } }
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
    echo '<script>window.QG_APP=' . wp_json_encode(array('nonce' => wp_create_nonce('wp_rest'), 'prenom' => $prenom, 'admin' => current_user_can('manage_options'), 'membre' => qg_est_membre())) . ';</script>';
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
                wp_mail('qgdesindep@gmail.com', ($nouveau ? 'Nouvelle fiche membre à valider : ' : 'Fiche membre mise à jour : ') . $titre, implode(PHP_EOL, $lignes) . PHP_EOL . PHP_EOL . ($nouveau ? 'Aperçu et validation en un clic : ' . home_url('/?qg_apercu=' . $id) : 'La fiche est déjà en ligne, les changements sont visibles. Aperçu : ' . home_url('/?qg_apercu=' . $id)));
                return array('ok' => true, 'statut' => get_post_status($id));
            }),
    ));
});


// Aperçu d'une fiche annuaire avant publication (administratrice) : /?qg_apercu=ID
add_filter('post_row_actions', function ($actions, $post) {
    if ($post->post_type === 'qg_fiche') {
        $actions = array('qg_apercu' => '<a href="' . esc_url(home_url('/?qg_apercu=' . $post->ID)) . '" style="font-weight:600">Aperçu et validation</a>') + $actions;
    }
    return $actions;
}, 10, 2);
add_action('template_redirect', function () {
    if (empty($_GET['qg_apercu'])) return;
    if (!current_user_can('manage_options')) { auth_redirect(); exit; }
    $id = intval($_GET['qg_apercu']);
    $p = get_post($id);
    if (!$p || $p->post_type !== 'qg_fiche') { wp_die('Fiche introuvable.'); }
    $msg = '';
    if (!empty($_POST['qg_action']) && wp_verify_nonce($_POST['_qgn'], 'qg_apercu_' . $id)) {
        if ($_POST['qg_action'] === 'publier') { wp_update_post(array('ID' => $id, 'post_status' => 'publish')); $msg = 'La fiche est publiée dans l’annuaire.'; }
        if ($_POST['qg_action'] === 'retirer') { wp_update_post(array('ID' => $id, 'post_status' => 'pending')); $msg = 'La fiche est retirée de l’annuaire (en attente).'; }
        $p = get_post($id);
    }
    $m = function ($k) use ($id) { return get_post_meta($id, $k, true); };
    $type = $m('type') ? $m('type') : 'simple';
    $nom = $m('prenom');
    $statut = $p->post_status === 'publish' ? 'En ligne dans l’annuaire' : 'En attente de validation';
    $liens = '';
    foreach (array('google' => 'Fiche Google', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok') as $k => $l) {
        if ($m($k)) $liens .= '<a href="' . esc_url($m($k)) . '" target="_blank" rel="noopener">' . $l . '</a>';
    }
    $coord = '';
    if ($m('adresse')) $coord .= '<li><small>Adresse</small><span>' . esc_html($m('adresse')) . '</span><a class="it" href="' . esc_url('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($m('adresse'))) . '" target="_blank" rel="noopener">Itinéraire ↗</a></li>';
    if ($m('tel')) $coord .= '<li><small>Téléphone</small><a href="tel:' . esc_attr(str_replace(' ', '', $m('tel'))) . '">' . esc_html($m('tel')) . '</a></li>';
    if ($m('email_pro')) $coord .= '<li><small>E-mail</small><a href="mailto:' . esc_attr($m('email_pro')) . '">' . esc_html($m('email_pro')) . '</a></li>';
    if ($type === 'membre') {
        $carte = '<article class="mf">' . ($m('photo') ? '<img class="mf-ph" src="' . esc_url($m('photo')) . '" alt="">' : '<div class="mf-ph">' . esc_html(mb_substr($nom ? $nom : '?', 0, 1)) . '</div>')
            . '<div class="mf-b"><div class="mf-tag">Membre du QG</div><h3>' . esc_html($nom) . '</h3><div class="mf-meta">' . esc_html($m('metier')) . ' · ' . esc_html($m('ville')) . '</div>'
            . ($m('texte') ? '<p>' . esc_html($m('texte')) . '</p>' : '')
            . ($coord ? '<ul class="mf-co">' . $coord . '</ul>' : '') . ($liens ? '<div class="mf-rs">' . $liens . '</div>' : '')
            . ($m('lien') ? '<a class="mf-cta" href="' . esc_url($m('lien')) . '" target="_blank" rel="noopener">Voir son site ↗</a>' : '')
            . '</div></article>';
    } else {
        $carte = '<div class="sf"><div class="sh"><span class="si">' . esc_html(mb_substr($nom ? $nom : '?', 0, 1)) . '</span><div><b>' . esc_html($nom) . '</b><span>' . esc_html($m('metier')) . ' · ' . esc_html($m('ville')) . '</span></div></div>'
            . ($m('texte') ? '<p>' . esc_html($m('texte')) . '</p>' : '<p class="note">Pas de description renseignée.</p>')
            . ($m('lien') ? '<a class="sl" href="' . esc_url($m('lien')) . '" target="_blank" rel="noopener">Voir son site ↗</a>' : '<p class="note">Pas de lien vers un site ou un réseau renseigné.</p>')
            . '</div><p class="note" style="margin-top:10px">Fiche simple : elle s’affiche dans « Les autres indépendants », sous les fiches des membres.</p>';
    }
    $mag = '';
    foreach (array('mag_histoire' => 'Son histoire', 'mag_unique' => 'Ce qui rend son travail unique', 'mag_client' => 'Son client idéal', 'mag_actu' => 'Actualité ou offre à mettre en avant') as $k => $l) {
        if ($m($k)) $mag .= '<h4>' . $l . '</h4><p>' . nl2br(esc_html($m($k))) . '</p>';
    }
    $photos = '';
    foreach ((array) $m('mag_photos') as $u) if ($u) $photos .= '<a href="' . esc_url($u) . '" target="_blank"><img src="' . esc_url($u) . '" alt=""></a>';
    if ($photos) $mag .= '<h4>Photos</h4><div class="gal">' . $photos . '</div>';
    if ($mag) $mag .= '<p class="ok">Accord pour le Mag et les réseaux : <b>' . ($m('mag_ok') ? 'oui' : 'non') . '</b></p>';
    $n = wp_nonce_field('qg_apercu_' . $id, '_qgn', true, false);
    $btn = $p->post_status === 'publish'
        ? '<button class="btn alt" name="qg_action" value="retirer">Retirer de l’annuaire</button>'
        : '<button class="btn b-rose" name="qg_action" value="publier">Publier dans l’annuaire</button>';
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Aperçu de la fiche · ' . esc_html($nom) . '</title>'
    . '<link href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;500;600&family=Lexend:wght@400;600;700;800&display=swap" rel="stylesheet">'
    . '<style>@font-face{font-family:Hemis;src:url(/wp-content/uploads/2026/12/Hemis.otf)}body{margin:0;background:#FFF5E3}.qg{--bleu:#0038FF;--rose:#FF008F;--jaune:#FFED00;--parme:#E8D4FF;--creme:#FFF5E3;--noir:#16161D;font-family:Epilogue,Arial,sans-serif;color:var(--noir);max-width:760px;margin:0 auto;padding:30px 18px 60px;line-height:1.55}.qg *{box-sizing:border-box}.qg h1{font-family:Lexend,Arial,sans-serif;font-weight:800;color:var(--bleu);font-size:30px;margin:0 0 6px}.qg .st{display:inline-block;background:var(--parme);color:var(--bleu);font-family:Lexend,Arial,sans-serif;font-weight:700;font-size:13px;border-radius:999px;padding:6px 14px;margin-bottom:22px}.qg .msg{background:var(--jaune);color:var(--bleu);font-weight:700;border-radius:18px;padding:12px 16px;margin-bottom:18px}.qg .lab{font-family:Lexend,Arial,sans-serif;font-weight:700;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--rose);margin:26px 0 10px}.qg .fiche p{margin:0 0 12px}.qg .fiche .lk{font-family:Lexend,sans-serif;font-weight:700;color:var(--rose);text-decoration:none}.qg .note{font-size:13px;opacity:.6}.qg .box{background:#fff;border-radius:28px;padding:24px 26px}.qg h4{font-family:Lexend,Arial,sans-serif;color:var(--bleu);margin:16px 0 4px;font-size:16px}.qg .box h4:first-child{margin-top:0}.qg .gal{display:flex;gap:10px;flex-wrap:wrap}.qg .gal img{width:120px;height:120px;object-fit:cover;border-radius:16px}.qg .acts{display:flex;gap:12px;flex-wrap:wrap;margin-top:26px}.qg .btn{display:inline-flex;align-items:center;gap:10px;font-family:Lexend,Arial,sans-serif;font-weight:700;font-size:16px;padding:14px 26px;border-radius:999px;text-decoration:none;border:0;cursor:pointer}.qg .b-bleu{background:var(--bleu);color:#FFF5E3}.qg .b-rose{background:var(--rose);color:#fff}.qg .sgrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;margin-top:14px}.qg .sf{background:#fff;border-radius:24px;padding:20px 22px;display:flex;flex-direction:column;gap:10px;transition:transform .25s,box-shadow .3s}.qg .sf:hover{transform:translateY(-4px);box-shadow:0 18px 32px rgba(0,56,255,.1)}.qg .sf .sh{display:flex;align-items:center;gap:12px}.qg .sf .si{flex:none;width:46px;height:46px;border-radius:50%;background:var(--parme);color:var(--bleu);display:flex;align-items:center;justify-content:center;font-family:\'Hemis\',\'Lexend\',sans-serif;font-size:24px}.qg .sf b{display:block;font-family:\'Lexend\',sans-serif;font-size:17px;color:var(--bleu);line-height:1.2}.qg .sf .sh span:not(.si){display:block;font-family:\'Lexend\',sans-serif;font-weight:600;font-size:13px;color:var(--rose);margin-top:2px}.qg .sf p{margin:0;font-size:15px;line-height:1.5}.qg .sf .sl{margin-top:auto;align-self:flex-start;font-family:\'Lexend\',sans-serif;font-weight:700;font-size:14px;color:var(--creme);background:var(--bleu);border-radius:999px;padding:9px 16px;text-decoration:none}.qg .sf .sl:hover{background:var(--rose)}.qg .mf{background:#fff;border-radius:28px;overflow:hidden;display:flex;flex-direction:column;transition:transform .25s,box-shadow .3s}.qg .mf:hover{transform:translateY(-6px);box-shadow:0 24px 40px rgba(0,56,255,.12)}.qg .mf-ph{aspect-ratio:4/3;width:100%;object-fit:cover;display:block;background:var(--parme)}.qg div.mf-ph{display:flex;align-items:center;justify-content:center;color:var(--bleu);font-family:\'Hemis\',\'Lexend\',sans-serif;font-size:72px}.qg .mf-b{padding:22px 24px 24px;display:flex;flex-direction:column;flex:1}.qg .mf-tag{align-self:flex-start;font-family:\'Lexend\',sans-serif;font-weight:800;font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--bleu);background:var(--jaune);border-radius:999px;padding:5px 12px;margin-bottom:10px}.qg .mf h3{font-family:\'Lexend\',sans-serif;font-weight:800;color:var(--bleu);font-size:22px;line-height:1.2;margin:0 0 4px}.qg .mf-meta{font-family:\'Lexend\',sans-serif;font-weight:600;font-size:14px;color:var(--noir);opacity:.7;margin-bottom:14px}.qg .mf-b>p{font-size:15px;line-height:1.55;margin:0 0 16px}.qg .mf-co{list-style:none;margin:0 0 16px;padding:14px 0 0;border-top:1px solid rgba(0,56,255,.15);display:flex;flex-direction:column;gap:10px}.qg .mf-co li{display:flex;flex-direction:column;gap:1px;font-size:15px}.qg .mf-co small{font-family:\'Lexend\',sans-serif;font-weight:700;font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--bleu);opacity:.6}.qg .mf-co a{color:var(--bleu);text-decoration:none;font-weight:500;word-break:break-word}.qg .mf-co a:hover{color:var(--rose)}.qg .mf-co .it{font-family:\'Lexend\',sans-serif;font-weight:700;font-size:13px;color:var(--rose)}.qg .mf-rs{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 18px}.qg .mf-rs a{font-family:\'Lexend\',sans-serif;font-weight:700;font-size:13px;color:var(--bleu);border:2px solid var(--bleu);border-radius:999px;padding:6px 13px;text-decoration:none;transition:background .2s,color .2s}.qg .mf-rs a:hover{background:var(--bleu);color:var(--creme)}.qg .mf-cta{margin-top:auto;display:flex;justify-content:center;align-items:center;gap:8px;font-family:\'Lexend\',sans-serif;font-weight:700;font-size:15px;color:var(--creme);background:var(--bleu);border-radius:999px;padding:14px 20px;text-decoration:none;transition:background .2s}.qg .mf-cta:hover{background:var(--rose)}.qg .alt{background:#fff;color:var(--bleu);border:2px solid var(--bleu)}.qg a.back{color:var(--bleu);font-family:Lexend,sans-serif;font-weight:600;font-size:14px;text-decoration:none}'
    . '.qg .fiche{background:#fff;border-radius:28px;padding:28px;transition:transform .25s,box-shadow .3s}.qg .fiche:hover{transform:translateY(-6px);box-shadow:0 24px 40px rgba(0,56,255,.12)}.qg .fiche .av{width:64px;height:64px;border-radius:50%;object-fit:cover;margin-bottom:14px}.qg .fiche h3{color:var(--bleu);font-size:21px;margin-bottom:4px}.qg .fiche .flinks{display:flex;flex-wrap:wrap;gap:6px 14px;margin:4px 0 12px}.qg .fiche .flinks a{font-family:\'Lexend\',sans-serif;font-weight:700;font-size:14px;color:var(--rose);text-decoration:none}.qg .fiche .fcoord{display:flex;flex-direction:column;gap:2px;font-size:14px;margin:0 0 10px}.qg .fiche .fcoord a{color:var(--bleu);text-decoration:none}.qg .fiche .meta{font-family:\'Lexend\',Arial,sans-serif;font-weight:600;color:var(--rose);font-size:14px;margin-bottom:10px}.qg .fiche{position:relative}.qg .fiche .mb{position:absolute;top:18px;right:18px;background:var(--jaune);color:var(--bleu);font-family:\'Lexend\',sans-serif;font-weight:800;font-size:11px;padding:5px 10px;border-radius:999px}.qg .av2{display:flex;align-items:center;justify-content:center;background:var(--parme);color:var(--bleu);font-family:\'Hemis\',\'Lexend\',sans-serif;font-size:30px}' . '</style></head><body><div class="qg">'
    . '<a class="back" href="' . esc_url(admin_url('edit.php?post_type=qg_fiche')) . '">← Toutes les fiches</a>'
    . '<h1 style="margin-top:14px">Aperçu de la fiche</h1><span class="st">' . $statut . '</span>'
    . ($msg ? '<div class="msg">' . $msg . '</div>' : '')
    . '<div class="lab">Comme dans l’annuaire</div><div style="max-width:380px">' . $carte . '</div>'
    . ($mag ? '<div class="lab">Pour le Mag et les réseaux</div><div class="box">' . $mag . '</div>' : '')
    . '<form method="post" class="acts">' . $n . $btn . '<a class="btn alt" href="' . esc_url(get_edit_post_link($id, 'raw')) . '">Modifier dans WordPress</a></form>'
    . '</div></body></html>';
    exit;
}, 4);
