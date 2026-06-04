document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("registerForm");
    const password = document.getElementById("contrasenia");
    const confirmPassword = document.getElementById("confirmar_contrasenia");
    const passwordStatus = document.getElementById("passwordStatus");

    function validatePasswords() {
        if (confirmPassword.value === '') {
            passwordStatus.textContent = '';
            passwordStatus.className = 'password-status';
            return true;
        }

        if (password.value !== confirmPassword.value) {
            passwordStatus.textContent = 'Las contrasenias no coinciden.';
            passwordStatus.className = 'password-status is-error';
            return false;
        }

        passwordStatus.textContent = 'Las contrasenias coinciden.';
        passwordStatus.className = 'password-status is-ok';
        return true;
    }

    password.addEventListener("input", validatePasswords);
    confirmPassword.addEventListener("input", validatePasswords);

    form.addEventListener("submit", function (event) {
        if (!validatePasswords()) {
            event.preventDefault();
        }
    });
});
