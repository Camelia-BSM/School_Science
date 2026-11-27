
<script>

const niveau = document.getElementById("niveau");
const matiere = document.getElementById("matiere");
let niveau_actuel = "<?php echo $_SESSION['niveau']; ?>";
let matiere_actuel = "<?php echo $_SESSION['matiere']; ?>";


function naviguer_niveau() {
    const url = `/School_Science/cours_${matiere_actuel}/pages_accueil_${matiere_actuel}/${niveau}.php`;
    window.location.href = url;
}


function naviguer_matiere() {
    const url = `/School_Science/cours_${matiere}/pages_accueil_${matierel}/${niveau_actuel}.php`;
    window.location.href = url;
}

niveau.addEventListener("change", naviguer_niveau);
matiere.addEventListener("change", naviguer_matiere);

// niveau.addEventListener("change", naviguer);
// matiere.addEventListener("change", naviguer);

// function naviguer() {
//     const url = `/School_Science/cours_${matiere.value}/pages_accueil_${matiere.value}/${niveau.value}.php`;
//     window.location.href = url;
// }


</script>