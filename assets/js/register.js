const registerForm = document.getElementById("register-form");
const username = document.getElementById("username");
const password = document.getElementById("password");
const code = document.getElementById("code");

registerForm.addEventListener("input", function (event) {
    event.target.setCustomValidity("");
});

registerForm.addEventListener("submit", function (event) {
    const passwordCharacters = Array.from(password.value).length;
    // Οι ελληνικοί χαρακτήρες μπορεί να πιάνουν πάνω από ένα byte.
    const passwordBytes = new TextEncoder().encode(password.value).length;

    if (username.value.trim() === "") {
        username.setCustomValidity("Συμπλήρωσε το όνομα χρήστη.");
    }

    if (passwordCharacters < 8 || passwordBytes > 72) {
        password.setCustomValidity("Χρησιμοποίησε τουλάχιστον 8 χαρακτήρες και έως 72 bytes.");
    }

    if (code.value.trim() === "") {
        code.setCustomValidity("Συμπλήρωσε τον ειδικό κωδικό εγγραφής.");
    }

    if (!registerForm.reportValidity()) {
        event.preventDefault();
    }
});
