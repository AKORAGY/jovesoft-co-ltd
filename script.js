
let slides = document.querySelectorAll(".slide");
let index = 0;

setInterval(() => {
  slides[index].classList.remove("active");
  index = (index + 1) % slides.length;
  slides[index].classList.add("active");
}, 3000); // change every 3 seconds

// Select all service items
const services = document.querySelectorAll('.service-item');

services.forEach(item => {
    item.addEventListener('click', () => {
        // Toggle active class for arrow
        item.classList.toggle('active');
        // Toggle description
        const desc = item.querySelector('.description');
        if(desc.style.display === "block"){
            desc.style.display = "none";
        } else {
            desc.style.display = "block";
        }
    });
});