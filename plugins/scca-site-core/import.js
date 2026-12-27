(() => {
  const el = key => document.getElementById('scca-' + key);
  let state = sccaImport.state, busy = false, pause = false;
  function show() {
    const log = state.log || [], errors = state.errors || [];
    el('progress').value = log.length;
    el('log').replaceChildren(...log.map(line => {
      const li = document.createElement('li');
      li.textContent = line;
      return li;
    }));
    el('fail').textContent = errors.join('\n');
    el('start').disabled = busy;
    el('resume').disabled = busy || !state.next;
    el('pause').disabled = !busy;
    el('status').textContent = !state.run ? 'Ready to import' :
      log.length + ' / ' + state.total + ' checked · ' + errors.length + ' errors · ' +
      (state.next ? (busy ? 'Processing ' : 'Paused before ') + state.next :
      (errors.length ? 'Fix errors and start a recheck.' : 'Complete. Reload before editing homepage settings.'));
  }
  async function work(mode) {
    if (busy) return;
    pause = false;
    busy = true;
    show();
    try {
      do {
        const body = new URLSearchParams({action:'scca_import', nonce:sccaImport.nonce,
          mode, run:state.run || '', cursor:(state.log || []).length});
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 90000);
        try {
          const result = await fetch(window.ajaxurl, {method:'POST', body, signal:controller.signal});
          const json = await result.json().catch(() => null);
          if (!json || !json.success) throw new Error(json?.data || 'HTTP ' + result.status + '. Check login, server logs and AJAX access.');
          state = json.data;
        } finally { clearTimeout(timer); }
        show();
        mode = 'step';
      } while (state.next && !pause);
      busy = false;
      show();
    } catch (err) {
      busy = false;
      show();
      el('fail').textContent += '\nStopped at ' + (state.next || 'setup') + ' — ' + err.message + ' Reload to check saved progress.';
    }
  }
  el('start').onclick = () => work('start');
  el('resume').onclick = () => work('step');
  el('pause').onclick = () => {pause=true; el('status').textContent='Pausing after this item…';};
  show();
})();
