<?php
// Τίτλος της καρτέλας του browser
$page_title = "Register";
// Δημόσια κεφαλίδα (όνομα βιβλιοθήκης και κουμπιά Login/Register)
require_once "includes/header_public.php";
?>

<main>
    <h2>Register</h2>
    <p id="error-message" style="color: red;"></p>

    <form class="form" id="register-form" action="register_handler.php" method="post" novalidate>
        <label>Username <input type="text" name="username" placeholder="Username"></label>
        <label>Email <input type="email" name="email" placeholder="Email"></label>
        <label>Password <input type="password" name="password" placeholder="Password"></label>
        <label>What's your role?
            <select name="role">
                <option value="Librarian">Librarian</option>
                <option value="Member">Member</option>
            </select>
        </label>
        <label>Special Passcode <input type="password" name="special_passcode" placeholder="Enter your code"></label>
        <input type="submit" value="Register">
    </form>
</main>

<script src="includes/js/validate_email.js"></script>
<script src="includes/js/register.js"></script>

<?php
// Κάτω μέρος σελίδας (κλείνει το </body></html>)
require_once "includes/footer.php";
