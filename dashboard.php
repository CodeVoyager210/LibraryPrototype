<?php
// Μόνο συνδεδεμένοι χρήστες (οποιουδήποτε ρόλου) μπορούν να δουν τη σελίδα
require_once "includes/auth.php";
// Πάνω μέρος σελίδας (HTML και σύνδεσμοι)
require_once "includes/header.php";
// Χαιρετισμός. Το htmlspecialchars προστατεύει από κακόβουλο κώδικα μέσα στο όνομα
echo "<main><p>Hello," . htmlspecialchars($_SESSION['username']) . "!</p></main>";
// Κάτω μέρος σελίδας
require_once "includes/footer.php";
