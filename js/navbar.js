// GSAP animation for navbar items
window.addEventListener('DOMContentLoaded', () => {
  gsap.from('#logo', {duration: 1, x: -50, opacity: 0, ease: 'power2.out'});
  gsap.from('#nav-menu .nav-item', {duration: 1, y: -30, opacity: 0, stagger: 0.1, delay: 0.3, ease: 'power2.out'});
  gsap.from('#userIcon', {duration: 1, x: 50, opacity: 0, delay: 0.7, ease: 'power2.out'});
});
// User icon dropdown
const userIcon = document.getElementById('userIcon');
const userMenu = document.getElementById('userMenu');
userIcon.addEventListener('mouseenter', () => {
  userMenu.classList.add('show');
});
userIcon.addEventListener('mouseleave', () => {
  setTimeout(() => { if (!userMenu.matches(':hover')) userMenu.classList.remove('show'); }, 200);
});
userMenu.addEventListener('mouseleave', () => {
  userMenu.classList.remove('show');
});
userMenu.addEventListener('mouseenter', () => {
  userMenu.classList.add('show');
}); 