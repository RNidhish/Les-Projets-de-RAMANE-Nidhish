async function rechercheMotcle() {
    document.querySelector("#retourRecherche").innerHTML = ""
    let motCle = document.querySelector("#MonMotCle").value;
    let tableauOffres = [];
    if (motCle.length > 5) {
        const req = await fetch(`https://ben7.ventsdouest.dev/recherche.php?motCle=${motCle}`)
        const json = await req.json()
        if(json.length > 0){
            json.forEach((offre) => {
                tableauOffres.push(offre.identifiant_o)
            });
        }
    }
}