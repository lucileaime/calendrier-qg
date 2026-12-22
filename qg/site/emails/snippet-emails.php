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
    $user = get_userdata($user_id);
    if (!$user) return;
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
        . '<p>Pour voir tes factures ou gérer ton abonnement : <a href="https://qgdesindep.fr/account/" style="color:' . $r . '">mon compte</a>.</p>'
        . '<p>Une question ? Écris-moi à <a href="mailto:qgdesindep@gmail.com" style="color:' . $r . '">qgdesindep@gmail.com</a>.</p>'
        . '<p>À très vite au QG,<br>Lucile</p>'
        . '<p style="font-size:12px;opacity:.7;margin-top:24px">Le QG des indép’ · Lucile Mollard EI · SIRET 899 254 403 00020</p>'
        . '</div></div>';
    wp_mail($user->user_email, 'Bienvenue au QG des indép’ : tes accès', $html, array('Content-Type: text/html; charset=UTF-8'));
}, 20);

add_action('rest_api_init', function () {
    register_rest_route('qg/v1', '/dbg', array(
        'methods' => 'GET',
        'permission_callback' => function () { return current_user_can('manage_options'); },
        'callback' => function () {
            global $wpdb;
            $out = array();
            $tables = $wpdb->get_col("SHOW TABLES LIKE '" . $wpdb->prefix . "fct_%'");
            foreach ($tables as $t) {
                if (!preg_match('/(orders|order_items|order_addresses|customers|order_meta|order_transactions|subscriptions)$/', $t)) continue;
                $out[$t] = $wpdb->get_col("SHOW COLUMNS FROM `$t`");
            }
            $out['_all'] = $tables;
            $out['_meta'] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}fct_order_meta ORDER BY id DESC LIMIT 8", ARRAY_A);
            return $out;
        },
    ));
});
