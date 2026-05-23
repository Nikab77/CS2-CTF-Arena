function showLogin() {
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");
    const loginTab = document.getElementById("loginTab");
    const registerTab = document.getElementById("registerTab");

    if (loginForm && registerForm && loginTab && registerTab) {
        loginForm.classList.add("active");
        registerForm.classList.remove("active");

        loginTab.classList.add("active");
        registerTab.classList.remove("active");
    }
}

function showRegister() {
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");
    const loginTab = document.getElementById("loginTab");
    const registerTab = document.getElementById("registerTab");

    if (loginForm && registerForm && loginTab && registerTab) {
        registerForm.classList.add("active");
        loginForm.classList.remove("active");

        registerTab.classList.add("active");
        loginTab.classList.remove("active");
    }
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);

    if (!input) return;

    input.type = input.type === "password" ? "text" : "password";
}

/* RESET HINTS WHEN PAGE LOADS */
document.addEventListener("DOMContentLoaded", function () {
    const hint1 = document.getElementById("hint1");
    const hint2 = document.getElementById("hint2");
    const hint1Btn = document.getElementById("hint1Btn");
    const hint2Btn = document.getElementById("hint2Btn");

    if (hint1) {
        hint1.classList.add("hidden-hint");
        hint1.classList.remove("show-hint");
    }

    if (hint2) {
        hint2.classList.add("hidden-hint");
        hint2.classList.remove("show-hint");
    }

    if (hint1Btn) {
        hint1Btn.innerText = "Reveal Hint 1";
        hint1Btn.disabled = false;
    }

    if (hint2Btn) {
        hint2Btn.innerText = "Hint 2 Locked";
        hint2Btn.disabled = true;
        hint2Btn.classList.add("locked-button");
    }
});

function revealHintOne() {
    const hint1 = document.getElementById("hint1");
    const hint1Btn = document.getElementById("hint1Btn");
    const hint2Btn = document.getElementById("hint2Btn");

    if (!hint1 || !hint1Btn || !hint2Btn) return;

    const confirmReveal = confirm("Reveal Hint 1? Try solving without hints first.");

    if (confirmReveal) {
        hint1.classList.remove("hidden-hint");
        hint1.classList.add("show-hint");

        hint1Btn.innerText = "Hint 1 Revealed";
        hint1Btn.disabled = true;

        hint2Btn.disabled = false;
        hint2Btn.classList.remove("locked-button");
        hint2Btn.innerText = "Reveal Hint 2";
    }
}

function revealHintTwo() {
    const hint1 = document.getElementById("hint1");
    const hint2 = document.getElementById("hint2");
    const hint2Btn = document.getElementById("hint2Btn");

    if (!hint1 || !hint2 || !hint2Btn) return;

    if (!hint1.classList.contains("show-hint")) {
        alert("Reveal Hint 1 first.");
        return;
    }

    const confirmReveal = confirm("Reveal Hint 2? This gives stronger guidance.");

    if (confirmReveal) {
        hint2.classList.remove("hidden-hint");
        hint2.classList.add("show-hint");

        hint2Btn.innerText = "Hint 2 Revealed";
        hint2Btn.disabled = true;
    }
}