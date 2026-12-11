'use strict';
(() => {
  const openMenu = document.getElementById('open-menu');
  const overlay = document.querySelector('.overlay');
  const closeMenu = document.getElementById('close-menu');
  if (!openMenu || !overlay || !closeMenu) return;

  openMenu.addEventListener('click',()=>{
    overlay.classList.add('show-menu');
    openMenu.classList.add('hide');
  });
  closeMenu.addEventListener('click',()=>{
    overlay.classList.remove('show-menu');
    openMenu.classList.remove('hide');
  });
  
})();