document.addEventListener ("DOMContentLoaded", () => { 
// about us animations 

// navbar animations
const navbarAbt = document.querySelector(".header-container-about-us");
const headerImageAbt = document.querySelectorAll(".header-image-au");

const observer = new IntersectionObserver(entries => {
   entries.forEach(entry => {
     if (entry.isIntersecting) {
       navbarAbt.style.backgroundColor = "transparent";
       navbarAbt.style.borderBottom = "solid 0.2rem transparent";
       navbarAbt.classList.remove("brown-theme");
       navbarAbt.classList.add("white-theme");
     } else {
       navbarAbt.style.backgroundColor = "#fff";
       navbarAbt.style.borderBottom = "solid 0.2rem #000";
       navbarAbt.classList.remove("white-theme");
       navbarAbt.classList.add("brown-theme");
     }
   });
 } , { threshold: 0.1}); // how much overlap needed

observer.observe(headerImageAbt[0]);
observer.observe(headerImageAbt[1]);
});;