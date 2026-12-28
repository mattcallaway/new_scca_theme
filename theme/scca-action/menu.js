(() => {
  const nav=document.querySelector('#primary');
  const toggle=document.querySelector('#toggle');
  const search=document.querySelector('.mast .find');
  if(!nav || !toggle) return;
  const panels=new Map();
  function close(button){
    const panel=panels.get(button);
    panel.hidden=true;
    button.setAttribute('aria-expanded','false');
    panel.querySelectorAll('.disclose[aria-expanded=true]').forEach(close);
  }
  function collapse(){
    panels.forEach((panel,button)=>close(button));
    nav.classList.remove('open');
    toggle.setAttribute('aria-expanded','false');
    toggle.textContent='Menu';
  }
  nav.querySelectorAll('li > .sub-menu').forEach((panel,index)=>{
    const item=panel.parentElement;
    const link=item.querySelector('a');
    if(!link) return;
    const button=document.createElement('button');
    button.type='button';
    button.className='disclose';
    panel.id=panel.id || 'scca-submenu-'+index;
    button.setAttribute('aria-controls',panel.id);
    button.setAttribute('aria-label',link.textContent.trim()+' submenu');
    item.classList.add('has-panel');
    item.insertBefore(button,panel);
    panels.set(button,panel);
    close(button);
    button.onclick=()=>{
      if(!panel.hidden) return close(button);
      panels.forEach((other,b)=>{
        if(!other.contains(button)) close(b);
      });
      panel.hidden=false;
      button.setAttribute('aria-expanded','true');
      panel.style.setProperty('--shift','0px');
      const rect=panel.getBoundingClientRect();
      panel.style.setProperty('--shift',Math.min(0,document.documentElement.clientWidth-rect.right-12)+'px');
    };
  });
  nav.classList.add('ready');
  toggle.hidden=false;
  toggle.onclick=()=>{
    if(nav.classList.contains('open')) return collapse();
    if(search) search.open=false;
    nav.classList.add('open');
    toggle.setAttribute('aria-expanded','true');
    toggle.textContent='Close';
    nav.querySelector('a')?.focus();
  };
  if(search) search.ontoggle=()=>{
    if(search.open){collapse();search.querySelector('input[name=s]:not([type=hidden])')?.focus();}
  };
  function outside(e){
    if(!nav.contains(e.target) && !toggle.contains(e.target)) collapse();
  }
  document.addEventListener('focusin',outside);
  document.addEventListener('click',outside);
  document.addEventListener('keydown',e=>{
    if(e.key!=='Escape') return;
    const panel=e.target.closest('.has-panel')?.querySelector(':scope > .disclose[aria-expanded=true]') ||
      nav.querySelector('.disclose[aria-expanded=true]');
    if(panel){close(panel);panel.focus();}
    else if(nav.classList.contains('open')){collapse();toggle.focus();}
    else if(search?.open){search.open=false;search.querySelector('summary').focus();}
  });
  window.addEventListener('resize',()=>{if(!nav.contains(document.activeElement)) collapse();});
})();

const archiveFilter = document.querySelector('#scca-filter');
if (archiveFilter) {
  const groups = [];
  for (const node of document.querySelector('#scca-stories').children) {
    if (node.tagName === 'H3' || !groups.length) groups.push([]);
    groups[groups.length - 1].push(node);
  }
  archiveFilter.addEventListener('input', () => {
    const query = archiveFilter.value.trim().toLowerCase();
    for (const group of groups) {
      const found = group.some(node => node.textContent.toLowerCase().includes(query));
      group.forEach(node => node.hidden = !found);
    }
  });
}

// Restored attachment records may point to files absent on this host.
(() => {
  for(const image of document.querySelectorAll('.mast img.custom-logo,.public-home img,.reading img.wp-post-image,.hybrid .story img,.hybrid .visual img,.hybrid .act img,.hybrid .past img')){
    function unavailable(){
      const source=image.closest('.mast')?.dataset.logoFallback;
      if(source && image.src!==source && !image.dataset.usedFallback){
        image.dataset.usedFallback='true';
        image.removeAttribute('srcset');
        image.removeAttribute('sizes');
        image.alt='Sonoma County Conservation Action';
        image.src=source;
      }else if(!source){
        image.hidden=true;
      }
    }
    image.addEventListener('error',unavailable);
    if(image.complete && !image.naturalWidth) unavailable();
  }
})();
