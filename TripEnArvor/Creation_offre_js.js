function toggleFields() {
    const radioValue = document.querySelector('input[name="option_offre"]:checked').value;
    const semaineLancementField = document.getElementById("semaine_lancement").closest(".row-option");
    const dureeField = document.getElementById("duree").closest(".row-option2");

    if (radioValue === "aucune") {
        semaineLancementField.style.display = "none"; // Hide the launch week field
        dureeField.style.display = "none"; // Hide the duration field
    } else {
        semaineLancementField.style.display = "flex"; // Show the launch week field
        dureeField.style.display = "flex"; // Show the duration field
    }
}

function showCategoryDetails() {
    const categoryValue = document.getElementById("categorie").value;
    const restaurantDetails = document.getElementById("restaurant-details");
    const activiteDetails = document.getElementById("activite-details");
    const spectacleDetails = document.getElementById("spectacle");
    const parcDetails = document.getElementById("parc-details");
    const visiteDetails = document.getElementById("visite-details");

    // Hide all details initially
    restaurantDetails.style.display = "none";
    activiteDetails.style.display = "none";
    spectacleDetails.style.display = "none";
    parcDetails.style.display = "none";
    visiteDetails.style.display = "none";

    // Show the relevant section based on selected category
    if (categoryValue === "cat1") {
        restaurantDetails.style.display = "block"; 
    } else if (categoryValue === "cat2") {
        activiteDetails.style.display = "block";
    } else if (categoryValue === "cat3") {
        spectacleDetails.style.display = "block"; 
    } else if (categoryValue === "cat4") {
        parcDetails.style.display = "block"; 
    } else if (categoryValue === "cat5") {
        visiteDetails.style.display = "block"; 
    }
}

// Initialize event listeners and set initial field states
window.onload = function() {
    // Manage radio buttons for offer options
    const radioButtons = document.querySelectorAll('input[name="option_offre"]');
    radioButtons.forEach(radio => {
        radio.addEventListener('change', toggleFields);
    });
    toggleFields(); // Initialize field visibility based on selected radio

    // Manage category dropdown
    document.getElementById("categorie").addEventListener('change', showCategoryDetails);
    showCategoryDetails(); // Initialize category details based on current selection
};



// Upload image
function displayFileName(input) {
    const fileName = input.files[0] ? input.files[0].name : '';
    const messageContainer = document.getElementById('file-upload-message');
    const uploadedFileName = document.getElementById('uploaded-file-name');

    if (fileName) {
        uploadedFileName.textContent = fileName;
        messageContainer.style.display = 'block';
    } else {
        messageContainer.style.display = 'none';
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

// date

document.addEventListener("DOMContentLoaded", function() {
    // Array of all toggle switch IDs
    const days = ["lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi", "dimanche"];

    // Loop through each day to add event listeners
    days.forEach(function(day) {
        const toggleSwitch = document.getElementById(`${day}-toggle`);
        const matinTime = document.querySelector(`#${day} .matin-time`);
        const soirTime = document.querySelector(`#${day} .soir-time`);

        // Function to show or hide the time slots for each day
        toggleSwitch.addEventListener("change", function() {
            if (this.checked) {
                matinTime.style.display = "flex";  // Show Matin
                soirTime.style.display = "flex";   // Show Soir
            } else {
                matinTime.style.display = "none";  // Hide Matin
                soirTime.style.display = "none";   // Hide Soir
            }
        });
    });
});


