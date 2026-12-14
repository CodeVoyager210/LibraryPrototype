// Επιστρέφει true αν το email έχει σωστή μορφή, αλλιώς false
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}
