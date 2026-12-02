// =========================
// DELETE CONFIRMATION
// =========================

function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
}

// =========================
// SHOW / HIDE PASSWORD
// =========================

function togglePassword() {

    const passwordInput = document.getElementById("password");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }

}

// =========================
// AUTO-HIDE ALERTS
// =========================

setTimeout(function () {

    const alerts = document.querySelectorAll(".alert-success, .alert-error");

    alerts.forEach(function (alert) {
        alert.style.display = "none";
    });

}, 4000);

// =========================
// PREVENT DOUBLE SUBMISSION
// =========================

document.addEventListener("DOMContentLoaded", function () {

    const forms = document.querySelectorAll("form");

    forms.forEach(function (form) {

        form.addEventListener("submit", function () {

            const submitButton = form.querySelector('button[type="submit"]');

            if (submitButton) {

                submitButton.disabled = true;
                submitButton.innerText = "Processing...";

            }

        });

    });

});