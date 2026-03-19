document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(
        '.rikodev-service-card, .rikodev-project-card, .rikodev-problem-item, .rikodev-solution-item'
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach((entry, index) => {

            if (entry.isIntersecting) {

                entry.target.style.transitionDelay = index * 0.1 + "s";
                entry.target.classList.add('rikodev-visible');

            }

        });

    }, {
        threshold: 0.2
    });

    elements.forEach(el => {
        observer.observe(el);
    });

});