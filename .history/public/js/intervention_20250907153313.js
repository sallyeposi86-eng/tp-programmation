document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    
    form.addEventListener("submit", function (e) {
        let valid = true;
        let messages = [];

        // Nom et prénom non vide
        const nom = document.getElementById("intervention_nom_client");
        const prenom = document.getElementById("intervention_prenom_client");
        if (!nom.value.trim()) { valid = false; messages.push("Nom requis."); }
        if (!prenom.value.trim()) { valid = false; messages.push("Prénom requis."); }

        // Email correct
        const email = document.getElementById("intervention_email_client");
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value)) { valid = false; messages.push("Email invalide."); }

        // Téléphone : 8 à 15 chiffres
        const tel = document.getElementById("intervention_telephone_client");
        const telRegex = /^\d{8,15}$/;
        if (!telRegex.test(tel.value)) { valid = false; messages.push("Téléphone invalide."); }

        if (!valid) {
            e.preventDefault();
            alert(messages.join("\n"));
        }
    });
});