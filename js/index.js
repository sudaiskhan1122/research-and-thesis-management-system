// index.js - Homepage scripts
// GSAP-powered slider
const slides = [
  {
    title: 'Research Collaboration',
    text: 'Connect with top researchers and access a vast library of academic resources.',
    img: 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=400&q=80'
  },
  {
    title: 'Book Uploads',
    text: 'Easily upload and share your academic books and research papers with the community.',
    img: 'https://images.unsplash.com/photo-1464983953574-0892a716854b?auto=format&fit=crop&w=400&q=80'
  },
  {
    title: 'Discover & Learn',
    text: 'Browse, search, and discover new research and books from various fields.',
    img: 'https://images.unsplash.com/photo-1503676382389-4809596d5290?auto=format&fit=crop&w=400&q=80'
  }
];
let current = 0;
let sliderTimeout;
const titleEl = document.getElementById('slider-title');
const textEl = document.getElementById('slider-text');
const imgEl = document.getElementById('slider-img');
const prevBtn = document.getElementById('slider-prev');
const nextBtn = document.getElementById('slider-next');
function showSlide(idx, animate = true) {
  if (idx < 0) idx = slides.length - 1;
  if (idx >= slides.length) idx = 0;
  current = idx;
  if (animate) {
    gsap.to([titleEl, textEl], {x: -50, opacity: 0, duration: 0.3, onComplete: () => {
      titleEl.textContent = slides[idx].title;
      textEl.textContent = slides[idx].text;
      gsap.fromTo([titleEl, textEl], {x: 50, opacity: 0}, {x: 0, opacity: 1, duration: 0.5});
    }});
    gsap.to(imgEl, {x: 50, opacity: 0, duration: 0.3, onComplete: () => {
      imgEl.src = slides[idx].img;
      gsap.fromTo(imgEl, {x: -50, opacity: 0}, {x: 0, opacity: 1, duration: 0.5});
    }});
  } else {
    titleEl.textContent = slides[idx].title;
    textEl.textContent = slides[idx].text;
    imgEl.src = slides[idx].img;
  }
  resetSliderTimeout();
}
function nextSlide() { showSlide(current + 1); }
function prevSlide() { showSlide(current - 1); }
function resetSliderTimeout() {
  if (sliderTimeout) clearTimeout(sliderTimeout);
  sliderTimeout = setTimeout(() => nextSlide(), 6000);
}
prevBtn.addEventListener('click', prevSlide);
nextBtn.addEventListener('click', nextSlide);
showSlide(0, false);
resetSliderTimeout();
// Pause auto-slide on hover (desktop)
document.querySelector('.custom-slider').addEventListener('mouseenter', () => clearTimeout(sliderTimeout));
document.querySelector('.custom-slider').addEventListener('mouseleave', resetSliderTimeout);
// Animate research cards on load
window.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.research-card');
  if (cards.length > 0 && window.gsap) {
    gsap.from(cards, {
      opacity: 0,
      y: 40,
      duration: 0.7,
      stagger: 0.12,
      ease: 'power2.out',
    });
  }
}); 