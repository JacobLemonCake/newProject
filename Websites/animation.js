
// home parol animations
document.addEventListener("DOMContentLoaded", () => {
const mediaQuery = window.matchMedia("(min-width: 300px) and (max-width: 1023px)");
const mediaQueryPc = window.matchMedia("(min-width: 1024px)");
function MobileChange(query) {
if (query.matches) {
  // Mobile animations

    const popups = document.querySelectorAll('.popup');

    const observerOptions = {
      root: null,
      rootMargin: '0px',
      threshold: 0.3
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
        } else {
          entry.target.classList.remove('show');
        }
      });
    }, observerOptions);

    popups.forEach(popup => observer.observe(popup));

    // navbar hide/show on scroll
    let lastScrollY = window.scrollY;
    const navbar = document.querySelector(".header-container-scroll");

    window.addEventListener("scroll", () => {
      if (window.scrollY > lastScrollY) {
        navbar.classList.add("hide");
      } else {
        navbar.classList.remove("hide");
      }
      lastScrollY = window.scrollY;
    });
  

 } 
}
function PcChange(query) {
  if (query.matches) {
  // Desktop animations
  
  const sections = document.querySelectorAll(".parol-scrolling-container");
  const navbar = document.querySelector(".header-container-scroll");
  const button1 = document.querySelector(".button1");
  const button2 = document.querySelector(".button2");
  const button3 = document.querySelector(".button3");
  const sec1 = document.querySelector(".first-scroll");
  const sec2 = document.querySelector(".second-scroll");
  const sec3 = document.querySelector(".third-scroll");

  function handleScroll() {
    const scrollY = window.scrollY;
    const windowHeight = window.innerHeight * 2; // how long
    const index = Math.floor(scrollY / windowHeight); // which section
    const progress = (scrollY % windowHeight) / windowHeight; // 0 → 1 inside section

    sections.forEach((section, i) => {
      if (i === index) {
        // active section: zoom container
        section.classList.add("active");
        section.style.transform = `scale(${1 + progress * 0.6})`; // how fast
        section.style.opacity = 1 - (progress * 1.1); // 0.8 or 1
      } else if (i === index + 1) {
        section.classList.add("active");
        section.style.transform = "scale(1)";
        section.style.opacity = 0;
      } else {
        // hide all others
        section.classList.remove("active");
        section.style.transform = "scale(1)";
        section.style.opacity = 0;
      }
    });

    if (index === 0 || index === 2) {
      // navbar.classList.add("white-theme");
      // navbar.classList.remove("brown-theme");
      navbar.classList.add("brown-theme");
      navbar.classList.remove("white-theme");
      navbar.style.backgroundColor = "rgba(233, 223, 216, 0.5)"; // brown 50%
    } else {
      // navbar.classList.add("brown-theme");
      // navbar.classList.remove("white-theme");
      navbar.classList.add("white-theme");
      navbar.classList.remove("brown-theme");
      navbar.style.backgroundColor = "rgba(255, 255, 255, 0.5)"; // white 50%
    }

    // display none when not in screen so buttons can be clickables
    if (index == 0) {
      sec1.style.display = "block";
      sec2.style.display = "none";
      sec3.style.display = "none";
    } else if (index == 1) {
      sec1.style.display = "none";
      sec2.style.display = "block";
      sec3.style.display = "none";
    } else if (index == 2) {
      sec1.style.display = "none";
      sec2.style.display = "none";
      sec3.style.display = "block";
    }
  }

  handleScroll();

  window.addEventListener("scroll", () => {
    requestAnimationFrame(handleScroll);
  });

}
}
MobileChange(mediaQuery);
PcChange(mediaQueryPc)
mediaQuery.addEventListener("change", MobileChange);
mediaQuery.addEventListener("change", PcChange);


});