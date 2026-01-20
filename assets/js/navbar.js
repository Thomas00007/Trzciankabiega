const navbar = document.querySelector(".main-navbar");
function stickyNavbar() {
    let scrollY = window.scrollY ;
    if(scrollY >= navbar.offsetHeight) {
        if(document.querySelector("#wpadminbar")) {
            navbar.style.top = document.querySelector("#wpadminbar").offsetHeight + "px";
        } 
            navbar.classList.add('sticky');
    } else {
        if(document.querySelector("#wpadminbar")) {
            navbar.style.top = "0px";
        }
            navbar.classList.remove('sticky'); 
    }
}
window.addEventListener('scroll', stickyNavbar);


const hamburger = document.querySelector(".navbar-hamburger");
const closeHamburger = document.querySelector(".navbar-close-hamburger");
hamburger.addEventListener('click', () => {
    hamburger.classList.add('active');
});
closeHamburger.addEventListener('click', () => {
    hamburger.classList.remove('active');
});

const submenuToggles = document.querySelectorAll('.submenu-toggle');

submenuToggles.forEach(toggle => {
    toggle.addEventListener('click', function(event) {
        event.preventDefault();
        const parentLi = this.closest('li');
        parentLi.classList.toggle('open');

        // Zmiana atrybutu aria-expanded dla dostępności
        const expanded = this.getAttribute('aria-expanded') === 'true' || false;
        this.setAttribute('aria-expanded', !expanded);
    });
});
