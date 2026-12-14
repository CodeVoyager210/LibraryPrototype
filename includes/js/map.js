// Η θέση της βιβλιοθήκης: [γεωγραφικό πλάτος, γεωγραφικό μήκος] (προσωρινά: κέντρο Αθήνας)
const libraryLocation = [37.9838, 23.7275];

// Φτιάχνουμε τον χάρτη μέσα στο στοιχείο με id="map", κεντραρισμένο στη βιβλιοθήκη, με ζουμ 15
const map = L.map("map").setView(libraryLocation, 15);

// Προσθέτουμε τα «πλακίδια» του χάρτη από το OpenStreetMap
L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

// Βάζουμε ένα σημάδι στη θέση της βιβλιοθήκης, με μήνυμα που ανοίγει μόνο του
L.marker(libraryLocation).addTo(map).bindPopup("Our Library").openPopup();
