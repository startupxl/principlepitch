<?php
require_once APP_DIR . '/lib/mcp.php';
require_once APP_DIR . '/lib/htaccess.php';

/** One modern (2026-07-28) request. $h overrides headers; a null value removes one. */
function mcp_post(string $method, array $params = [], array $h = [], array $blocks = []): array {
    $params['_meta'] = ['io.modelcontextprotocol/protocolVersion' => '2026-07-28', 'io.modelcontextprotocol/clientCapabilities' => (object)[]];
    $headers = array_filter(array_replace(['content-type' => 'application/json', 'mcp-protocol-version' => '2026-07-28', 'mcp-method' => $method, 'mcp-name' => $params['name'] ?? null], $h), fn($v) => $v !== null);
    $body = json_encode(['jsonrpc' => '2.0', 'id' => 7, 'method' => $method, 'params' => $params]);
    return with_state($blocks, [], [], fn() => mcp_handle($body, $headers));
}
function mcp_old(string $method, array $params = [], array $h = []): array {
    return with_state([], [], [], fn() => mcp_handle(json_encode(['jsonrpc' => '2.0', 'id' => 1, 'method' => $method, 'params' => (object)$params]), ['content-type' => 'application/json'] + $h));
}

test('mcp: discover lists versions and tools capability', function () {
    [$s, $b] = mcp_post('server/discover');
    assert_same(200, $s);
    assert_same('complete', $b['result']['resultType']);
    assert_same(['2026-07-28', '2025-11-25', '2025-06-18'], $b['result']['supportedVersions']);
    assert_same('{"tools":{}}', json_encode($b['result']['capabilities']));
    assert_same('com.principlepitch/website', $b['result']['_meta']['io.modelcontextprotocol/serverInfo']['name']);
});

test('mcp: older clients can initialize, list and call', function () {
    [$s, $b] = mcp_old('initialize', ['protocolVersion' => '2025-06-18', 'capabilities' => []]);
    assert_same([200, '2025-06-18'], [$s, $b['result']['protocolVersion']]);
    assert_same('2025-11-25', mcp_old('initialize', ['protocolVersion' => '2024-11-05'])[1]['result']['protocolVersion']);
    assert_same([202, null], mcp_handle('{"jsonrpc":"2.0","method":"notifications/initialized"}', ['content-type' => 'application/json']));
    assert_same(3, count(mcp_old('tools/list', [], ['mcp-protocol-version' => '2025-11-25'])[1]['result']['tools']));
    assert_same(false, mcp_old('tools/call', ['name' => 'get_pricing'])[1]['result']['isError']);
});

test('mcp: bad requests get the errors the spec asks for', function () {
    $code = fn(array $r): array => [$r[0], $r[1]['error']['code']];
    assert_same([400, -32020], $code(mcp_post('tools/list', [], ['mcp-protocol-version' => null])));
    assert_same([400, -32020], $code(mcp_post('tools/list', [], ['mcp-method' => 'tools/call'])));
    assert_same([400, -32020], $code(mcp_post('tools/call', ['name' => 'get_pricing'], ['mcp-name' => 'read_page'])));
    assert_same([404, -32601], $code(mcp_post('resources/list')));
    assert_same([400, -32602], $code(mcp_post('tools/call', ['name' => 'nope'])));
    assert_same([400, -32700], $code(mcp_handle('{', ['content-type' => 'application/json'])));
    assert_same([400, -32600], $code(mcp_handle('[]', ['content-type' => 'application/json'])));
    assert_same([415, -32600], $code(mcp_handle('{}', ['content-type' => 'text/plain'])));
    assert_same([413, -32600], $code(mcp_handle(str_repeat(' ', MCP_MAX_BODY + 1), ['content-type' => 'application/json'])));
    assert_same([403, -32600], $code(mcp_post('tools/list', [], ['origin' => 'https://evil.example'])));
    assert_same(200, mcp_post('tools/list', [], ['origin' => 'http://localhost'])[0]);
    $v = mcp_handle('{"jsonrpc":"2.0","id":1,"method":"tools/list","params":{"_meta":{"io.modelcontextprotocol/protocolVersion":"1900-01-01"}}}', ['content-type' => 'application/json', 'mcp-protocol-version' => '1900-01-01']);
    assert_same([400, -32022], $code($v));
    assert_same('1900-01-01', $v[1]['error']['data']['requested']);
});

test('mcp tools: find_frameworks filters by situation and keyword', function () {
    $run = fn(array $a) => mcp_post('tools/call', ['name' => 'find_frameworks', 'arguments' => $a])[1]['result'];
    $names = fn(array $r) => array_column($r['structuredContent']['frameworks'], 'name');
    assert_same(['SWOT Analysis', "Porter's Five Forces", 'First Principles'], $names($run(['situation' => 'Decide'])));
    assert_same(['5 Whys'], $names($run(['query' => 'root cause', 'situation' => 'Diagnose'])));
    assert_same(15, count($names($run([]))));
    assert_same([], $names($run(['query' => 'zzzz'])));
    $bad = $run(['situation' => 'Nap']);
    assert_true($bad['isError'] === true, 'bad argument is a tool error the agent can fix');
    assert_contains('must be one of: Decide, Persuade', $bad['content'][0]['text']);
});

test('mcp tools: prices and pages match the site', function () {
    $p = mcp_post('tools/call', ['name' => 'get_pricing'])[1]['result']['structuredContent'];
    assert_same(['Free', 'Pro', 'Team'], array_column($p['plans'], 'name'));
    assert_contains('$19', $p['plans'][1]['price']);
    $r = mcp_post('tools/call', ['name' => 'read_page', 'arguments' => ['page' => 'contact']])[1]['result'];
    assert_contains('# Contact Principle Pitch', $r['content'][0]['text']);
    assert_true(mcp_post('tools/call', ['name' => 'read_page', 'arguments' => ['page' => '../config']])[1]['result']['isError'], 'only listed pages');
});

test('mcp tools: hiding a homepage section removes its tool', function () {
    $off = ['data' => [], 'visible' => false];
    $r = mcp_post('tools/list', [], [], ['home/pricing' => $off, 'home/picker' => $off]);
    assert_same(['read_page'], array_column($r[1]['result']['tools'], 'name'));
});

test('server card follows SEP-2127 and the catalog points at it', function () {
    [$c, $w, $cat] = with_state([], ['site_url' => 'https://principlepitch.com'], [], fn() => [mcp_server_card(), mcp_server_card_wellknown(), ai_catalog()]);
    foreach (['$schema', 'name', 'version', 'description'] as $k) assert_true(($c[$k] ?? '') !== '', "card has $k");
    assert_true((bool)preg_match('#^[a-zA-Z0-9.-]+/[a-zA-Z0-9._-]+$#', $c['name']), 'reverse-DNS name');
    assert_true(mb_strlen($c['description']) <= 100, 'description length ' . mb_strlen($c['description']));
    assert_same('https://principlepitch.com/mcp', $c['remotes'][0]['url']);
    assert_same('https://principlepitch.com/mcp', $w['transport']['endpoint']);
    assert_same('{"tools":{}}', json_encode($w['capabilities']));
    assert_same('https://principlepitch.com/mcp/server-card', $cat['entries'][0]['url']);
});

test('every page carries the WebMCP tools and script', function () {
    foreach ([render_home(), render_legal('about')] as $html) {
        $x = xp($html);
        $d = json_decode($x->query('//script[@id="pp-webmcp"]')->item(0)->textContent, true);
        assert_same(['find_frameworks', 'get_pricing', 'read_page'], array_column($d['tools'], 'name'));
        assert_same(['Free', 'Pro', 'Team'], array_keys($d['signup']));
        assert_same(1, $x->query('//script[contains(@src,"webmcp.js")]')->length);
    }
    $js = file_get_contents(ROOT_DIR . '/assets/js/webmcp.js');
    foreach (['w.toolManager', 'd.modelContext', 'w.navigator.modelContext', 'naturalLanguageProperties'] as $n) assert_contains($n, $js);
});

test('schema: organization described, sameAs only with real profiles, about and contact typed', function () {
    $graph = fn(string $h) => json_decode(xp($h)->query('//script[@type="application/ld+json"]')->item(0)->textContent, true)['@graph'];
    $org = $graph(render_home())[0];
    assert_true(strlen($org['description']) > 40, 'description');
    assert_true(!isset($org['sameAs']), 'no empty sameAs');
    assert_same(['https://www.linkedin.com/company/x'], $graph(render_home([], ['socials' => ['https://www.linkedin.com/company/x']]))[0]['sameAs']);
    assert_true(in_array('AboutPage', array_column($graph(render_legal('about')), '@type'), true), 'AboutPage');
    assert_true(in_array('ContactPage', array_column($graph(render_legal('contact')), '@type'), true), 'ContactPage');
});

test('.htaccess: spare copy is identical, problems are spotted, host lines survive a repair', function () {
    $ours = htaccess_rules();
    assert_same(file_get_contents(ROOT_DIR . '/.htaccess'), $ours, 'run: cp .htaccess app/htaccess.txt');
    assert_same(['ok', 'missing', 'different'], [htaccess_status($ours), htaccess_status(null), htaccess_status('# host')]);
    $m = htaccess_merged("AddHandler x .php\n");
    assert_same('ok', htaccess_status($m));
    assert_contains('AddHandler x .php', $m);
    assert_same($ours, htaccess_merged("RewriteRule ^app/ - [F,L]\n# last year's copy"), 'older copy of ours is replaced');
    assert_true(strpos($ours, 'ai-catalog)\.json$ index.php') < strpos($ours, 'RewriteRule \.(sql'), 'discovery json allowed before the .json deny');
});
