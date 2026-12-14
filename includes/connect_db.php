<?php
// Στοιχεία σύνδεσης με τη βάση (οι προεπιλογές του XAMPP)
$servername = "localhost";  // ο server της βάσης (ο ίδιος υπολογιστής)
$username_db = "root";      // ο χρήστης της MySQL
$password_db = "";          // ο κωδικός της MySQL (κενός στο XAMPP)
$dbname = "library";        // το όνομα της βάσης

// Ανοίγουμε τη σύνδεση. Το $conn το χρησιμοποιούν τα αρχεία που κάνουν require αυτό το αρχείο
$conn = new mysqli($servername,$username_db,$password_db,$dbname);

// Αν η σύνδεση αποτύχει, σταματάμε όλο το πρόγραμμα και δείχνουμε το λόγο
if ($conn->connect_error) { die("Error Connecting to Database: " . $conn->connect_error);}

// Ορίζουμε την κωδικοποίηση χαρακτήρων, ώστε να αποθηκεύονται σωστά τα ελληνικά
$conn->set_charset("utf8");
