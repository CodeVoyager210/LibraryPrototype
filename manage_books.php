<?php
$site_id = 1; // Ο ρόλος που απαιτεί η σελίδα (1 = Librarian, όπως στον πίνακα roles). ΠΡΕΠΕΙ να οριστεί πριν το check_role.php
require_once "includes/auth.php";       // Έλεγχος ότι ο χρήστης είναι συνδεδεμένος
require_once "includes/check_role.php"; // Έλεγχος ότι ο ρόλος του είναι ο σωστός
require_once "includes/header.php";     // Πάνω μέρος σελίδας
?>

<main>
    <h2>Manage Books</h2>
    <p>This page is under construction.</p>
</main>

<?php
require_once "includes/footer.php";     // Κάτω μέρος σελίδας
