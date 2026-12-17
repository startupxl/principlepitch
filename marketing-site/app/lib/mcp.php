<?php
declare(strict_types=1);
/**
 * Read-only MCP server for AI agents (POST /mcp), its Server Card and the AI Catalog.
 * The same tools are registered in the browser through WebMCP (assets/js/webmcp.js).
 * Every answer is built from the live homepage sections and pages, so agents never see more than visitors do.
 * Public and unauthenticated on purpose: no tool writes anything or touches user data.
 *
 * Specs: MCP 2026-07-28 (stateless) plus the older initialize handshake, and SEP-2127 Server Cards.
 */
require_once __DIR__ . '/seo.php';

const MCP_NAME = 'com.principlepitch/website';
const MCP_VERSION = '1.0.0';
const MCP_MODERN = ['2026-07-28'];
const MCP_LEGACY = ['2025-11-25', '2025-06-18'];
const MCP_DESCRIPTION = 'Find thinking frameworks, check plans and prices, and read any page of principlepitch.com.';
const MCP_MAX_BODY = 65536;

function mcp_server_info(): array {
    return ['name' => MCP_NAME, 'title' => setting('site_name', 'Principle Pitch'), 'version' => MCP_VERSION];
}

/* ---------- tools ---------- */

/** Pricing plans with a name, or [] when the pricing section is hidden. */
function mcp_plans(): array {
    [$b, $on] = block('home', 'pricing');
    return $on ? array_values(array_filter($b['plans'] ?? [], fn($p) => trim((string)($p['name'] ?? '')) !== '')) : [];
}

/** Tool definitions. A tool disappears when the homepage section behind it is hidden. */
function mcp_tools(): array {
    $tools = [];
    $ro = ['readOnlyHint' => true, 'destructiveHint' => false, 'idempotentHint' => true, 'openWorldHint' => false];
    [$pk, $pkOn] = block('home', 'picker');
    $sits = $pkOn ? array_column(picker_data($pk['groups'] ?? [])[0], 'name') : [];
    if ($sits) $tools[] = [
        'name' => 'find_frameworks', 'title' => 'Find a framework',
        'description' => 'Suggest thinking frameworks (such as SWOT, OKRs or 5 Whys) that fit what someone is trying to do. Filter by situation, by keyword, or both. Covers the frameworks featured on the website, not the full library in the app.',
        'inputSchema' => ['type' => 'object', 'properties' => [
            'situation' => ['type' => 'string', 'enum' => $sits, 'description' => 'What the person is trying to do.'],
            'query' => ['type' => 'string', 'maxLength' => 200, 'description' => 'Keywords to match against framework names and what they are for.'],
        ], 'additionalProperties' => false],
        'outputSchema' => ['type' => 'object', 'properties' => [
            'frameworks' => ['type' => 'array', 'items' => ['type' => 'object', 'properties' => [
                'name' => ['type' => 'string'], 'why' => ['type' => 'string'], 'situations' => ['type' => 'array', 'items' => ['type' => 'string']]]]],
            'url' => ['type' => 'string'],
        ], 'required' => ['frameworks', 'url']],
        'annotations' => $ro,
    ];
    if (mcp_plans()) $tools[] = [
        'name' => 'get_pricing', 'title' => 'Get plans and prices',
        'description' => 'List the current Principle Pitch plans with their price, what each includes and the sign-up link.',
        'inputSchema' => ['type' => 'object', 'properties' => (object)[], 'additionalProperties' => false],
        'outputSchema' => ['type' => 'object', 'properties' => [
            'plans' => ['type' => 'array', 'items' => ['type' => 'object', 'properties' => [
                'name' => ['type' => 'string'], 'price' => ['type' => 'string'], 'annual_price' => ['type' => 'string'], 'description' => ['type' => 'string'],
                'features' => ['type' => 'array', 'items' => ['type' => 'string']], 'signup_url' => ['type' => 'string']]]],
            'notes' => ['type' => 'string'], 'url' => ['type' => 'string'],
        ], 'required' => ['plans', 'url']],
        'annotations' => $ro,
    ];
    $tools[] = [
        'name' => 'read_page', 'title' => 'Read a page',
        'description' => 'Return one page of the website as Markdown: the homepage (features, pricing, FAQ) or a company or policy page such as privacy, terms or refunds.',
        'inputSchema' => ['type' => 'object', 'properties' => [
            'page' => ['type' => 'string', 'enum' => array_merge(['home'], array_column(published_pages(), 'slug')), 'description' => 'Which page to read.'],
        ], 'required' => ['page'], 'additionalProperties' => false],
        'outputSchema' => ['type' => 'object', 'properties' => ['url' => ['type' => 'string'], 'markdown' => ['type' => 'string']], 'required' => ['url', 'markdown']],
        'annotations' => $ro,
    ];
    return $tools;
}

/** Check arguments against the tool's own inputSchema. Returns a message the agent can act on, or null when they're fine. */
function mcp_argument_error(array $tool, array $args): ?string {
    $props = (array)$tool['inputSchema']['properties'];
    foreach ($tool['inputSchema']['required'] ?? [] as $k) if (!isset($args[$k])) return "Missing required argument: $k.";
    foreach ($args as $k => $v) {
        $p = $props[$k] ?? null;
        if (!$p) return "Unknown argument: $k.";
        if (!is_string($v)) return "Argument $k must be a string.";
        if (isset($p['enum']) && !in_array($v, $p['enum'], true)) return "Argument $k must be one of: " . implode(', ', $p['enum']) . '.';
        if (isset($p['maxLength']) && mb_strlen($v) > $p['maxLength']) return "Argument $k must be at most {$p['maxLength']} characters.";
    }
    return null;
}

/** Run a tool whose arguments are already checked. Returns [text, structured]. */
function mcp_run_tool(string $name, array $args): array {
    $one = fn($s): string => trim(preg_replace('/\s+/', ' ', (string)$s));
    $u = base_url();
    if ($name === 'read_page') {
        $slug = $args['page'];
        $s = ['url' => $slug === 'home' ? "$u/" : "$u/$slug", 'markdown' => $slug === 'home' ? home_markdown_body() : page_markdown_body(site_page($slug))];
        return [$s['markdown'], $s];
    }
    if ($name === 'get_pricing') {
        [$b] = block('home', 'pricing');
        $plans = array_map(function ($p) use ($one) {
            $r = ['name' => $one($p['name']), 'price' => $one($p['price'] . ' ' . $p['unit']), 'description' => $one($p['desc'] ?? ''),
                  'features' => lines((string)($p['features'] ?? '')), 'signup_url' => abs_url(trim((string)($p['cta_url'] ?? '')))];
            if (trim((string)($p['price_annual'] ?? '')) !== '') $r['annual_price'] = $one($p['price_annual']);
            return $r;
        }, mcp_plans());
        $s = ['plans' => $plans, 'notes' => $one(implode(' ', [$b['sub'], $b['addons'], $b['ent_title'] !== '' ? $b['ent_title'] . ': ' . $b['ent_body'] : ''])), 'url' => "$u/#pricing"];
        $t = '';
        foreach ($plans as $p) $t .= "{$p['name']}: {$p['price']}" . (isset($p['annual_price']) ? " (annual: {$p['annual_price']})" : '') . ". {$p['description']}\n" . implode("\n", array_map(fn($f) => "- $f", $p['features'])) . "\nSign up: {$p['signup_url']}\n\n";
        return [$t . $s['notes'], $s];
    }
    [$b] = block('home', 'picker');
    $words = array_filter(preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($args['query'] ?? '')) ?: [], fn($w) => mb_strlen($w) > 1);
    $hits = [];
    foreach (picker_data($b['groups'] ?? [])[1] as $c) {
        if (isset($args['situation']) && !in_array($args['situation'], $c['labels'], true)) continue;
        $hay = mb_strtolower($c['name'] . ' ' . $c['why'] . ' ' . implode(' ', $c['labels']));
        $score = count(array_filter($words, fn($w) => str_contains($hay, $w)));
        if ($words && !$score) continue;
        $hits[] = [$score, ['name' => $c['name'], 'why' => $c['why'], 'situations' => $c['labels']]];
    }
    usort($hits, fn($a, $z) => $z[0] <=> $a[0]);
    $found = array_column($hits, 1);
    $t = $found ? implode("\n", array_map(fn($f) => "- {$f['name']}" . ($f['why'] !== '' ? ": {$f['why']}" : '') . ' (' . implode(', ', $f['situations']) . ')', $found))
                : 'No featured framework matches. Try only a situation, or no filters to see them all.';
    return ["$t\n\nMore: $u/#picker", ['frameworks' => $found, 'url' => "$u/#picker"]];
}

/* ---------- JSON-RPC over HTTP ---------- */

/**
 * Answer one POST. $headers keys are lower-case.
 * @return array{0:int, 1:?array} HTTP status and JSON body (null = empty body)
 */
function mcp_handle(string $raw, array $headers): array {
    $fail = fn(int $http, int $code, string $msg, $id = null, array $data = []): array =>
        [$http, ['jsonrpc' => '2.0'] + ($id !== null ? ['id' => $id] : []) + ['error' => ['code' => $code, 'message' => $msg] + ($data ? ['data' => $data] : [])]];

    if (isset($headers['origin']) && !mcp_origin_ok($headers['origin'])) return $fail(403, -32600, 'Origin not allowed');
    if (!preg_match('#^application/json\b#i', $headers['content-type'] ?? '')) return $fail(415, -32600, 'Send application/json');
    if (strlen($raw) > MCP_MAX_BODY) return $fail(413, -32600, 'Request too large');
    $m = json_decode($raw, true, 32);
    if (!is_array($m)) return $fail(400, -32700, 'Parse error');
    $id = $m['id'] ?? null;
    if (array_is_list($m) || ($m['jsonrpc'] ?? '') !== '2.0' || !is_string($m['method'] ?? null) || !is_array($m['params'] ?? []) || (array_key_exists('id', $m) && !is_string($id) && !is_int($id)))
        return $fail(400, -32600, 'Invalid request');
    if (!array_key_exists('id', $m)) return [202, null];   // notification (older clients send notifications/initialized)

    $method = $m['method'];
    $params = $m['params'] ?? [];
    $hv = $headers['mcp-protocol-version'] ?? null;
    $meta = is_array($params['_meta'] ?? null) ? $params['_meta'] : [];
    $mv = $meta['io.modelcontextprotocol/protocolVersion'] ?? null;
    $modern = $mv !== null || in_array($hv, MCP_MODERN, true) || $method === 'server/discover';
    $supported = array_merge(MCP_MODERN, MCP_LEGACY);

    if ($modern) {
        if ($hv === null || $hv !== $mv) return $fail(400, -32020, 'Header mismatch: MCP-Protocol-Version must match _meta["io.modelcontextprotocol/protocolVersion"]', $id);
        if (!in_array($mv, MCP_MODERN, true)) return $fail(400, -32022, 'Unsupported protocol version', $id, ['supported' => $supported, 'requested' => $mv]);
        if (($headers['mcp-method'] ?? null) !== $method) return $fail(400, -32020, "Header mismatch: Mcp-Method must be '$method'", $id);
        if ($method === 'tools/call' && mcp_header_value($headers['mcp-name'] ?? '') !== ($params['name'] ?? null)) return $fail(400, -32020, 'Header mismatch: Mcp-Name must match params.name', $id);
    } elseif ($hv !== null && $method !== 'initialize' && !in_array($hv, MCP_LEGACY, true)) {
        return $fail(400, -32022, 'Unsupported protocol version', $id, ['supported' => $supported, 'requested' => $hv]);
    }

    $caps = ['tools' => (object)[]];
    $help = 'Read-only access to the Principle Pitch website: framework suggestions, plans and prices, and every page as Markdown. It cannot reach user accounts or workspaces; those are in the app at https://app.principlepitch.com.';
    $cache = ['ttlMs' => 3600000, 'cacheScope' => 'public'];
    $ok = fn(array $r): array => [200, ['jsonrpc' => '2.0', 'id' => $id, 'result' => $modern
        ? ['resultType' => 'complete'] + $r + ['_meta' => ['io.modelcontextprotocol/serverInfo' => mcp_server_info()]] : $r]];

    if ($method === 'server/discover') return $ok(['supportedVersions' => $supported, 'capabilities' => $caps, 'instructions' => $help] + $cache);
    if ($method === 'initialize' && !$modern) {
        $want = $params['protocolVersion'] ?? '';
        return $ok(['protocolVersion' => in_array($want, MCP_LEGACY, true) ? $want : MCP_LEGACY[0], 'capabilities' => $caps, 'serverInfo' => mcp_server_info(), 'instructions' => $help]);
    }
    if ($method === 'ping' && !$modern) return [200, ['jsonrpc' => '2.0', 'id' => $id, 'result' => (object)[]]];
    if ($method === 'tools/list') return $ok(['tools' => mcp_tools()] + ($modern ? $cache : []));
    if ($method === 'tools/call') {
        $tool = null;
        foreach (mcp_tools() as $t) if ($t['name'] === ($params['name'] ?? null)) $tool = $t;
        if (!$tool) return $fail($modern ? 400 : 200, -32602, 'Unknown tool', $id);
        $args = $params['arguments'] ?? [];
        $err = !is_array($args) ? 'arguments must be an object.' : mcp_argument_error($tool, $args);
        if ($err !== null) return $ok(['content' => [['type' => 'text', 'text' => $err]], 'isError' => true]);
        [$text, $data] = mcp_run_tool($tool['name'], $args);
        return $ok(['content' => [['type' => 'text', 'text' => $text]], 'structuredContent' => $data, 'isError' => false]);
    }
    return $fail($modern ? 404 : 200, -32601, 'Method not found', $id);
}

/** Browsers may only call the endpoint from this site. Servers and desktop agents send no Origin. */
function mcp_origin_ok(string $origin): bool {
    $here = (is_https() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '');
    return in_array(strtolower($origin), [strtolower($here), strtolower(base_url())], true);
}

/** Undo the spec's Base64 sentinel for header values that aren't plain ASCII: =?base64?…?= */
function mcp_header_value(string $v): string {
    return preg_match('/^=\?base64\?(.*)\?=$/', $v, $m) ? (string)base64_decode($m[1], true) : $v;
}

function mcp_request_headers(): array {
    $h = [];
    foreach ($_SERVER as $k => $v) if (str_starts_with((string)$k, 'HTTP_')) $h[strtolower(str_replace('_', '-', substr($k, 5)))] = (string)$v;
    if (isset($_SERVER['CONTENT_TYPE'])) $h['content-type'] = (string)$_SERVER['CONTENT_TYPE'];
    return $h;
}

function mcp_serve(): void {
    header('Cache-Control: no-store');
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405); header('Allow: POST'); header('Content-Type: text/plain; charset=utf-8');
        echo "This is an MCP endpoint for AI agents. Send JSON-RPC with POST.\nDetails: " . base_url() . "/mcp/server-card\n";
        return;
    }
    [$status, $body] = mcp_handle((string)file_get_contents('php://input', false, null, 0, MCP_MAX_BODY + 1), mcp_request_headers());
    http_response_code($status);
    if ($body === null) return;
    header('Content-Type: application/json');
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
}

/* ---------- discovery documents ---------- */

/** MCP Server Card (SEP-2127), served at /mcp/server-card and /.well-known/mcp/server-card.json. */
function mcp_server_card(): array {
    $u = base_url();
    return [
        '$schema' => 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json',
        'name' => MCP_NAME, 'title' => setting('site_name', 'Principle Pitch'), 'version' => MCP_VERSION, 'description' => MCP_DESCRIPTION,
        'websiteUrl' => "$u/", 'icons' => [['src' => "$u/assets/img/icon-512.png", 'mimeType' => 'image/png', 'sizes' => ['512x512']]],
        'remotes' => [['type' => 'streamable-http', 'url' => "$u/mcp", 'supportedProtocolVersions' => array_merge(MCP_MODERN, MCP_LEGACY)]],
    ];
}

/** The card plus the fields of the first draft (SEP-1649), which tools checking /.well-known/mcp/server-card.json still look for. */
function mcp_server_card_wellknown(): array {
    return mcp_server_card() + [
        'protocolVersion' => MCP_MODERN[0], 'serverInfo' => mcp_server_info(),
        'transport' => ['type' => 'streamable-http', 'endpoint' => base_url() . '/mcp'],
        'capabilities' => ['tools' => (object)[]], 'authentication' => ['required' => false],
    ];
}

/** /.well-known/ai-catalog.json: where clients start when they only know the domain. */
function ai_catalog(): array {
    return ['specVersion' => '1.0', 'entries' => [[
        'identifier' => 'urn:air:principlepitch.com:mcp:website', 'type' => 'application/mcp-server-card+json', 'url' => base_url() . '/mcp/server-card',
    ]]];
}

/** Public JSON document with the CORS, caching and ETag headers the discovery spec asks for. */
function send_public_json(array $doc, string $type): void {
    $json = json_encode($doc, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
    $etag = '"' . substr(hash('sha256', $json), 0, 20) . '"';
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET');
    header('Access-Control-Allow-Headers: Content-Type, If-None-Match');
    header('Access-Control-Expose-Headers: ETag');
    header('Cache-Control: public, max-age=3600');
    header("ETag: $etag");
    if (str_contains($_SERVER['HTTP_IF_NONE_MATCH'] ?? '', $etag)) { http_response_code(304); return; }
    header("Content-Type: $type");
    echo $json;
}

/* ---------- WebMCP (tools for agents inside the visitor's browser) ---------- */

/** Data for assets/js/webmcp.js: the tools above plus the sign-up links behind its open_signup tool. */
function webmcp_data(): array {
    $signup = [];
    foreach (mcp_plans() as $p) if (preg_match('~^https://~i', $url = trim((string)($p['cta_url'] ?? '')))) $signup[trim($p['name'])] = $url;
    return ['protocol' => MCP_MODERN[0], 'tools' => mcp_tools(), 'signup' => (object)$signup];
}
