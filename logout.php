<?php
session_start();   // Βρίσκουμε το session του χρήστη
session_unset();   // Σβήνουμε τα δεδομένα μέσα του (username, role κ.λπ.)
session_destroy(); // Καταστρέφουμε το ίδιο το session
header("Location: index.php"); // Στέλνουμε τον χρήστη στην αρχική
exit();
