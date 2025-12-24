<?php
    require_once("../data/Donnees.inc.php");
    if (isset($_POST['cocktailSelectionne'])) { //Si un cocktail a été selectionné
        $RecetteSelectionne = null;
        foreach ($Recettes as $Recette) {
            if ($Recette['titre'] == $_POST['cocktailSelectionne']) { //On recherche le cocktail parmi la liste des cocktails des données
                $RecetteSelectionne = $Recette;
                break;
            }
        }
        $ingredients = explode("|", $RecetteSelectionne['ingredients']); //Afin de pouvoir en extraire la liste détaillée des ingrédients et la préparation du cocktail
        $ingredientsPourJS = "var ingredients = ["; //Et de les envoyer sous des variables JS au code ayant provoqué la requête AJAX
        for ($i = 0; $i < count($ingredients) - 1; $i++) {
            $ingredientsPourJS = $ingredientsPourJS.'"'.$ingredients[$i].'"'.',';
        }
        $ingredientsPourJS = $ingredientsPourJS.'"'.$ingredients[$i].'"'."];";
        echo $ingredientsPourJS;
        echo 'var preparation = '.'"'.$RecetteSelectionne['preparation'].'"';
    }
?>