<?php
    require_once("./data/Donnees.inc.php");

    if (!isset($_SESSION['navigation'])) { //Si la session navigation n'a pas été créé alors
        $_SESSION['navigation'] = true; //On la crée et met à true
        $_SESSION['ariane'] = array(); //On crée le fil d'ariane dans la session
        $_SESSION['ariane'][0] = "Aliment"; //Dont le premier élément obligatoirement est "Aliment"
        $_SESSION['favoris'] = array(); //Et on crée un tableau de favoris dans la session
    }

    if (isset($_GET['navigation'])) {
        $_SESSION['navigation'] = true; //Si un paramètre navigation est passé dans l'url, alors la valeur de navigation dans la session passe à true
    }

    $alimentRecu = $_GET['aliment'] ?? null; //Si un paramètre aliment est saisi dans l'url, on récupère sa valeur

    if (isset($_GET['favori']) || isset($_POST['recherche'])) { //Si jamais il y a un paramètre favori ou recherche passé par la méthode get ou post alors
        $alimentRecu = null; //AlimentRecu devient null
        $_SESSION['navigation'] = false; //Navigation devient faux
        $_SESSION['ariane'] = array(); //Et le fil d'Ariane est réinitialisé
        $_SESSION['ariane'][0] = "Aliment";
    }
    //Cela permet si jamais on a plusieurs paramètres, comme "navigation" et "favori" à la fois (pouvant être rajouté manuellement par l'utilisateur) d'éviter les conflits et les bugs au niveau de la sous-page et de ce qui doit être ajouté

    $recettesAffichees = array(); //On initialise la liste des recherches

    //passage d'un nom type Pina Colada avec des accents en pina_colada.jpg
    function getNomImage($titre): string {
        $titreSansAccent = iconv('UTF-8', 'ASCII//TRANSLIT', $titre);
        $titreLower = strtolower($titreSansAccent);
        $titreUc = ucfirst($titreLower);
        $nomFichier = str_replace(' ', '_', $titreUc);
        return $nomFichier . '.jpg';
    }

    //Partie fil Arianne

    //récupère les sous ingrédient d'un aliment avec une pile
    function getSousIngredients($nomAliment, $hierarchie): array {
        $resultat = array($nomAliment);
        $pile = array($nomAliment);
        while (!empty($pile)) {
            $elementCourant = array_pop($pile);
            if (isset($hierarchie[$elementCourant]['sous-categorie'])) {
                foreach ($hierarchie[$elementCourant]['sous-categorie'] as $sousCat) {
                    $resultat[] = $sousCat;
                    $pile[] = $sousCat;
                }
            }
        }
        return array_unique($resultat);
    }

    //navigation classique = sauvegarde
    if ($alimentRecu !== null) {
        if (isset($Hierarchie[end($_SESSION['ariane'])]['sous-categorie']) && in_array($alimentRecu, $Hierarchie[end($_SESSION['ariane'])]['sous-categorie'])) {
            $_SESSION['ariane'][count($_SESSION['ariane'])] = $alimentRecu;
        }
        else {
            $key = array_search($alimentRecu, $_SESSION['ariane']);
            if ($key !== false) {
                $j = count($_SESSION['ariane']);
                for ($i = $key + 1; $i < $j; $i++) {
                    unset($_SESSION['ariane'][$i]);
                }
            }
        }
    }

    //Si nous sommes sur la page navigation, alors nous cherchons l'ensemble des cocktails qui satisfait le dernier élément de la fil d'Ariane afin de les afficher sur le page
    if ($_SESSION['navigation']) {
        $sousCategories = $Hierarchie[end($_SESSION['ariane'])]['sous-categorie'] ?? array();
        $ingredientsRecherches = getSousIngredients(end($_SESSION['ariane']), $Hierarchie);
        foreach ($Recettes as $recette) {
            $intersection = array_intersect($recette['index'], $ingredientsRecherches);
            if (!empty($intersection)) {
                $recettesAffichees[] = $recette;
            }
        }
    }

    //Partie favori

    $recettesConservees = array();
    if (isset($_GET['favori'])) { //Si le paramètre favori est passé dans l'URL, alors
        foreach ($Recettes as $recette) { //On collecte toutes les recettes faisant partie des favoris de la session
            if (isset($_SESSION['favoris'][$recette['titre']])) {
                $recettesAffichees[] = $recette; //Elles feront parties des recettes affichées
            }
        }
    }

    //Partie Recherche

    //Parse une string de recherche de forme "Jus" -Pomme etc et analyse les mots a partir du pregmatch_all pour les trié selon les signes ,
    //le 1 est le signe + ou - , le 2 eme est le mot si pas de guillemet a été utilisé , et le 3 eme est le mot si guillemet a été utilisé
    //On comptare les valeurs de 2 et 3 ensuite pour eviter de mettre des mots vides dans le tableau
    function ParseRequest($chaine){
        $chaine = trim($chaine);
        if(substr_count($chaine,'"') % 2 !== 0 ){
            return "error : nombre de \" impair";
        }
        $resultat = array();
        if(preg_match_all('/([+-]?)(?:"([^"]+)"|([^\s]+))/',$chaine,$out,PREG_SET_ORDER)){
            foreach($out as $matches){
                //en gros , la on a 3 instances de matches , la 1 2 et 3 , la 1 c'est le signe + ou - , la 2 c'est le mot si pas de guillemet , la 3 c'est le mot si , guillement
                $signe = $matches[1];
                $mot = !empty($matches[2]) ? $matches[2] : $matches[3];
                $mot = trim($mot);
                if ($mot !== '') {
                    $resultat[] = array('signe' => $signe, 'mot' => $mot);
                }
            }
        }
        return $resultat;
    }

    //Classer les ingredients en fonction des signes + ou -
    //On va parcourir le tableau de parsedRequest et on va mettre les ingredients dans le tableau correspondant
    //souhaites ou non_souhaites ou inconnus
    //Inconnu si les ingrédients ne sont pas dans la hierarchie (donc dans DATA)

    function classerIngredients($parsedRequest, $hierarchie): array {
        $resultat = array('souhaites' => array(),'non_souhaites' => array(),'inconnus' => array());
        foreach ($parsedRequest as $item) {
            $mot = $item['mot'];
            $signe = $item['signe'];
            if (array_key_exists($mot, $hierarchie)) {
                if ($signe == '-') {
                    $resultat['non_souhaites'][] = $mot;
                } else {
                    $resultat['souhaites'][] = $mot;
                }
            } else {
                $resultat['inconnus'][] = $mot;
            }
        }
        return $resultat;
    }

    //Calculer le score d'une recette
    //On va parcourir le tableau de souhaites et non_souhaites
    //Pour chaque ingredient on va compter le nombre de sous ingredients qui respectent le souhait , ainsi que les ingrédients qui respecte les non souhaité
    //ensuite une fois qu'on a la valeur totale des critères satisfait , on va faire un pourcentage par rapport a la valeur de tout les critères

    function calculerScoreRecette($recetteIndex, $souhaites, $nonSouhaites, $hierarchie) {
        $nbCriteresSatisfaits = 0;
        $totalCriteres = count($souhaites) + count($nonSouhaites);
        if ($totalCriteres == 0) return 0;
        foreach ($souhaites as $aliment) {
            $sousIngredients = getSousIngredients($aliment, $hierarchie);
            //si intersection non vide dans ce cas l'ingredient existe
            if (!empty(array_intersect($recetteIndex, $sousIngredients))) {
                $nbCriteresSatisfaits++;
            }
        }
        foreach ($nonSouhaites as $aliment) {
            $sousIngredients = getSousIngredients($aliment, $hierarchie);
            if (empty(array_intersect($recetteIndex, $sousIngredients))) {
                $nbCriteresSatisfaits++;
            }
        }
        return ($nbCriteresSatisfaits / $totalCriteres) * 100;
        //calcul en pourcentage du score parce que le plus intuitif
    }

    //recherche classique de recette qui exclu les scores inférieur a 0
    //tri de l'array en fonction de l'ordre décroissant

    function rechercherRecettes($recettes, $souhaites, $nonSouhaites, $hierarchie): array {
        $resultats = array();
        foreach ($recettes as $recette) {
            $score = calculerScoreRecette($recette['index'], $souhaites, $nonSouhaites, $hierarchie);
            if ($score > 0) {
                $recette['score'] = $score;
                $resultats[] = $recette;
            }
        }
        //tri de l'array en fonction de l'ordre décroissant
        uasort($resultats, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        return $resultats;
    }

    //Bloc de code qui permet de réagir à la requête de recherche
    //gestion des ereurs avec is_string car fonction ParseRequest renvoie une string en cas d'erreur
    //si pas d'erreur on classe et on met dans resultatsRecherche le résultat de notre recherche , dernière verification si il existe des recherches avec les criteres


    if (isset($_POST['recherche'])) {
        $resultatsRecherche = array();
        $chaineRecherche = $_POST['recherche'];
        $parsed = ParseRequest($chaineRecherche);
        if (is_string($parsed)) {
            //vu que je renvoie un string en erreur j'ai fait ça , mais en vrai je peux renvoyer un array avec une clé "erreur" mais pour l'instant osef ça marche
            $resultatsRecherche['erreur'] = "Problème de syntaxe dans votre requête : nombre impair de double-quotes";
        } else {
            $classement = classerIngredients($parsed, $Hierarchie);
            $resultatsRecherche = array_merge($resultatsRecherche, $classement);
            if (empty($classement['souhaites']) && empty($classement['non_souhaites'])) {
                $resultatsRecherche['erreur_globale'] = "Problème dans votre requête : recherche impossible";
                $recettesAffichees = array();
            } else {
                $recettesAffichees = rechercherRecettes($Recettes, $classement['souhaites'], $classement['non_souhaites'], $Hierarchie);
            }
        }
    }
?>