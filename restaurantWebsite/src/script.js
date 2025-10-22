// Menu responsif
const menuBtn = document.querySelector('#menuBtn');
const navMenu = document.querySelector('#navMenu');

if (menuBtn) {
  menuBtn.addEventListener('click', () => {
    navMenu.classList.toggle('hidden');
  });
}

// Scroll halus antar halaman
$(document).ready(function(){
  $('section').hide().fadeIn(700);
});
