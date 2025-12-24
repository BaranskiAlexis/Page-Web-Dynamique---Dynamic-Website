<?php
    if (!$_SESSION['user']) { //Si jamais l'utilisateur n'est pas connecté, on force celui-ci à revenir à l'accueil
        header("Location: index.php");
        exit;
    }

    if (isset($_POST['submitInscription'])) { //Lors de la soumission du formulaire
        $erreurs = [];

        //On récolte les données
        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $sexe = $_POST["sexe"] ?? "";
        $date = $_POST["date"] ?? "";
        $regex = "/^\p{L}+(?:[ ]+\p{L}+|[-']\p{L}+)*$/u";

        //On vérifie si le nom respecte bien le regex, et si c'est le cas, on met seulement le premier caractère en majuscule et le reste en minuscule
        if ($nom != "") {
            if (!preg_match($regex, $nom)){
                $erreurs["nom"] = "Nom invalide";
            }
        }
        $nom = ucfirst(strtolower($nom));

        //On vérifie si le prénom respecte bien le regex, et si c'est le cas, on met seulement le premier caractère en majuscule et le reste en minuscule
        if ($prenom != "") {
            if (!preg_match($regex, $prenom)) {
                $erreurs["prenom"] = "Prenom invalide";
            }
        }
        $prenom = ucfirst(strtolower($prenom));

        //On vérifie si le sexe est bien H ou F
        if ($sexe != "") {
            if ($sexe != "H" && $sexe != "F") {
                $erreurs["sexe"] = "Sexe invalide";
            }
        }

        //On vérifie si la date n'est pas vide, qu'il contient bien un jour, un mois et une année, que la date donnée est cohérente, et que l'utilisateur n'ait pas 18 ans
        if ($date != "") {
            $morceaux = explode("-", $date);
            if (count($morceaux) != 3) {
                $erreurs["date"] = "Date invalide";
            }
            else {
                $a = (int)$morceaux[0];
                $m = (int)$morceaux[1];
                $j = (int)$morceaux[2];

                if (!checkdate($m, $j, $a)) {
                    $erreurs["date"] = "Date invalide";
                }
                else {
                    $naissance = strtotime($date);
                    $minimum = strtotime("-18 years");

                    if ($naissance > $minimum) {
                        $erreurs["date"] = "Vous devez avoir au moins 18 ans";
                    }
                }
            }
        }

        //Si jamais il n'y a pas d'erreurs, alors on modifie les valeurs du tableau json lié à l'utilisateur connecté
        if (empty($erreurs)) {
            $json = file_get_contents("./data/utilisateurs.json");
            $json = json_decode($json, true);
            $json[$_SESSION['user']]['nom'] = $nom;
            $json[$_SESSION['user']]['prenom'] = $prenom;
            $json[$_SESSION['user']]['sexe'] = $sexe;
            $json[$_SESSION['user']]['dateNaissance'] = $date;
            file_put_contents("./data/utilisateurs.json", json_encode($json, JSON_PRETTY_PRINT));
        }
    }

    $json = file_get_contents("./data/utilisateurs.json");
    $json = json_decode($json, true);
?>