// Βρίσκουμε τη φόρμα και το σημείο όπου θα δείχνουμε το μήνυμα λάθους
const form = document.getElementById("login-form");
const errorBox = document.getElementById("error-message");

// Όταν ο χρήστης πατήσει "Login", τρέχει αυτή η συνάρτηση
form.addEventListener("submit", function (event) {
    // Διαβάζουμε τις τιμές (το trim στο email όπως στη PHP, ο κωδικός όχι)
    const email = form.elements["email"].value.trim();
    const password = form.elements["password"].value;

    let error = "";

    // Οι έλεγχοι με την ίδια σειρά όπως στο login_handler.php
    if (email === "" || password === "") {
        error = "Please fill all of the boxes in the form";
    } else if (password.length < 8) {
        error = "Password needs to be 8 or more";
    } else if (!isValidEmail(email)) {
        error = "Not a valid email address";
    }

    // Αν βρέθηκε λάθος: σταματάμε την αποστολή και δείχνουμε το μήνυμα
    if (error !== "") {
        event.preventDefault();
        errorBox.textContent = error;
    }
});
