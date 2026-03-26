
function bonjour(texte) {
    console.log("🔤 Fonction bonjour appelée avec : '" + texte + "'");
    
    if (typeof texte !== 'string') {
        alert("❌ Erreur : Le paramètre doit être une chaîne de caractères");
        console.error("Paramètre invalide :", texte);
        return;
    }
    
    let resultat = "";
    
    for (let i = 0; i < texte.length; i++) {
        resultat += texte[i];  
        if (i < texte.length - 1) {  
            resultat += "*";
        }
    }
    
    console.log("⭐ Chaîne transformée : '" + resultat + "'");
    alert("Résultat : " + resultat + " 🍵");
}

function testerFonction() {
    console.log("🧪 Début des tests de la fonction bonjour()");
    
    const tests = ["vent", "matcha", "hello", "a", "🌸🍵", "12345"];
    
    tests.forEach((chaine, index) => {
        console.log(`\nTest ${index + 1}: "${chaine}"`);
        bonjour(chaine);
    });
    
    console.log("✅ Tous les tests sont terminés !");
}

console.log("🚀 Script JavaScript chargé - Exercice 3");
console.log("La fonction bonjour() transforme les chaînes en ajoutant * entre les caractères");

