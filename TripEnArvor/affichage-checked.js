function afficheCaracteristiques() {
    let categorie = document.getElementById("categorie").value;
    let restaurant = document.getElementById("zoneCaractéristiquesRestaurant");
    let activite = document.getElementById("zoneCaractéristiquesActivite");
    let spectacle = document.getElementById("zoneCaractéristiquesSpectacle");
    let attraction = document.getElementById("zoneCaractéristiquesAttraction");
    let visite = document.getElementById("zoneCaractéristiquesVisite");

    restaurant.style.display = 'none';
    activite.style.display = 'none';
    spectacle.style.display = 'none';
    attraction.style.display = 'none';
    visite.style.display = 'none';

    if (categorie == "Restaurant") {
        restaurant.style.display = 'block';
    } else if (categorie == "Activite") {
        activite.style.display = 'block';
    } else if (categorie == "Spectacles") {
        spectacle.style.display = 'block';
    } else if (categorie == "Parc d'attractions") {
        attraction.style.display = 'block';
    } else if (categorie == "Visite") {
        visite.style.display = 'block';
    }
}

function afficheHoraires() {
    
}

// Gérer le changement de catégorie
document.getElementById("categorie").addEventListener('change', afficheCaracteristiques);
    
afficheCaracteristiques(); // Initialiser l'état des détails au chargement