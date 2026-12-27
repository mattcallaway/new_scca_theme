// Keep the GET form usable with no scripting, after a failed fetch or in a cached page.
(() => {
  const form = document.querySelector('#local-finder form');
  const result = document.getElementById('local-result');
  if (!form || !result || !window.fetch || !window.AbortController || !window.URLSearchParams) return;
  const button = form.querySelector('button');
  button.hidden = true;
  let pending;
  const update = async () => {
    if (pending) pending.abort();
    const request = new AbortController();
    pending = request;
    const url = new URL(form.action);
    url.search = new URLSearchParams(new FormData(form));
    result.setAttribute('aria-busy','true');
    result.textContent = 'Looking up activity…';
    const timeout = setTimeout(() => request.abort(),12000);
    try {
      const partial = new URL(url);
      partial.searchParams.set('scca_panel','activity');
      const response = await fetch(partial,{signal:request.signal,cache:'no-store'});
      if (!response.ok) throw Error();
      const html = await response.text();
      if (request !== pending) return;
      const template = document.createElement('template');
      template.innerHTML = html;
      const panel = template.content.querySelector('#local-result');
      if (!panel || panel.dataset.place !== form.elements.scca_place.value ||
          panel.dataset.topic !== form.elements.scca_topic.value) throw Error();
      result.dataset.place = panel.dataset.place;
      result.dataset.topic = panel.dataset.topic;
      result.replaceChildren(...panel.childNodes);
      history.replaceState(null,'',url);
    } catch (e) {
      if (request === pending) {
        result.textContent = 'Choose Show updates to reload this selection.';
        button.hidden = false;
      }
    } finally {
      clearTimeout(timeout);
      if (request === pending) result.removeAttribute('aria-busy');
    }
  };
  form.addEventListener('change',update);
})();
