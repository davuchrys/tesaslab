// Minimal JS to support small template interactions: hamburger menu toggle
(function(){
  'use strict';
  var hamburger = document.getElementById('hamburger');
  var mobileNav = document.getElementById('navLinksMobile');
  if (hamburger && mobileNav){
    hamburger.addEventListener('click', function(){
      mobileNav.classList.toggle('open');
      hamburger.classList.toggle('open');
    });
  }

  // small accessibility: focus first input on create page (if present)
  document.addEventListener('DOMContentLoaded', function(){
    var firstInput = document.querySelector('form input, form textarea');
    if(firstInput) firstInput.focus();
  });
})();
