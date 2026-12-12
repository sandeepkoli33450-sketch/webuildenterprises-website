document.addEventListener('DOMContentLoaded',()=>{
 const revealItems=document.querySelectorAll('.section .section-head,.section .card,.section .cta,.page-hero .container');
 if('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches){
  revealItems.forEach((item,index)=>{item.classList.add('reveal');if(item.classList.contains('card'))item.style.transitionDelay=(Math.min(index%4,3)*70)+'ms';});
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}}),{threshold:.12,rootMargin:'0px 0px -35px 0px'});
  revealItems.forEach(item=>observer.observe(item));
 }
const button=document.querySelector('.menu-toggle');const nav=document.querySelector('.primary-nav');if(!button||!nav)return;const closeMenu=()=>{nav.classList.remove('open');button.setAttribute('aria-expanded','false');};button.addEventListener('click',()=>{const isOpen=nav.classList.toggle('open');button.setAttribute('aria-expanded',String(isOpen));});nav.querySelectorAll('a').forEach(link=>link.addEventListener('click',closeMenu));document.addEventListener('keydown',event=>{if(event.key==='Escape'&&nav.classList.contains('open')){closeMenu();button.focus();}});window.addEventListener('resize',()=>{if(window.matchMedia('(min-width: 1101px)').matches)closeMenu();});});

/* Visitor assistant: accessible panel, guided options and secure enquiry form. */
document.addEventListener('DOMContentLoaded',()=>{
 const root=document.getElementById('wbt-chat');if(!root)return;
 const launcher=root.querySelector('.wbt-chat-launcher');const panel=root.querySelector('.wbt-chat-panel');const close=root.querySelector('.wbt-chat-close');const options=root.querySelector('.wbt-chat-options');const help=root.querySelector('.wbt-chat-help');const form=root.querySelector('.wbt-chat-form');const service=form.querySelector('[name="service"]');const serviceSelect=form.querySelector('[name="wbt_chat_service"]');
 const open=()=>{panel.hidden=false;launcher.setAttribute('aria-expanded','true');close.focus();};
 const shut=()=>{panel.hidden=true;launcher.setAttribute('aria-expanded','false');launcher.focus();};
 const showOptions=()=>{options.hidden=false;help.hidden=true;form.hidden=true;};
 launcher.addEventListener('click',()=>panel.hidden?open():shut());close.addEventListener('click',shut);
 root.querySelectorAll('[data-chat-mode]').forEach(button=>button.addEventListener('click',()=>{
  const mode=button.dataset.chatMode;options.hidden=true;help.hidden=mode!=='help';form.hidden=mode==='help';
  if(mode==='lead'){service.value='Project quote request';form.querySelector('.wbt-chat-form-title').textContent='Let’s plan your project';form.querySelector('.wbt-chat-service-label').hidden=false;}
  if(mode==='message'){service.value='Website question';form.querySelector('.wbt-chat-form-title').textContent='Send us a message';form.querySelector('.wbt-chat-service-label').hidden=true;}
  if(mode!=='help')form.querySelector('[name="name"]').focus();
 }));
 root.querySelectorAll('.wbt-chat-back').forEach(button=>button.addEventListener('click',showOptions));
 form.addEventListener('submit',()=>{const chosen=serviceSelect.value;if(chosen)service.value+=' — '+chosen;});
 document.addEventListener('keydown',event=>{if(event.key==='Escape'&&!panel.hidden)shut();});
});
