// js/main.js - small enhancements
document.addEventListener('DOMContentLoaded', function(){
  // If user scrolls horizontally hide hint
  const wrap = document.querySelector('.table-wrap');
  const hint = document.querySelector('.hint');
  if(!wrap || !hint) return;
  wrap.addEventListener('scroll', function(){
    if(wrap.scrollLeft > 10) hint.style.opacity = '0.45';
  });
});
