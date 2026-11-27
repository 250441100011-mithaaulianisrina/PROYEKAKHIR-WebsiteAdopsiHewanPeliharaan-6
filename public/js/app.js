document.addEventListener("DOMContentLoaded", () => {
    /* =========================================
       MOBILE NAVIGATION
    ========================================= */

    const menuButton = document.getElementById("mobileMenu");
    const navPanel = document.getElementById("navPanel");
    const navbar = document.querySelector(".navbar");

    if (menuButton && navPanel && navbar) {
        menuButton.addEventListener("click", () => {
            const isOpen = navbar.classList.toggle("menu-open");

            menuButton.setAttribute("aria-expanded", String(isOpen));
            menuButton.setAttribute(
                "aria-label",
                isOpen ? "Tutup navigasi" : "Buka navigasi",
            );
        });

        navPanel.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", () => {
                navbar.classList.remove("menu-open");
                menuButton.setAttribute("aria-expanded", "false");
                menuButton.setAttribute("aria-label", "Buka navigasi");
            });
        });
    }

    /* =========================================
       SCROLL REVEAL
    ========================================= */

    const revealElements = document.querySelectorAll(".reveal");

    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 },
        );

        revealElements.forEach((element) => observer.observe(element));
    } else {
        revealElements.forEach((element) => {
            element.classList.add("visible");
        });
    }

    /* =========================================
       REGISTER: SHOW / HIDE PASSWORD
    ========================================= */

    document.querySelectorAll("[data-password-target]").forEach((button) => {
        button.addEventListener("click", () => {
            const targetId = button.dataset.passwordTarget;
            const input = document.getElementById(targetId);

            if (!input) return;

            const isVisible = input.type === "text";

            input.type = isVisible ? "password" : "text";

            button.classList.toggle("is-visible", !isVisible);

            button.setAttribute("aria-pressed", String(!isVisible));

            button.setAttribute(
                "aria-label",
                isVisible ? "Tampilkan kata sandi" : "Sembunyikan kata sandi",
            );
        });
    });

    /* =========================================
       REGISTER: PASSWORD STRENGTH
    ========================================= */

    const passwordInput = document.getElementById("password");
    const strengthBox = document.getElementById("registerStrength");
    const strengthText = document.getElementById("registerStrengthText");
    const strengthBars = strengthBox
        ? strengthBox.querySelectorAll("span")
        : [];

    if (passwordInput && strengthBox && strengthText) {
        passwordInput.addEventListener("input", () => {
            const password = passwordInput.value;

            strengthBox.hidden = password.length === 0;

            if (!password.length) return;

            let score = 0;

            if (password.length >= 8) score++;
            if (/[a-z]/.test(password)) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^a-zA-Z0-9]/.test(password)) score++;

            let level;
            let color;
            let activeBars;

            if (score <= 2) {
                level = "Lemah";
                color = "#c76e64";
                activeBars = 1;
            } else if (score === 3) {
                level = "Cukup";
                color = "#d5a65f";
                activeBars = 2;
            } else if (score === 4) {
                level = "Kuat";
                color = "#82917a";
                activeBars = 3;
            } else {
                level = "Sangat kuat";
                color = "#3e7652";
                activeBars = 4;
            }

            strengthText.textContent = "Kekuatan kata sandi: " + level;

            strengthBars.forEach((bar, index) => {
                bar.style.background = index < activeBars ? color : "#e4e4dc";
            });
        });
    }

    /* =========================================
       REGISTER: PASSWORD CONFIRMATION
    ========================================= */

    const confirmationInput = document.getElementById("password_confirmation");

    const matchMessage = document.getElementById("registerMatchMessage");

    function checkPasswordMatch() {
        if (!passwordInput || !confirmationInput || !matchMessage) {
            return;
        }

        const password = passwordInput.value;
        const confirmation = confirmationInput.value;

        matchMessage.className = "register-match-message";
        matchMessage.textContent = "";

        if (!confirmation.length) return;

        if (password === confirmation) {
            matchMessage.textContent = "✓ Kata sandi cocok.";
            matchMessage.classList.add("match-success");
        } else {
            matchMessage.textContent = "✕ Kata sandi belum cocok.";
            matchMessage.classList.add("match-error");
        }
    }

    if (passwordInput && confirmationInput) {
        passwordInput.addEventListener("input", checkPasswordMatch);
        confirmationInput.addEventListener("input", checkPasswordMatch);
    }

    /* =========================================
       REGISTER: SUBMIT VALIDATION
    ========================================= */

    const registerForm = document.getElementById("registerForm");

    if (registerForm) {
        registerForm.addEventListener("submit", (event) => {
            const password = document.getElementById("password");
            const confirmation = document.getElementById(
                "password_confirmation",
            );

            if (
                password &&
                confirmation &&
                password.value !== confirmation.value
            ) {
                event.preventDefault();

                confirmation.focus();

                checkPasswordMatch();

                return;
            }
        });
    }
});

/* =========================================================
   ANIMALFRIENDS - PASSWORD VISIBILITY
========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-password-toggle]").forEach((button) => {
        button.addEventListener("click", () => {
            const inputId = button.dataset.passwordToggle;
            const passwordInput = document.getElementById(inputId);

            if (!passwordInput) return;

            const isPassword = passwordInput.type === "password";

            passwordInput.type = isPassword ? "text" : "password";
            button.setAttribute("aria-pressed", String(isPassword));
            button.setAttribute(
                "aria-label",
                isPassword ? "Sembunyikan password" : "Tampilkan password",
            );

            const buttonText = button.querySelector(".password-toggle-text");

            if (buttonText) {
                buttonText.textContent = isPassword ? "Sembunyi" : "Lihat";
            }
        });
    });
});
