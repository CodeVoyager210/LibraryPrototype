<?php
// Δημόσια κεφαλίδα (όνομα βιβλιοθήκης και κουμπιά Login/Register)
require_once "includes/header_public.php";
?>

<main>
    <h2>Welcome to Our Library</h2>
    <?php // Η εικόνα παρέχεται από το Unsplash (https://unsplash.com) ?>
    <img class="hero-image" src="pictures/library.jpg" alt="Curved wall of bookshelves inside a large library">
    <p>
        Browse our collection of books, reserve the ones you like and
        borrow them with just a few clicks. Create a free account to get started.
    </p>
    <p>
        Librarians can manage the collection and loans, and members can
        reserve books and follow their loans.
    </p>

    <section class="info">
        <h3>Opening Hours</h3>
        <ul>
            <li>Monday - Friday: 09:00 - 20:00</li>
            <li>Saturday: 10:00 - 16:00</li>
            <li>Sunday: Closed</li>
        </ul>

        <h3>Contact</h3>
        <address>
            <p>123 Library Street, Athens</p>
            <p>Phone: <a href="tel:+302100000000">+30 210 000 0000</a></p>
            <p>Email: <a href="mailto:info@example.com">info@example.com</a></p>
        </address>

        <h3>Find Us</h3>
        <div id="map"></div>
    </section>
</main>

<?php // Πρώτα η βιβλιοθήκη Leaflet, μετά το δικό μας script που τη χρησιμοποιεί ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="includes/js/map.js"></script>

<?php
// Κάτω μέρος σελίδας (κλείνει το </body></html>)
require_once "includes/footer.php";
