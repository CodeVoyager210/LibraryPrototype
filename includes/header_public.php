<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? "Home" ?></title>
    <?php // Φορτώνουμε το αρχείο με τη μορφοποίηση (CSS) ?>
    <link rel="stylesheet" href="includes/css/style.css">
    <?php // Μορφοποίηση της βιβλιοθήκης χαρτών Leaflet ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body>
    <?php // Δημόσια κεφαλίδα: όνομα βιβλιοθήκης και κουμπιά Login/Register (δεν χρειάζεται σύνδεση) ?>
    <header>
        <h1>Our Library</h1>
        <nav>
            <a class="btn btn-login" href="login.php">Login</a>
            <a class="btn btn-register" href="register.php">Register</a>
        </nav>
    </header>
