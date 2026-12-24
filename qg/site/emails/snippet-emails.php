// QG : e-mails en français (FluentCart) + e-mail de bienvenue avec accès

add_filter('gettext', function ($t, $text, $domain) {
    if ($domain !== 'fluent-cart') return $t;
    static $map = array(
        'Thank you for your purchase! Your order has been successfully placed and confirmed. Here are your order details.' => 'Merci pour ton inscription ! Ton paiement est confirmé. Voici le récapitulatif de ta commande.',
        'Order Summary' => 'Récapitulatif',
        'Order Date' => 'Date de commande',
        'Order #' => 'Commande n°',
        'Receipt #' => 'Reçu n°',
        'Reg. ID:' => 'SIRET :',
        'Reg. ID' => 'SIRET',
        'Item' => 'Article',
        'ITEM' => 'Article',
        'Qty' => 'Qté',
        'QTY' => 'Qté',
        'Total' => 'Total',
        'TOTAL' => 'Total',
        'Payment Method' => 'Moyen de paiement',
        'Subscription' => 'Abonnement',
        'SUBSCRIPTION' => 'Abonnement',
        'Next Billing Date:' => 'Prochain prélèvement :',
        'Next Billing Date' => 'Prochain prélèvement',
        'Billing Address' => 'Adresse de facturation',
        'BILLING ADDRESS' => 'Adresse de facturation',
        'To download receipt and view your order details, please visit the order details page.' => 'Pour télécharger ton reçu et voir le détail de ta commande, rends-toi sur ton espace client.',
        'View Details' => 'Voir le détail',
        'View Details →' => 'Voir le détail →',
        'Hello %s,' => 'Bonjour %s,',
        'Hello %s' => 'Bonjour %s',
        '%s per month until canceled' => '%s par mois, sans engagement de durée',
        '%s per year until canceled' => '%s par an, sans engagement de durée',
        '%s per six month until canceled' => '%s tous les 6 mois',
        'per six month until canceled' => 'tous les 6 mois',
        'per month until canceled' => 'par mois, sans engagement de durée',
        'per year until canceled' => 'par an, sans engagement de durée',
        'Purchase Successful!' => 'Paiement validé !',
        'Subscription Details' => 'Ton abonnement',
        'Bill To' => 'Facturé à',
        'View Order' => 'Voir ma commande',
        'Download Receipt' => 'Télécharger le reçu',
        'Your order' => 'Ta commande',
        'has been placed successfully.' => 'est bien enregistrée.',
    );
    return isset($map[$text]) ? $map[$text] : $t;
}, 20, 3);

add_action('user_register', function ($user_id) {
    $req = (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '') . ' ' . (isset($_REQUEST['action']) ? $_REQUEST['action'] : '');
    if (strpos($req, 'fluent_cart') === false && strpos($req, 'fluent-cart') === false) return;
    add_action('shutdown', function () use ($user_id) { qg_bienvenue_envoyer($user_id); });
}, 20);

function qg_bienvenue_envoyer($user_id) {
    $user = get_userdata($user_id);
    if (!$user) return;
    $membre = function_exists('qg_est_membre') ? qg_est_membre($user_id) : true;
    $atelier = (!$membre && function_exists('qg_a_un_atelier')) ? qg_a_un_atelier($user_id) : false;
    if ($atelier) { qg_bienvenue_atelier($user); return; }
    $key = get_password_reset_key($user);
    if (is_wp_error($key)) return;
    $lien = network_site_url('wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode($user->user_login), 'login');
    $prenom = $user->first_name ? $user->first_name : $user->display_name;
    $c = '#0038FF'; $r = '#FF008F';
    $html = '<div style="background:#FFF5E3;padding:32px 20px;font-family:Epilogue,Arial,sans-serif">'
        . '<div style="max-width:560px;margin:0 auto;background:#ffffff;border:2px solid #E8D4FF;border-radius:22px;padding:32px;color:' . $c . ';font-size:16px;line-height:1.6">'
        . '<p style="font-family:Lexend,Arial,sans-serif;font-size:24px;font-weight:700;margin:0 0 16px">Bienvenue au QG des indép’, ' . esc_html($prenom) . ' !</p>'
        . '<p>Ton paiement est validé : tu fais maintenant partie des membres fondateurs. Ton tarif fondateur est conservé tant que ton abonnement continue.</p>'
        . '<p style="font-family:Lexend,Arial,sans-serif;font-size:18px;font-weight:700;margin:24px 0 8px">Tes accès</p>'
        . '<p><strong>Ton identifiant :</strong> ' . esc_html($user->user_email) . '<br>'
        . '<strong>Ton mot de passe :</strong> à créer en un clic ici : <a href="' . esc_url($lien) . '" style="color:' . $r . ';font-weight:700">je choisis mon mot de passe</a></p>'
        . '<p><strong>L’espace membres :</strong> <a href="https://qgdesindep.fr/membres/" style="color:' . $r . '">qgdesindep.fr/membres</a><br>'
        . 'Le QG ouvre ses portes le 4 janvier 2027. Tu peux déjà te connecter et compléter ton profil.</p>'
        . '<p><strong>L’appli du QG :</strong> <a href="https://qgdesindep.fr/appli/" style="color:' . $r . '">qgdesindep.fr/appli</a><br>Tes 3 conseils de la semaine et ton pipe de vente. Ouvre-la sur ton téléphone et ajoute-la à ton écran d’accueil.</p>'
        . '<p><strong>Ta fiche au QG :</strong> <a href="https://qgdesindep.fr/ma-fiche/" style="color:' . $r . '">qgdesindep.fr/ma-fiche</a><br>Remplis-la pour apparaître dans l’annuaire et préparer ta mise en avant dans le Mag.</p>'
        . '<p>Pour voir tes factures ou gérer ton abonnement : <a href="https://qgdesindep.fr/account/" style="color:' . $r . '">mon compte</a>.</p>'
        . '<p>Une question ? Écris-moi à <a href="mailto:qgdesindep@gmail.com" style="color:' . $r . '">qgdesindep@gmail.com</a>.</p>'
        . '<p>À très vite au QG,<br>Lucile</p>'
        . '<p style="font-size:12px;opacity:.7;margin-top:24px">Le QG des indép’ · Lucile Mollard EI · SIRET 899 254 403 00020</p>'
        . '</div></div>';
    wp_mail($user->user_email, 'Bienvenue au QG des indép’ : tes accès', $html, array('Content-Type: text/html; charset=UTF-8'));
}

function qg_bienvenue_atelier($user) {
    $key = get_password_reset_key($user);
    if (is_wp_error($key)) return;
    $lien = network_site_url('wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode($user->user_login), 'login');
    $prenom = $user->first_name ? $user->first_name : $user->display_name;
    if (strpos($prenom, '@') !== false) $prenom = '';
    $c = '#0038FF'; $r = '#FF008F';
    $html = '<div style="background:#FFF5E3;padding:32px 20px;font-family:Epilogue,Arial,sans-serif">'
        . '<div style="max-width:560px;margin:0 auto;background:#ffffff;border:2px solid #E8D4FF;border-radius:22px;padding:32px;color:' . $c . ';font-size:16px;line-height:1.6">'
        . '<p style="font-family:Lexend,Arial,sans-serif;font-size:24px;font-weight:700;margin:0 0 16px">Ton atelier t’attend' . ($prenom ? ', ' . esc_html($prenom) : '') . ' !</p>'
        . '<p>Merci pour ton achat. Ton atelier est disponible tout de suite, dans l’appli du QG, sur ton téléphone comme sur ton ordinateur.</p>'
        . '<p style="font-family:Lexend,Arial,sans-serif;font-size:18px;font-weight:700;margin:24px 0 8px">Tes accès</p>'
        . '<p><strong>Ton identifiant :</strong> ' . esc_html($user->user_email) . '<br>'
        . '<strong>Ton mot de passe :</strong> à créer en un clic ici : <a href="' . esc_url($lien) . '" style="color:' . $r . ';font-weight:700">je choisis mon mot de passe</a></p>'
        . '<p><strong>Ton atelier :</strong> <a href="https://qgdesindep.fr/appli/#ateliers" style="color:' . $r . '">qgdesindep.fr/appli</a>, onglet « Ateliers ».<br>Sur ton téléphone, ajoute l’appli à ton écran d’accueil pour la retrouver en un geste.</p>'
        . '<p>Tes réponses s’enregistrent au fur et à mesure : tu peux t’arrêter et reprendre quand tu veux.</p>'
        . '<p>Pour voir ta facture : <a href="https://qgdesindep.fr/account/" style="color:' . $r . '">mon compte</a>.</p>'
        . '<p>Une question ? Écris-moi à <a href="mailto:qgdesindep@gmail.com" style="color:' . $r . '">qgdesindep@gmail.com</a>.</p>'
        . '<p>Belle année 2027,<br>Lucile</p>'
        . '<p style="font-size:12px;opacity:.7;margin-top:24px">Le QG des indép’ · Lucile Mollard EI · SIRET 899 254 403 00020</p>'
        . '</div></div>';
    wp_mail($user->user_email, 'Ton atelier est prêt : tes accès', $html, array('Content-Type: text/html; charset=UTF-8'));
}


// Facture conforme, générée automatiquement à partir de chaque paiement (lien : /?qg_facture=<identifiant de transaction>)
add_action('template_redirect', function () {
    if (empty($_GET['qg_facture'])) return;
    global $wpdb;
    $p = $wpdb->prefix;
    $hash = preg_replace('/[^a-zA-Z0-9]/', '', $_GET['qg_facture']);
    $tx = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$p}fct_order_transactions WHERE uuid = %s LIMIT 1", $hash));
    if (!$tx) { status_header(404); exit('Facture introuvable.'); }
    $o = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$p}fct_orders WHERE id = %d", $tx->order_id));
    if (!$o || $tx->status !== 'succeeded' && $o->payment_status !== 'paid') { status_header(404); exit('Cette facture sera disponible une fois le paiement validé.'); }
    $items = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$p}fct_order_items WHERE order_id = %d", $o->id));
    $addr = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$p}fct_order_addresses WHERE order_id = %d AND type = 'billing' LIMIT 1", $o->id));
    $cust = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$p}fct_customers WHERE id = %d", $o->customer_id));
    $metas = $wpdb->get_results($wpdb->prepare("SELECT meta_key, meta_value FROM {$p}fct_order_meta WHERE order_id = %d", $o->id));
    $company = ''; $siren = '';
    $scan = function ($arr) use (&$company, &$siren) {
        if (!is_array($arr)) return;
        foreach ($arr as $k => $v) {
            if (is_array($v)) continue;
            $lk = strtolower($k);
            if (!$company && strpos($lk, 'company') !== false && strpos($lk, 'store') === false) $company = $v;
            if (!$siren && (strpos($lk, 'legal_registration') !== false || strpos($lk, 'registration_id') !== false)) $siren = $v;
        }
    };
    foreach ($metas as $m) {
        if ($m->meta_key === 'store_business_info') continue;
        $d = json_decode($m->meta_value, true);
        if (is_array($d)) $scan($d); else $scan(array($m->meta_key => $m->meta_value));
    }
    if ($addr && $addr->meta) $scan(json_decode($addr->meta, true));
    $e = function ($c) { return number_format($c / 100, 2, ',', ' ') . ' €'; };
    $date = $o->completed_at ? $o->completed_at : $tx->created_at;
    $date = date_i18n('j F Y', strtotime($date));
    $num = $o->invoice_no ? $o->invoice_no : ('QG-' . $o->id);
    $nom = $addr && $addr->name ? $addr->name : ($cust ? trim($cust->first_name . ' ' . $cust->last_name) : '');
    $lignes = '';
    foreach ($items as $it) {
        $lignes .= '<tr><td>' . esc_html($it->title ? $it->title : $it->post_title) . '<br><small>Abonnement au QG des indép’ (prestation de services en ligne)</small></td><td class="c">' . intval($it->quantity) . '</td><td class="r">' . $e($it->unit_price) . '</td><td class="r">' . $e($it->line_total ? $it->line_total : $it->subtotal) . '</td></tr>';
    }
    $total = $tx->total ? $tx->total : $o->total_amount;
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="robots" content="noindex"><title>Facture ' . esc_html($num) . ' · Le QG des indép’</title>'
    . '<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;700&family=Epilogue:wght@400;600&display=swap" rel="stylesheet">'
    . '<style>body{margin:0;background:#FFF5E3;font-family:Epilogue,Arial,sans-serif;color:#0038FF}.f{max-width:780px;margin:30px auto;background:#fff;border:2px solid #E8D4FF;border-radius:22px;padding:40px}h1{font-family:Lexend,Arial,sans-serif;font-size:30px;margin:0}.top{display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap}.box{margin-top:26px;display:flex;gap:30px;flex-wrap:wrap}.box div{flex:1;min-width:220px;font-size:14px;line-height:1.6}.lab{font-family:Lexend,Arial,sans-serif;font-weight:700;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#FF008F;margin-bottom:4px}table{width:100%;border-collapse:collapse;margin-top:28px;font-size:14px}th{font-family:Lexend,Arial,sans-serif;text-align:left;border-bottom:2px solid #E8D4FF;padding:8px 6px;font-size:12px;text-transform:uppercase}td{padding:12px 6px;border-bottom:1px solid #E8D4FF;vertical-align:top}.r{text-align:right}.c{text-align:center}.tot{margin-top:18px;margin-left:auto;width:300px;font-size:15px}.tot div{display:flex;justify-content:space-between;padding:6px 0}.big{font-family:Lexend,Arial,sans-serif;font-weight:700;font-size:18px;border-top:2px solid #0038FF;margin-top:6px;padding-top:10px}.paid{display:inline-block;margin-top:10px;font-weight:700;color:#F72900}.legal{margin-top:30px;font-size:12px;line-height:1.6;opacity:.85}.btn{display:block;width:max-content;margin:24px auto;background:#0038FF;color:#fff;border:0;border-radius:40px;padding:14px 28px;font-family:Lexend,Arial,sans-serif;font-weight:700;font-size:15px;cursor:pointer}@media print{body{background:#fff}.f{border:0;margin:0;padding:10px}.btn{display:none}}</style></head><body>'
    . '<button class="btn" onclick="window.print()">Télécharger en PDF</button>'
    . '<div class="f"><div class="top"><div><h1>Facture</h1><div>N° ' . esc_html($num) . '<br>Date : ' . esc_html($date) . '</div></div>'
    . '<div style="text-align:right"><img src="https://qgdesindep.fr/wp-content/uploads/2026/12/logo-QG-des-indep-rose.png" alt="" style="height:60px" onerror="this.remove()"></div></div>'
    . '<div class="box"><div><div class="lab">Vendeur</div><strong>Lucile Mollard EI</strong><br>Le QG des indép’<br>569 route de Castellane<br>69270 Cailloux-sur-Fontaines, France<br>SIRET : 899 254 403 00020<br>qgdesindep@gmail.com</div>'
    . '<div><div class="lab">Client</div>' . ($company ? '<strong>' . esc_html($company) . '</strong><br>' : '') . esc_html($nom) . '<br>'
    . ($addr ? esc_html(trim($addr->address_1 . ' ' . $addr->address_2)) . '<br>' . esc_html(trim($addr->postcode . ' ' . $addr->city)) . ', ' . esc_html($addr->country) . '<br>' : '')
    . ($siren ? 'SIREN / SIRET : ' . esc_html($siren) . '<br>' : '') . ($cust ? esc_html($cust->email) : '') . '</div></div>'
    . '<div style="margin-top:18px;font-size:14px"><strong>Catégorie de l’opération :</strong> prestation de services</div>'
    . '<table><thead><tr><th>Désignation</th><th class="c">Qté</th><th class="r">Prix unitaire HT</th><th class="r">Total HT</th></tr></thead><tbody>' . $lignes . '</tbody></table>'
    . '<div class="tot"><div><span>Total HT</span><span>' . $e($total) . '</span></div><div><span>TVA</span><span>0,00 €</span></div><div class="big"><span>Total TTC</span><span>' . $e($total) . '</span></div></div>'
    . '<div class="paid">Facture acquittée le ' . esc_html($date) . ' par ' . esc_html($o->payment_method_title ? $o->payment_method_title : 'PayPal') . '</div>'
    . '<div class="legal">TVA non applicable, article 293 B du CGI.<br>Pas d’escompte pour paiement anticipé. En cas de retard de paiement, pénalités calculées au taux de trois fois le taux d’intérêt légal et, pour les clients professionnels, indemnité forfaitaire de 40 € pour frais de recouvrement (articles L441-10 et D441-5 du Code de commerce).<br>Conditions générales de vente : qgdesindep.fr/conditions-generales-de-vente<br>Médiateur de la consommation : Société Médiation Professionnelle, www.mediateur-consommation-smp.fr, Alteritae, 5 rue Salvaing, 12000 Rodez</div>'
    . '</div></body></html>';
    exit;
});

// Pas de doublon : l'e-mail WordPress « Détails de connexion » est remplacé par l'e-mail de bienvenue du QG pour les achats
add_filter('wp_new_user_notification_email', function ($email) {
    $req = (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '') . ' ' . (isset($_REQUEST['action']) ? $_REQUEST['action'] : '');
    if (strpos($req, 'fluent_cart') !== false || strpos($req, 'fluent-cart') !== false) $email['to'] = '';
    return $email;
}, 20);

// Guides de l'atelier : contact ajouté dans Brevo (liste « QG · Guides ») + e-mail des 5 guides
function qg_brevo_key() {
    $s = get_option('fluentmail-settings');
    if (empty($s['connections'])) return '';
    foreach ($s['connections'] as $c) {
        $p = $c['provider_settings'];
        if ($p['provider'] === 'sendinblue' && !empty($p['api_key'])) {
            $k = $p['api_key'];
            if (empty($p['disable_encryption']) || $p['disable_encryption'] !== 'yes') {
                if (function_exists('fluentMailEncryptDecrypt')) $k = fluentMailEncryptDecrypt($k, 'd');
            }
            return $k;
        }
    }
    return '';
}
function qg_brevo($method, $path, $body = null) {
    $args = array('method' => $method, 'timeout' => 15, 'headers' => array('api-key' => qg_brevo_key(), 'accept' => 'application/json', 'content-type' => 'application/json'));
    if ($body !== null) $args['body'] = wp_json_encode($body);
    $r = wp_remote_request('https://api.brevo.com/v3' . $path, $args);
    if (is_wp_error($r)) return array('code' => 0, 'body' => null);
    return array('code' => wp_remote_retrieve_response_code($r), 'body' => json_decode(wp_remote_retrieve_body($r), true));
}
function qg_brevo_liste($nom) {
    $opt = 'qg_brevo_liste_' . md5($nom);
    $id = intval(get_option($opt));
    if ($id) return $id;
    $l = qg_brevo('GET', '/contacts/lists?limit=50');
    if (!empty($l['body']['lists'])) foreach ($l['body']['lists'] as $x) if ($x['name'] === $nom) { update_option($opt, $x['id']); return $x['id']; }
    $f = qg_brevo('GET', '/contacts/folders?limit=10');
    $folder = !empty($f['body']['folders']) ? $f['body']['folders'][0]['id'] : 0;
    if (!$folder) { $nf = qg_brevo('POST', '/contacts/folders', array('name' => 'Le QG des indép')); $folder = isset($nf['body']['id']) ? $nf['body']['id'] : 0; }
    $c = qg_brevo('POST', '/contacts/lists', array('name' => $nom, 'folderId' => $folder));
    if (!empty($c['body']['id'])) { update_option($opt, $c['body']['id']); return $c['body']['id']; }
    return 0;
}
function qg_guides_email() {
    $g = array(
        array('Ta fiche Google qui fait venir des clients', 'guide-fiche-google'),
        array('Instagram qui fait venir des clients', 'guide-instagram'),
        array('Un site qui te ramène des clients', 'guide-site-qui-ramene-des-clients'),
        array('Prospecter sans forcer', 'guide-prospecter-sans-forcer'),
        array('Trouver des clients chaque mois', 'guide-trouver-des-clients-chaque-mois'),
    );
    $r = '#FF008F';
    $lis = '';
    foreach ($g as $x) $lis .= '<tr><td style="padding:10px 0;border-bottom:1px solid #E8D4FF"><a href="https://qgdesindep.fr/wp-content/uploads/2026/12/' . $x[1] . '.pdf" style="color:' . $r . ';font-weight:700;text-decoration:none;font-family:Lexend,Arial,sans-serif">' . esc_html($x[0]) . ' →</a></td></tr>';
    return '<div style="background:#FFF5E3;padding:32px 20px;font-family:Epilogue,Arial,sans-serif">'
        . '<div style="max-width:560px;margin:0 auto;background:#ffffff;border:2px solid #E8D4FF;border-radius:22px;padding:32px;color:#0038FF;font-size:16px;line-height:1.6">'
        . '<p style="text-align:center;margin:0 0 18px"><img src="https://qgdesindep.fr/wp-content/uploads/2026/12/logo-QG-des-indep-rose.png" alt="Le QG des indép’" style="height:70px"></p>'
        . '<p style="font-family:Lexend,Arial,sans-serif;font-size:24px;font-weight:700;margin:0 0 16px">Tes guides du QG des indép’ sont là</p>'
        . '<p>Merci pour ta confiance. Voici tes 5 guides, à télécharger en un clic :</p>'
        . '<table style="width:100%;border-collapse:collapse;margin:8px 0 20px">' . $lis . '</table>'
        . '<p>Le QG des indép’ ouvre le 4 janvier : outils, annuaire, Mag et masterclass pour trouver des clients chaque mois. <a href="https://qgdesindep.fr/le-qg/" style="color:' . $r . '">Découvrir le QG</a></p>'
        . '<p>À très vite,<br>Lucile</p>'
        . '<p style="font-size:12px;opacity:.7;margin-top:24px">Tu reçois cet e-mail car tu as demandé les guides sur qgdesindep.fr. Pour ne plus rien recevoir, réponds simplement « stop » à cet e-mail.<br>Le QG des indép’ · Lucile Mollard EI · 569 route de Castellane, 69270 Cailloux-sur-Fontaines</p>'
        . '</div></div>';
}
add_action('rest_api_init', function () {
    register_rest_route('qg/v1', '/guides', array(
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'callback' => function ($req) {
            $email = sanitize_email($req->get_param('email'));
            if (!is_email($email)) return new WP_Error('email', 'Adresse e-mail invalide.', array('status' => 400));
            if ($req->get_param('site_web_hp')) return array('ok' => true);
            $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
            $t = 'qg_g_' . md5($ip);
            $n = intval(get_transient($t));
            if ($n > 8) return new WP_Error('trop', 'Trop de demandes, réessaie plus tard.', array('status' => 429));
            set_transient($t, $n + 1, HOUR_IN_SECONDS);
            $liste = qg_brevo_liste('QG · Guides de l’atelier');
            $brevo = qg_brevo('POST', '/contacts', array('email' => $email, 'listIds' => $liste ? array($liste) : array(), 'updateEnabled' => true, 'attributes' => array('SOURCE' => 'Guides atelier')));
            if ($brevo['code'] >= 400) $brevo = qg_brevo('POST', '/contacts', array('email' => $email, 'listIds' => $liste ? array($liste) : array(), 'updateEnabled' => true));
            $ok = wp_mail($email, 'Tes guides du QG des indép’ sont là', qg_guides_email(), array('Content-Type: text/html; charset=UTF-8', 'Reply-To: Le QG des indép’ <qgdesindep@gmail.com>'));
            return array('ok' => (bool) $ok, 'brevo' => $brevo['code'], 'liste' => $liste);
        },
    ));
});

// Admin : gestion des campagnes Brevo depuis le site (réservé à l'administratrice)
add_action('rest_api_init', function () {
    register_rest_route('qg/v1', '/brevo-admin', array(
        'methods' => 'POST',
        'permission_callback' => function () { return current_user_can('manage_options'); },
        'callback' => function ($req) {
            $j = json_decode($req->get_body(), true);
            $m = isset($j['method']) ? strtoupper($j['method']) : 'GET';
            $p = isset($j['path']) ? $j['path'] : '';
            if (!preg_match('#^/(emailCampaigns|senders|contacts/lists|account)#', $p)) return new WP_Error('qg', 'Chemin non autorisé', array('status' => 403));
            if (!in_array($m, array('GET', 'POST', 'PUT'), true)) return new WP_Error('qg', 'Méthode non autorisée', array('status' => 403));
            if ($m === 'POST' && preg_match('#/sendNow$#', $p)) return new WP_Error('qg', 'Envoi réel bloqué ici', array('status' => 403));
            return qg_brevo($m, $p, isset($j['body']) ? $j['body'] : null);
        },
    ));
});
