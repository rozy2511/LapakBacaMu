import './bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

document.addEventListener("DOMContentLoaded", () => {

    /* ===============================
       PASSWORD RULE VALIDATION
    =============================== */

    const passwordInput = document.getElementById("password");

    if (passwordInput) {

        const rules = {
            length: document.getElementById("rule-length"),
            uppercase: document.getElementById("rule-uppercase"),
            number: document.getElementById("rule-number"),
            symbol: document.getElementById("rule-symbol"),
        };

        passwordInput.addEventListener("input", (e) => {
            const value = e.target.value;

            validateRule(value.length >= 8, rules.length);
            validateRule(/[A-Z]/.test(value), rules.uppercase);
            validateRule(/[0-9]/.test(value), rules.number);
            validateRule(/[^A-Za-z0-9]/.test(value), rules.symbol);
        });

        function validateRule(condition, element) {
            if (!element) return;

            const icon = element.querySelector(".rule-icon");

            if (condition) {
                element.classList.remove("rule-invalid");
                element.classList.add("rule-valid");

                if (icon) {
                    icon.classList.remove("bi-x-circle");
                    icon.classList.add("bi-check-circle");
                }
            } else {
                element.classList.remove("rule-valid");
                element.classList.add("rule-invalid");

                if (icon) {
                    icon.classList.remove("bi-check-circle");
                    icon.classList.add("bi-x-circle");
                }
            }
        }
    }


    /* ===============================
       TOGGLE PASSWORD VISIBILITY
    =============================== */

    document.querySelectorAll(".toggle-password").forEach((button) => {

        button.addEventListener("click", () => {

            const inputGroup = button.closest(".input-group");
            if (!inputGroup) return;

            const input = inputGroup.querySelector("input");
            const icon = button.querySelector("i");

            if (!input || !icon) return;

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            }

        });

    });

});
