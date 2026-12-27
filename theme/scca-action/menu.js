const toggle = document.querySelector('#toggle');
const nav = document.querySelector('#primary');
const searchPanel = document.querySelector('.find');
if(toggle && nav){
  toggle.hidden = false;
  nav.classList.add('ready');
  function setNav(open){
    nav.classList.toggle('open',open);
    toggle.setAttribute('aria-expanded',String(open));
    toggle.textContent = open ? 'Close' : 'Menu';
    if(open) searchPanel.open=false;
  }
  toggle.onclick=()=>{setNav(!nav.classList.contains('open'));if(nav.classList.contains('open'))nav.querySelector('a')?.focus()};
  searchPanel.ontoggle=()=>{if(searchPanel.open){setNav(false);searchPanel.querySelector('input')?.focus()}};
  document.addEventListener('keydown',e=>{
    if(e.key!=='Escape')return;
    if(searchPanel.open){searchPanel.open=false;searchPanel.querySelector('summary').focus()}
    if(nav.classList.contains('open')){setNav(false);toggle.focus()}
  });
}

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
