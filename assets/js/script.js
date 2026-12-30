// Mobile navigation

const menuToggle = document.getElementById("menuToggle");

const navMenu = document.getElementById("navMenu");

if (menuToggle && navMenu) {

    menuToggle.addEventListener("click", function () {

        const open = navMenu.classList.toggle("open");

        menuToggle.textContent = open ? "✕" : "☰";

        menuToggle.setAttribute("aria-expanded", String(open));

        menuToggle.setAttribute(
            "aria-label",
            open ? "Close navigation" : "Open navigation"
        );

    });

    navMenu.querySelectorAll("a").forEach(function (link) {

        link.addEventListener("click", function () {

            navMenu.classList.remove("open");

            menuToggle.textContent = "☰";

            menuToggle.setAttribute("aria-expanded", "false");

        });

    });

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            navMenu.classList.remove("open");

            menuToggle.textContent = "☰";

            menuToggle.setAttribute("aria-expanded", "false");

        }

    });

}


// Dark and light mode

const themeToggle = document.getElementById("themeToggle");

const root = document.documentElement;

function updateThemeButton() {

    if (!themeToggle) return;

    themeToggle.textContent =
        root.classList.contains("light") ? "☾" : "☀";

}

updateThemeButton();

if (themeToggle) {

    themeToggle.addEventListener("click", function () {

        root.classList.toggle("light");

        const theme = root.classList.contains("light")
            ? "light"
            : "dark";

        try {
            localStorage.setItem("theme", theme);
        } catch (error) {}

        updateThemeButton();

    });

}