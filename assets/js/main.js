document.addEventListener('DOMContentLoaded',()=>{
 const revealItems=document.querySelectorAll('.section .section-head,.section .card,.section .cta,.page-hero .container');
 if('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches){
  revealItems.forEach(item=>item.classList.add('reveal'));
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}}),{threshold:.12,rootMargin:'0px 0px -35px 0px'});
  revealItems.forEach(item=>observer.observe(item));
 }
const button=document.querySelector('.menu-toggle');const nav=document.querySelector('.primary-nav');if(!button||!nav)return;const closeMenu=()=>{nav.classList.remove('open');button.setAttribute('aria-expanded','false');};button.addEventListener('click',()=>{const isOpen=nav.classList.toggle('open');button.setAttribute('aria-expanded',String(isOpen));});nav.querySelectorAll('a').forEach(link=>link.addEventListener('click',closeMenu));document.addEventListener('keydown',event=>{if(event.key==='Escape'&&nav.classList.contains('open')){closeMenu();button.focus();}});window.addEventListener('resize',()=>{if(window.matchMedia('(min-width: 1101px)').matches)closeMenu();});});