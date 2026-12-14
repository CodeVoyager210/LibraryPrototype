<?php

// Επιστρέφει true αν έστω ένα από τα πεδία που της δίνεις είναι κενό
function has_empty_field(...$fields) {
    foreach ($fields as $field) {
        if (empty($field)) {
            return true;
        }
    }
    return false;
}

// Ελέγχει το email και τον κωδικό (οι κοινοί έλεγχοι σύνδεσης και εγγραφής).
// Επιστρέφει το μήνυμα λάθους, ή κενό κείμενο "" αν όλα είναι σωστά
function validate_email_and_password($email, $password) {
    // Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες
    if (strlen($password) < 8) {
        return "Password needs to be 8 or more";
    }

    // Το email πρέπει να έχει σωστή μορφή
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return "Not a valid email address";
    }

    return "";
}

// Επιστρέφει το role_id (1 = Librarian, 2 = Member) αν ο ρόλος και ο ειδικός κωδικός ταιριάζουν,
// αλλιώς επιστρέφει null (δηλαδή «τίποτα»)
function get_role_id($role, $special_passcode) {
    if ($role == "Librarian" && $special_passcode == "LIBR2026") {
        return 1;
    }
    if ($role == "Member" && $special_passcode == "MEMB2026") {
        return 2;
    }
    return null;
}

// Ελέγχει τα στοιχεία της σύνδεσης.
// Επιστρέφει το μήνυμα λάθους, ή κενό κείμενο "" αν όλα είναι σωστά
function validate_login($email, $password) {
    if (has_empty_field($email, $password)) {
        return "Please fill all of the boxes in the form";
    }

    return validate_email_and_password($email, $password);
}

// Ελέγχει τα στοιχεία της εγγραφής.
// Επιστρέφει το μήνυμα λάθους, ή κενό κείμενο "" αν όλα είναι σωστά
function validate_registration($username, $email, $password, $role, $special_passcode) {
    if (has_empty_field($username, $email, $password, $role, $special_passcode)) {
        return "Please fill all of the boxes in the form";
    }

    // Οι κοινοί έλεγχοι email και κωδικού
    $error = validate_email_and_password($email, $password);
    if ($error !== "") {
        return $error;
    }

    // Το username δεν πρέπει να ξεπερνά τους 20 χαρακτήρες (όριο της στήλης στη βάση)
    if (strlen($username) > 20) {
        return "Username is too long";
    }

    // Ο ρόλος γίνεται δεκτός μόνο με τον σωστό ειδικό κωδικό
    if (get_role_id($role, $special_passcode) === null) {
        return "Error wrong special code";
    }

    return "";
}
