const typingText = document.getElementById("typingText");

const reducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
).matches;

if (typingText && !reducedMotion) {

    const roles = [
        "Software Developer",
        "Web Developer",
        "PHP Developer",
        "MCA Graduate"
    ];

    let roleIndex = 0;
    let characterIndex = 0;
    let deleting = false;

    function typeEffect() {

        const currentRole = roles[roleIndex];

        if (deleting) {
            characterIndex--;
        } else {
            characterIndex++;
        }

        typingText.textContent =
            currentRole.substring(0, characterIndex);

        let speed = deleting ? 45 : 95;

        if (!deleting && characterIndex === currentRole.length) {

            deleting = true;
            speed = 1800;

        } else if (deleting && characterIndex === 0) {

            deleting = false;

            roleIndex = (roleIndex + 1) % roles.length;

            speed = 350;

        }

        setTimeout(typeEffect, speed);

    }

    typeEffect();

}


// Scroll animation

if ("IntersectionObserver" in window && !reducedMotion) {

    const observer = new IntersectionObserver(

        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.remove("pending");

                    entry.target.classList.add("visible");

                    observer.unobserve(entry.target);

                }

            });

        },

        {
            threshold: 0.05
        }

    );

    document.querySelectorAll(".reveal").forEach(function (element) {

        element.classList.add("pending");

        observer.observe(element);

    });

}





