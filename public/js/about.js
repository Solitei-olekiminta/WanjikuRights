// Tabs functionality
const tabs = document.querySelectorAll(".tab");
const contents = document.querySelectorAll(".tab-content");

tabs.forEach(tab => {
    tab.addEventListener("click", () => {
        tabs.forEach(t => t.classList.remove("active"));
        tab.classList.add("active");

        const target = tab.getAttribute("data-tab");
        contents.forEach(c => {
            c.classList.remove("active");
            if (c.id === target) c.classList.add("active");
        });
    });
});

// Default open tab
document.addEventListener("DOMContentLoaded", () => {
    const defaultTab = document.querySelector(".tab[data-tab='about']");
    if (defaultTab) defaultTab.click();
});
