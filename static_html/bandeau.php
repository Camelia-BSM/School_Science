<?php
session_start();

$matiere = $_SESSION["matiere"] ;
$niveau = $_SESSION["niveau"];
// echo $matiere;
// echo $niveau;

function affichage_niveau() {
    if($_SESSION["niveau"] == 'terminal') {
        echo '<option value="terminal">Terminal</option>';
        echo '<option value="premiere">Premiere</option>';
        echo '<option value="seconde">Seconde</option>';
        echo '<option value="3eme">3eme</option>';
        echo '<option value="4eme">4eme</option>';
        echo '<option value="5eme">5eme</option>';
        echo '<option value="6eme">6eme</option>';
    }
    
    if($_SESSION["niveau"] == 'premiere') {
        echo '<option value="premiere">Premiere</option>';
        echo '<option value="terminal">Terminal</option>';
        echo '<option value="seconde">Seconde</option>';
        echo '<option value="3eme">3eme</option>';
        echo '<option value="4eme">4eme</option>';
        echo '<option value="5eme">5eme</option>';
        echo '<option value="6eme">6eme</option>';
    }

    if($_SESSION["niveau"] == 'seconde') {
        echo '<option value="seconde">Seconde</option>';
        echo '<option value="premiere">Premiere</option>';
        echo '<option value="terminal">Terminal</option>';
        echo '<option value="3eme">3eme</option>';
        echo '<option value="4eme">4eme</option>';
        echo '<option value="5eme">5eme</option>';
        echo '<option value="6eme">6eme</option>';
    }

    if($_SESSION["niveau"] == '3eme') {
        echo '<option value="3eme">3eme</option>';
        echo '<option value="4eme">4eme</option>';
        echo '<option value="5eme">5eme</option>';
        echo '<option value="6eme">6eme</option>';
        echo '<option value="seconde">Seconde</option>';
        echo '<option value="premiere">Premiere</option>';
        echo '<option value="terminal">Terminal</option>';
    }

    if($_SESSION["niveau"] == '4eme') {
        echo '<option value="4eme">4eme</option>';
        echo '<option value="3eme">3eme</option>';
        echo '<option value="5eme">5eme</option>';
        echo '<option value="6eme">6eme</option>';
        echo '<option value="seconde">Seconde</option>';
        echo '<option value="premiere">Premiere</option>';
        echo '<option value="terminal">Terminal</option>';
    }

    if($_SESSION["niveau"] == '5eme') {
        echo '<option value="5eme">5eme</option>';
        echo '<option value="6eme">6eme</option>';
        echo '<option value="4eme">4eme</option>';
        echo '<option value="3eme">3eme</option>';
        echo '<option value="seconde">Seconde</option>';
        echo '<option value="premiere">Premiere</option>';
        echo '<option value="terminal">Terminal</option>';
    }

    if($_SESSION["niveau"] == '6eme') {
        echo '<option value="6eme">6eme</option>';
        echo '<option value="5eme">5eme</option>';
        echo '<option value="4eme">4eme</option>';
        echo '<option value="3eme">3eme</option>';
        echo '<option value="seconde">Seconde</option>';
        echo '<option value="premiere">Premiere</option>';
        echo '<option value="terminal">Terminal</option>';
    }

}

function affichage_matiere() {
    if($_SESSION["matiere"] == 'math') {
        echo'<option value="math">Mathématique</option>';
        echo'<option value="physique">Physique</option>';
    }

    if($_SESSION["matiere"] == 'physique') {
        echo'<option value="physique">Physique</option>';
        echo'<option value="math">Mathématique</option>';
    }
}

?>

<div class="bandeau">
    <div class="niveau" >
         
        <form action="/School_Science/traitement/page_accueil.php" method="post" name="niveau">
        <select name="choix_niveau" id="niveau" onchange="this.form.submit()">
            <?php
            affichage_niveau()
            ?>
        </select>
        
        </form>
    
    </div>
    

    <div class="matiere">
         
        <form action="/School_Science/traitement/page_accueil.php" method="post" name="matiere">
        <select name="choix_matiere" id="matiere" onchange="this.form.submit()">
            <?php
            affichage_matiere()
            ?>
            
        </select>
    
        </form>
   
    </div>
    <!-- <script src="../../javascript/bandeau.js"></script> -->
</div>





