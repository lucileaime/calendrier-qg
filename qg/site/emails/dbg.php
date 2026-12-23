add_action('rest_api_init', function () {
    register_rest_route('qg/v1', '/dbg2', array('methods' => 'GET', 'permission_callback' => function () { return current_user_can('manage_options'); },
        'callback' => function () {
            $f = get_defined_functions()['user'];
            $f = array_values(array_filter($f, function ($x) { return stripos($x, 'fluentmail') !== false || stripos($x, 'crypt') !== false; }));
            $cls = array_values(array_filter(get_declared_classes(), function ($c) { return stripos($c, 'FluentMail') === 0 && (stripos($c, 'crypt') !== false || stripos($c, 'Brevo') !== false || stripos($c, 'Sendinblue') !== false || stripos($c, 'Settings') !== false); }));
            $s = get_option('fluentmail-settings');
            $conns = array();
            if (isset($s['connections'])) foreach ($s['connections'] as $k => $c) { $p = $c['provider_settings']; $conns[$k] = array('provider' => $p['provider'], 'keys' => array_keys($p), 'api_len' => isset($p['api_key']) ? strlen($p['api_key']) : 0, 'api_prefix' => isset($p['api_key']) ? substr($p['api_key'], 0, 6) : ''); }
            return array('f' => $f, 'cls' => $cls, 'conns' => $conns);
        }));
});
