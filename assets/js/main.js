document.addEventListener('DOMContentLoaded',()=>{
 const revealItems=document.querySelectorAll('.section .section-head,.section .card,.section .cta,.page-hero .container');
 if('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches){
  revealItems.forEach((item,index)=>{item.classList.add('reveal');if(item.classList.contains('card'))item.style.transitionDelay=(Math.min(index%4,3)*70)+'ms';});
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}}),{threshold:.12,rootMargin:'0px 0px -35px 0px'});
  revealItems.forEach(item=>observer.observe(item));
 }
 const menuButton=document.querySelector('.menu-toggle'),nav=document.querySelector('.primary-nav');
 if(menuButton&&nav){
  const closeMenu=()=>{nav.classList.remove('open');menuButton.setAttribute('aria-expanded','false');};
  menuButton.addEventListener('click',()=>{const isOpen=nav.classList.toggle('open');menuButton.setAttribute('aria-expanded',String(isOpen));});
  nav.querySelectorAll('a').forEach(link=>link.addEventListener('click',closeMenu));
  document.addEventListener('keydown',event=>{if(event.key==='Escape'&&nav.classList.contains('open')){closeMenu();menuButton.focus();}});
  window.addEventListener('resize',()=>{if(window.matchMedia('(min-width: 1101px)').matches)closeMenu();});
 }
 const root=document.getElementById('wbt-chat');if(!root)return;
 const launcher=root.querySelector('.wbt-chat-launcher'),panel=root.querySelector('.wbt-chat-panel'),close=root.querySelector('.wbt-chat-close');
 const options=root.querySelector('.wbt-chat-options'),help=root.querySelector('.wbt-chat-help'),form=root.querySelector('.wbt-chat-form');
 const service=form.querySelector('[name="service"]'),serviceSelect=form.querySelector('[name="wbt_chat_service"]'),serviceLabel=form.querySelector('.wbt-chat-service-label');
 const mascot=root.querySelector('.wbt-bot-image');
 const waveMascot=()=>{if(!mascot)return;mascot.classList.remove('is-waving');void mascot.offsetWidth;mascot.classList.add('is-waving');};
 if(mascot)mascot.addEventListener('animationend',()=>mascot.classList.remove('is-waving'));
 const setOpen=open=>{panel.hidden=!open;panel.setAttribute('aria-hidden',String(!open));launcher.setAttribute('aria-expanded',String(open));root.classList.toggle('is-open',open);waveMascot();if(open)close.focus();else launcher.focus();};
 const showOptions=()=>{options.hidden=false;help.hidden=true;form.hidden=true;};
 launcher.addEventListener('click',()=>setOpen(panel.hidden));close.addEventListener('click',()=>setOpen(false));
 root.querySelectorAll('[data-chat-mode]').forEach(button=>button.addEventListener('click',()=>{
  const mode=button.dataset.chatMode;options.hidden=true;help.hidden=mode!=='help';form.hidden=mode==='help';
  if(mode==='lead'){service.value='Project quote request';form.querySelector('.wbt-chat-form-title').textContent='Let’s plan your project';serviceLabel.hidden=false;}
  else if(mode==='message'){service.value='Website question';form.querySelector('.wbt-chat-form-title').textContent='Send us a message';serviceLabel.hidden=true;}
  if(mode!=='help')form.querySelector('[name="name"]').focus();
 }));
 root.querySelectorAll('.wbt-chat-back').forEach(button=>button.addEventListener('click',showOptions));
 serviceSelect.addEventListener('change',()=>{if(serviceSelect.value)service.value='Project quote request — '+serviceSelect.value;});
 form.addEventListener('submit',()=>{if(serviceSelect.value&&!serviceLabel.hidden)service.value='Project quote request — '+serviceSelect.value;});
 document.addEventListener('keydown',event=>{if(event.key==='Escape'&&!panel.hidden)setOpen(false);});
});
