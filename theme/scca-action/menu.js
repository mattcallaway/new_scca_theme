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
