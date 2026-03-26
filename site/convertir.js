
const TAUX_CONVERSION = 6.55957;

function eurosToFrancs() {
    console.log("🔄 Conversion Euros → Francs");
    
    const inputElement = document.getElementById('valeurInput');
    console.log("📝 Input récupéré :", inputElement);
    
    const valeurSaisie = inputElement.value;
    console.log("🔢 Valeur saisie :", valeurSaisie);
    
    if (valeurSaisie === '' || isNaN(valeurSaisie) || valeurSaisie < 0) {
        afficherResultat("❌ Veuillez saisir un nombre valide positif");
        console.error("❌ Valeur invalide :", valeurSaisie);
        return;
    }
    
    const euros = parseFloat(valeurSaisie);
    console.log("💰 Euros à convertir :", euros);
    
    const francs = euros * TAUX_CONVERSION;
    console.log("💵 Résultat conversion :", francs);
    
    const resultatFormate = `${euros} € = ${francs.toFixed(2)} FRF`;
    console.log("🎯 Résultat formaté :", resultatFormate);
    
    afficherResultat(resultatFormate);
    
}

function francsToEuros() {
    console.log("🔄 Conversion Francs → Euros");
    
    const inputElement = document.getElementById('valeurInput');
    console.log("📝 Input récupéré :", inputElement);
    
    const valeurSaisie = inputElement.value;
    console.log("🔢 Valeur saisie :", valeurSaisie);
    
    if (valeurSaisie === '' || isNaN(valeurSaisie) || valeurSaisie < 0) {
        afficherResultat("❌ Veuillez saisir un nombre valide positif");
        console.error("❌ Valeur invalide :", valeurSaisie);
        return;
    }
    
    const francs = parseFloat(valeurSaisie);
    console.log("💵 Francs à convertir :", francs);
    
    const euros = francs / TAUX_CONVERSION;
    console.log("💰 Résultat conversion :", euros);
    
    const resultatFormate = `${francs} FRF = ${euros.toFixed(2)} €`;
    console.log("🎯 Résultat formaté :", resultatFormate);
    
    afficherResultat(resultatFormate);
    
}

function afficherResultat(texte) {
    const resultatElement = document.getElementById('resultat');
    console.log("📊 Affichage du résultat :", texte);
    resultatElement.textContent = texte;
    
    if (texte.includes('❌')) {
        resultatElement.style.backgroundColor = '#ffeaea';
        resultatElement.style.borderLeftColor = '#b00020';
    } else {
        resultatElement.style.backgroundColor = '#e5f6e5';
        resultatElement.style.borderLeftColor = '#28a745';
    }
}

console.log("🚀 Convertisseur Euros/Francs chargé !");
console.log("💱 Taux de conversion : 1 € = " + TAUX_CONVERSION + " FRF");
console.log("📝 Utilisez les boutons pour convertir vos valeurs");