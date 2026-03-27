// Fade-in animation for elements with the "todo" class
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add("show");
        } else {
            entry.target.classList.remove("show");
        }
    });
});

const todoElements = document.querySelectorAll(".todo");
todoElements.forEach((el) => observer.observe(el));