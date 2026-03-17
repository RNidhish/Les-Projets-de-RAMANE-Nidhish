 // Fonction pour afficher/masquer les champs en fonction de la sélection du bouton radio
 function toggleFields() {
    const radioValue = document.querySelector('input[name="option_offre"]:checked').value;
    const semaineLancementField = document.getElementById("semaine_lancement").closest(".row-option");
    const dureeField = document.getElementById("duree").closest(".row-option2");

    if (radioValue === "aucune") {
        semaineLancementField.style.display = "none"; // Masquer le champ de la semaine de lancement
        dureeField.style.display = "none"; // Masquer le champ de durée
    } else {
        semaineLancementField.style.display = "flex"; // Afficher le champ de la semaine de lancement
        dureeField.style.display = "flex"; // Afficher le champ de durée
    }
}

// Écoutez les changements sur les boutons radio pour activer la fonction toggleFields
window.onload = function() {
    const radioButtons = document.querySelectorAll('input[name="option_offre"]');
    radioButtons.forEach(radio => {
        radio.addEventListener('change', toggleFields);
    });
    toggleFields(); // Initialiser l'état des champs au chargement
};


// Fonction pour afficher les détails spécifiques à la catégorie
function showCategoryDetails() {
    const categoryValue = document.getElementById("categorie").value;
    const restaurantDetails = document.getElementById("restaurant-details");
    const activiteDetails = document.getElementById("activite-details");
    const spectacleDetails = document.getElementById("spectacle");
    const parcDetails = document.getElementById("parc-details");
    const visiteDetails = document.getElementById("visite-details");

    // Masquer tous les détails au début
    restaurantDetails.style.display = "none";
    activiteDetails.style.display = "none";
    spectacleDetails.style.display = "none";
    parcDetails.style.display = "none";
    visiteDetails.style.display = "none";

    // Afficher la section correspondante à la catégorie sélectionnée
    if (categoryValue === "Restaurant") { 
        restaurantDetails.style.display = "block"; // Affiche les détails du restaurant
    } else if (categoryValue === "Activite") { 
        activiteDetails.style.display = "block"; // Affiche les détails de l'activité
    } else if (categoryValue === "Spectacles") { 
        spectacleDetails.style.display = "block"; // Affiche les détails du spectacle
    } else if (categoryValue === "Parc d'attractions") { 
        parcDetails.style.display = "block"; // Affiche les détails du parc
    } else if (categoryValue === "Visite") { 
        visiteDetails.style.display = "block"; // Affiche les détails de la visite
    }
}


// Écoutez les changements sur les boutons radio pour activer la fonction toggleFields
window.onload = function() {
    // Gérer les boutons radio
    const radioButtons = document.querySelectorAll('input[name="option_offre"]');
    radioButtons.forEach(radio => {
        radio.addEventListener('change', toggleFields);
    });
    toggleFields(); // Initialiser l'état des champs au chargement

    // Gérer le changement de catégorie
    document.getElementById("categorie").addEventListener('change', showCategoryDetails);
    
    showCategoryDetails(); // Initialiser l'état des détails au chargement
};


// Upload image

function displayUploadedImages(input) {
    const container = document.getElementById('uploaded-images-container');
    container.innerHTML = ''; // Clear previous images
    if (input.files) {
        Array.from(input.files).forEach((file) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = '100px';
                img.style.height = '100px';
                img.style.objectFit = 'cover';
                img.style.border = '1px solid #ddd';
                container.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
}

// Fonction pour precendente

function goBack() {
    window.history.back();
}

// oui ou non
function toggleTextarea() {
    const ouiChecked = document.getElementById('oui').checked;
    const textarea = document.getElementById('pmr-access');
    textarea.disabled = !ouiChecked; 
    if (!ouiChecked) {
        textarea.value = ''; 
    }
}

// time

document.addEventListener("DOMContentLoaded", function () {
    const days = ["lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi", "dimanche"];

    days.forEach(function (day) {
        const toggleSwitch = document.getElementById(`${day}-toggle`);
        const matinTime = document.querySelector(`#${day} .matin-time`);
        const soirTime = document.querySelector(`#${day} .soir-time`);
        const matinCheckbox = document.querySelector(`#${day} .matin-time .custom-checkbox`);
        const soirCheckbox = document.querySelector(`#${day} .soir-time .custom-checkbox`);
        const matinInputs = document.querySelectorAll(`#${day} .matin-inputs input`);
        const soirInputs = document.querySelectorAll(`#${day} .soir-inputs input`);

        // Function to toggle the visibility of matin and soir sections
        toggleSwitch.addEventListener("change", function () {
            const show = this.checked;
            matinTime.style.display = show ? "flex" : "none";
            soirTime.style.display = show ? "flex" : "none";

            // Reset matin and soir inputs when hidden
            if (!show) {
                matinCheckbox.checked = false;
                soirCheckbox.checked = false;
                toggleInputs(matinInputs, false);
                toggleInputs(soirInputs, false);
            }
        });

        // Function to toggle input enable/disable
        function toggleInputs(inputs, enable) {
            inputs.forEach(input => {
                input.disabled = !enable;
                if (!enable) input.value = "00:00"; // Reset value to default
            });
        }

        // Toggle matin inputs based on checkbox
        matinCheckbox.addEventListener("change", function () {
            toggleInputs(matinInputs, this.checked);
        });

        // Toggle soir inputs based on checkbox
        soirCheckbox.addEventListener("change", function () {
            toggleInputs(soirInputs, this.checked);
        });
    });
});

// presations

document.getElementById('add-prestation-checkbox').addEventListener('change', function () {
    const formContainer = document.getElementById('prestation-form-container');
    if (this.checked) {
        formContainer.style.display = 'block'; // Show the form
    } else {
        formContainer.style.display = 'none'; // Hide the form
    }
});

// attractions

document.getElementById('add-attractions-checkbox').addEventListener('change', function () {
    const attractionFormContainer = document.getElementById('attraction-form-container');
    if (this.checked) {
        attractionFormContainer.style.display = 'block'; // Show the form
    } else {
        attractionFormContainer.style.display = 'none'; // Hide the form
    }
});

