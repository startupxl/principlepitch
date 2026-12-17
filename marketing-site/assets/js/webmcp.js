/* Principle Pitch — WebMCP: offers the site's read-only tools, plus "open sign-up", to AI agents running in the visitor's browser.
   Does nothing in browsers without the API. Tool definitions come from app/lib/mcp.php, so they match the /mcp endpoint. */
(function () {
  'use strict';
  var d = document, w = window, el = d.getElementById('pp-webmcp');
  if (!el) return;
  /* The draft moved the API: window.toolManager is current, the other two are earlier homes still found in browsers and scanners. */
  var api = [w.toolManager, d.modelContext, w.navigator.modelContext].filter(function (a) { return a && typeof a.registerTool === 'function'; })[0];
  if (!api) return;
  var data;
  try { data = JSON.parse(el.textContent); } catch (e) { return; }

  function track(name) { if (w.PP && w.PP.track) w.PP.track('webmcp_tool', { tool: name }); }

  function callServer(name, args, signal) {
    return w.fetch('/mcp', {
      method: 'POST', credentials: 'omit', signal: signal,
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json, text/event-stream', 'MCP-Protocol-Version': data.protocol, 'Mcp-Method': 'tools/call', 'Mcp-Name': name },
      body: JSON.stringify({ jsonrpc: '2.0', id: 1, method: 'tools/call', params: { name: name, arguments: args || {}, _meta: {
        'io.modelcontextprotocol/protocolVersion': data.protocol, 'io.modelcontextprotocol/clientInfo': { name: 'principlepitch-webmcp', version: '1.0.0' }, 'io.modelcontextprotocol/clientCapabilities': {} } } })
    }).then(function (r) { return r.json(); }).then(function (m) {
      if (m.error) throw new Error(m.error.message);
      if (m.result.isError) throw new Error(m.result.content[0].text);
      return m.result.structuredContent;
    });
  }

  /* Current drafts read naturalLanguageProperties, earlier ones read the same fields at the top level. Each ignores the other's. */
  function register(t, execute) {
    var a = t.annotations || {};
    var words = { title: t.title, description: t.description, inputSchema: t.inputSchema, outputSchema: t.outputSchema, annotations: { readOnlyHint: !!a.readOnlyHint } };
    var tool = { name: t.name, title: t.title, description: t.description, inputSchema: t.inputSchema, outputSchema: t.outputSchema, annotations: words.annotations, naturalLanguageProperties: words, execute: execute };
    try {
      var p = api.registerTool(tool);
      if (p && p.catch) p.catch(function (e) { if (w.console) console.warn('WebMCP: ' + t.name, e); });
    } catch (e) { if (w.console) console.warn('WebMCP: ' + t.name, e); }
  }

  data.tools.forEach(function (t) {
    register(t, function (args, opts) { track(t.name); return callServer(t.name, args, opts && opts.signal); });
  });

  var plans = Object.keys(data.signup || {});
  if (plans.length) register({
    name: 'open_signup', title: 'Open sign-up',
    description: 'Open the Principle Pitch sign-up page for a plan in this tab. It only opens the page: the person creates the account and confirms any payment themselves.',
    inputSchema: { type: 'object', properties: { plan: { type: 'string', enum: plans, description: 'The plan to sign up for.' } }, required: ['plan'], additionalProperties: false },
    outputSchema: { type: 'object', properties: { opening: { type: 'string' } }, required: ['opening'] }
  }, function (args) {
    var plan = args && args.plan;
    if (plans.indexOf(plan) < 0) return Promise.reject(new Error('plan must be one of: ' + plans.join(', ')));
    track('open_signup');
    w.setTimeout(function () { w.location.assign(data.signup[plan]); }, 50);   /* let the agent get its answer before the page leaves */
    return Promise.resolve({ opening: data.signup[plan] });
  });
})();
