<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library</title>
    <?php // Φορτώνουμε το αρχείο με τη μορφοποίηση (CSS) ?>
    <link rel="stylesheet" href="includes/css/style.css">
</head>

<body>
    <header>
        <h1>Our Library</h1>
        <nav>
            <?php // Αν η σελίδα δεν όρισε $site_id, χρησιμοποιούμε 0 ?>
            <?php $id = $site_id ?? 0; ?>

            <?php if ($id === 1 || $id === 2) { ?>
                <?php // Είμαστε σε σελίδα ρόλου: κουμπί επιστροφής στο dashboard ?>
                <a class="btn btn-login" href="dashboard.php">Return to Dashboard</a>
            <?php } elseif ($_SESSION["role_id"] === 1) { ?>
                <?php // Dashboard βιβλιοθηκάριου: μενού με τις επιλογές του ?>
                <a class="btn btn-login" href="manage_books.php">Manage Books</a>
                <a class="btn btn-login" href="reservations.php">Reservations</a>
                <a class="btn btn-login" href="loans.php">Loans</a>
            <?php } else { ?>
                <?php // Dashboard μέλους: μενού με τις επιλογές του ?>
                <a class="btn btn-login" href="browse_books.php">Browse Books</a>
                <a class="btn btn-login" href="my_reservations.php">My Reservations</a>
                <a class="btn btn-login" href="my_loans.php">My Loans</a>
            <?php } ?>

            <a class="btn btn-register" href="logout.php">Log out</a>
        </nav>
    </header>
