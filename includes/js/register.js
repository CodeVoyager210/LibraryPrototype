// Βρίσκουμε τη φόρμα και το σημείο όπου θα δείχνουμε το μήνυμα λάθους
const form = document.getElementById("register-form");
const errorBox = document.getElementById("error-message");

// Όταν ο χρήστης πατήσει "Register", τρέχει αυτή η συνάρτηση
form.addEventListener("submit", function (event) {
    // Διαβάζουμε τις τιμές. Το trim() κόβει τα κενά αρχής/τέλους (όπως στη PHP)
    const username = form.elements["username"].value.trim();
    const email = form.elements["email"].value.trim();
    const password = form.elements["password"].value; // ο κωδικός δεν κόβεται, όπως στη PHP
    const role = form.elements["role"].value;
    const passcode = form.elements["special_passcode"].value.trim();

    let error = "";

    // Οι έλεγχοι γίνονται με την ίδια σειρά όπως στο register_handler.php
    if (username === "" || email === "" || password === "" || role === "" || passcode === "") {
        error = "Please fill all of the boxes in the form";
    } else if (password.length < 8) {
        error = "Password needs to be 8 or more";
    } else if (!isValidEmail(email)) {
        error = "Not a valid email address";
    } else if (username.length > 20) {
        error = "Username is too long";
    }

    // Αν βρέθηκε λάθος: σταματάμε την αποστολή και δείχνουμε το μήνυμα
    if (error !== "") {
        event.preventDefault();
        errorBox.textContent = error;
    }
});
