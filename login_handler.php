<?php

session_start();                    // Χρειάζεται για να αποθηκεύσουμε τα στοιχεία του χρήστη μετά τη σύνδεση
require "includes/connect_db.php";  // Σύνδεση με τη βάση ($conn)
require "includes/functions.php";   // Οι συναρτήσεις ελέγχου

// Παίρνουμε τα στοιχεία της φόρμας. Το trim κόβει κενά αρχής/τέλους, το ?? "" βάζει κενό αν λείπει το πεδίο
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";


// Ελέγχουμε τα στοιχεία. Αν η συνάρτηση επιστρέψει μήνυμα, το δείχνουμε και σταματάμε
$error = validate_login($email, $password);
if ($error !== "") {
    echo $error;
    exit();
}


try {
    // Ψάχνουμε στη βάση τον χρήστη με αυτό το email. Το ? γεμίζει με το bind_param
    // (prepared statement), ώστε να μη γίνεται SQL injection. Το "s" σημαίνει ότι η τιμή είναι κείμενο
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc(); // η γραμμή του χρήστη, ή null αν δεν βρέθηκε

    // Αν βρέθηκε χρήστης και ο κωδικός ταιριάζει με το hash που είναι αποθηκευμένο στη βάση
    if ($user && password_verify($password,$user["password"])) {
        // Αποθηκεύουμε στο session ποιος είναι ο χρήστης
        $_SESSION["username"] = $user["username"];
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["role_id"] = $user["role_id"];

        // Τον στέλνουμε στο dashboard
        header("Location: dashboard.php");

        exit();
    } else {
        // Το μήνυμα δεν λέει ποιο από τα δύο είναι λάθος, ώστε να μη βοηθά όποιον μαντεύει
        echo "Email wrong or password";
    }

} catch (Exception $e) {
    // Το τεχνικό σφάλμα γράφεται στο log, ο χρήστης βλέπει φιλικό μήνυμα
    error_log("login_handler.php: " . $e->getMessage());
    echo "Something went wrong. Please try again later.";
    exit();
}
