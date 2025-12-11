// script.js

// HERO slider (simple copy of your inline logic)
(function(){
  let currentIndex = 0;
  const slides = document.querySelectorAll(".slide");
  const dots = document.querySelectorAll(".dot");
  const prevBtn = document.querySelector(".prev");
  const nextBtn = document.querySelector(".next");
  if(!slides || slides.length===0) return;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.toggle("active", i === index);
    });
    dots.forEach((dot, i) => {
      dot.classList.toggle("active", i === index);
    });
    currentIndex = index;
  }

  function nextSlide() {
    let index = currentIndex + 1;
    if (index >= slides.length) index = 0;
    showSlide(index);
  }
  function prevSlide() {
    let index = currentIndex - 1;
    if (index < 0) index = slides.length - 1;
    showSlide(index);
  }

  dots.forEach((dot, i) => dot.addEventListener("click", ()=> { showSlide(i); resetAutoSlide(); }));
  nextBtn?.addEventListener("click", ()=>{ nextSlide(); resetAutoSlide(); });
  prevBtn?.addEventListener("click", ()=>{ prevSlide(); resetAutoSlide(); });

  let autoSlide = setInterval(nextSlide, 4000);
  function resetAutoSlide(){ clearInterval(autoSlide); autoSlide = setInterval(nextSlide, 4000); }
})();

// cart drawer open/close (simple)
document.addEventListener('DOMContentLoaded', function(){
  const cartBtn = document.getElementById('cartBtn');
  const cartDrawer = document.getElementById('cartDrawer');
  const closeBtns = document.querySelectorAll('.close-btn');

  cartBtn?.addEventListener('click', ()=> cartDrawer?.classList?.add('open'));
  closeBtns?.forEach(btn => btn.addEventListener('click', ()=> cartDrawer?.classList?.remove('open')) );

  // Back to top visibility
  const toTopBtn = document.getElementById('toTop');
  window.addEventListener('scroll', function () {
    if (!toTopBtn) return;
    if (window.scrollY > 300) {
      toTopBtn.style.opacity = "1";
      toTopBtn.style.pointerEvents = "auto";
    } else {
      toTopBtn.style.opacity = "0";
      toTopBtn.style.pointerEvents = "none";
    }
  });
});

// open WhatsApp or telephone
function openWhatsApp(number) { window.open(`https://wa.me/${number}`, "_blank"); }
function callNow(number) { window.location.href = `tel:${number}`; }
