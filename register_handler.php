<?php
require "includes/connect_db.php";  // Σύνδεση με τη βάση ($conn)
require "includes/functions.php";   // Οι συναρτήσεις ελέγχου

// Παίρνουμε τα στοιχεία της φόρμας (trim = κόψιμο κενών, ?? "" = κενό αν λείπει το πεδίο)
$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";
$special_passcode = trim($_POST["special_passcode"] ?? "");


// Ελέγχουμε όλα τα στοιχεία. Αν η συνάρτηση επιστρέψει μήνυμα, το δείχνουμε και σταματάμε
$error = validate_registration($username, $email, $password, $role, $special_passcode);
if ($error !== "") {
    echo $error;
    exit();
}

// Κατακερματίζουμε (hash) τον κωδικό. Στη βάση δεν αποθηκεύεται ποτέ ο πραγματικός κωδικός
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Βρίσκουμε το role_id που θα αποθηκευτεί (1 = Librarian, 2 = Member)
$role_id = get_role_id($role, $special_passcode);



try {
    // Αποθηκεύουμε τον νέο χρήστη. Τα ? γεμίζουν με το bind_param (προστασία από SQL injection).
    // Το "sssi" σημαίνει: τρία κείμενα (username, email, password) και ένας ακέραιος (role_id)
    $stmt = $conn->prepare("INSERT INTO users (username,email,password,role_id) VALUES (?,?,?,?)");
    $stmt->bind_param("sssi",$username,$email,$password_hashed,$role_id);
    $stmt->execute();

    // Σε επιτυχία, στέλνουμε τον χρήστη να συνδεθεί
    header("Location: login.php");


    exit();
} catch (Exception $e) {
    // Ο κωδικός 1062 σημαίνει ότι το username ή το email υπάρχει ήδη (μοναδικά πεδία στη βάση)
    if ($e->getCode() == 1062) {
        echo "This username or email is already registered";
        exit();
    } else {
        // Άλλο σφάλμα: γράφεται στο log και ο χρήστης βλέπει φιλικό μήνυμα
        error_log("register_handler.php: " . $e->getMessage());
        echo "Something went wrong. Please try again later";
        exit();
    }
}
