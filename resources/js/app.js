import './bootstrap';
import Alpine from 'alpinejs';
import { initCherryBlossom } from './cherry-blossom';

window.Alpine = Alpine;

// Scroll Reveal Observer
document.addEventListener('DOMContentLoaded', () => {
  initCherryBlossom();

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));
});

Alpine.start();
