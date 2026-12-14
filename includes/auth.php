<?php
// Ανοίγουμε το session, δηλαδή το «συρτάρι» του χρήστη στον server
session_start();

// Αν δεν υπάρχει username στο session, ο χρήστης δεν έχει συνδεθεί.
// Τον στέλνουμε στη σελίδα σύνδεσης και σταματάμε το πρόγραμμα
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit(); }
