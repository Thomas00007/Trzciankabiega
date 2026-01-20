document.addEventListener("DOMContentLoaded", function () {
    const backToTop = document.getElementById("back-to-top");
    const footer = document.querySelector("footer");

    if (!backToTop || !footer) return; // Jeśli elementy nie istnieją, nie wykonuj kodu

    window.addEventListener("scroll", function () {
        let scrollY = window.scrollY;
        let windowHeight = window.innerHeight;
        let footerRect = footer.getBoundingClientRect();
        let footerOffset = footerRect.top + scrollY;
        let buttonHeight = backToTop.offsetHeight;

        // Pokaż przycisk, gdy użytkownik przewinie 300px w dół
        if (scrollY > 300) {
            backToTop.style.display = "flex";
        } else {
            backToTop.style.display = "none";
        }

        // Jeśli stopka jest blisko dolnej krawędzi ekranu, ustaw przycisk przed stopką
        if (scrollY + windowHeight >= footerOffset + buttonHeight - 15 ) {
            backToTop.style.position = "absolute";
            backToTop.style.top = (footerOffset - buttonHeight) + "px";
        } else {
            backToTop.style.position = "fixed";
            backToTop.style.top = "auto";
            backToTop.style.bottom = "40px";
        }
    });

    // Obsługa kliknięcia przycisku, aby przewinąć na górę
    backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
});
