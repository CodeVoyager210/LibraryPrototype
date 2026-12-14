<?php
// Τίτλος της καρτέλας του browser
$page_title = "Login";
// Δημόσια κεφαλίδα (όνομα βιβλιοθήκης και κουμπιά Login/Register)
require_once "includes/header_public.php";
?>

<main>
    <h2>Login</h2>
    <p id="error-message" style="color: red;"></p>

    <form class="form" id="login-form" action="login_handler.php" method="post" novalidate>
        <label>Email <input type="email" name="email" placeholder="Email"></label>
        <label>Password <input type="password" name="password" placeholder="Password"></label>
        <input type="submit" value="Login">
    </form>
</main>

<script src="includes/js/validate_email.js"></script>
<script src="includes/js/login.js"></script>

<?php
// Κάτω μέρος σελίδας (κλείνει το </body></html>)
require_once "includes/footer.php";
