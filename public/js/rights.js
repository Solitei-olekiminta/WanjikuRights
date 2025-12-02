// Select all accordion buttons
const accordions = document.querySelectorAll(".accordion-btn");

accordions.forEach(btn => {
    btn.addEventListener("click", function () {

        // Toggle active class
        this.classList.toggle("active");

        // Select corresponding content box
        const content = this.nextElementSibling;

        if (this.classList.contains("active")) {
            content.classList.add("open");
            content.style.maxHeight = content.scrollHeight + "px";
        } else {
            content.classList.remove("open");
            content.style.maxHeight = "0px";
        }
    });
});
