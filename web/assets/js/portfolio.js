document.addEventListener('DOMContentLoaded',()=>{
 const accessBar=document.querySelector('.demo-access-bar');if(accessBar){const sizeBar=()=>document.documentElement.style.setProperty('--demo-bar-height',accessBar.getBoundingClientRect().height+'px');sizeBar();new ResizeObserver(sizeBar).observe(accessBar);}
 const menu=document.querySelector('.nav-burger'),toggle=document.querySelector('#nav-toggle');
 if(menu&&toggle){const sync=()=>menu.setAttribute('aria-expanded',String(toggle.checked));toggle.addEventListener('change',sync);menu.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();toggle.checked=!toggle.checked;sync();}});}
 for(const form of document.querySelectorAll('form')){
  if((form.method||'get').toLowerCase()!=='post'||form.hasAttribute('data-demo-login')||form.hasAttribute('data-demo-logout'))continue;
  form.addEventListener('submit',event=>{event.preventDefault();alert('Демонстрация доступна только для просмотра.');});
  for(const control of form.querySelectorAll('input:not([type=hidden]),textarea,select,button')){control.disabled=true;control.title='Изменения в демонстрации отключены';}
 }
 for(const link of document.querySelectorAll('a[href]')){
  const url=new URL(link.href,location.href);
  if(/\/(?:favorite|delete_file|user_action)\.php$/.test(url.pathname)||['action','delatt','delete_comment'].some(key=>url.searchParams.has(key))){link.classList.add('portfolio-readonly-link');link.setAttribute('aria-disabled','true');link.title='Изменения в демонстрации отключены';link.addEventListener('click',e=>{e.preventDefault();alert('Демонстрация доступна только для просмотра.');});}
 }
 for(const button of document.querySelectorAll('.delete-answer,.like-btn,.dislike-btn')){button.disabled=true;button.title='Изменения в демонстрации отключены';}
 for(const table of document.querySelectorAll('main table')){
  const labels=[...table.querySelectorAll('thead th')].map(cell=>cell.textContent.trim());
  if(labels.length){table.classList.add('portfolio-responsive-table');for(const row of table.querySelectorAll('tbody tr'))for(const [index,cell] of [...row.cells].entries())if(cell.colSpan===1)cell.dataset.label=labels[index]||'';}
  if(!table.parentElement.classList.contains('table-scroll')){const wrap=document.createElement('div');wrap.className='table-scroll';table.replaceWith(wrap);wrap.appendChild(table);}
 }
});
