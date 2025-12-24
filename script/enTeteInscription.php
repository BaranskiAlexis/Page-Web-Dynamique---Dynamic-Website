<?php
    if (isset($_SESSION['user'])) { //Si jamais l'utilisateur est connecté, on force celui-ci à revenir à l'accueil
        header("Location: index.php");
        exit;
    }

    if (isset($_POST['submitInscription'])) { //Lors de la soumission du formulaire
        $erreurs = array();

        //On récolte les données
        $loginInscription = trim($_POST["loginInscription"]);
        $mdpInscription = $_POST["passwordInscription"];
        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $sexe = $_POST["sexe"] ?? "";
        $date = $_POST["date"] ?? "";

        //On vérifie si login n'est pas vide ainsi et que contient bien que des lettres et des chiffres, ainsi le fait que le login n'existe pas déjà dans le JSON
        if ($loginInscription == "") {
            $erreurs["login"] = "Login obligatoire";
        }
        elseif (!preg_match("/^[A-Za-z0-9]+$/", $loginInscription)) {
            $erreurs["login"] = "Login invalide (lettres non accentuées et chiffres uniquement)";
        }
        else {
            $json = file_get_contents("./data/utilisateurs.json");
            $json = json_decode($json, true);
            if (isset($json[$loginInscription])) {
                $erreurs["login"] = "Login déjà utilisé par un autre utilisateur";
            }
        }

        //On vérifie si le mot de passe n'est pas vide
        if ($mdpInscription == "") {
            $erreurs["motDePasse"] = "Mot de passe obligatoire";
        }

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
        //Si jamais il n'y a pas d'erreurs, alors on stocke l'ensemble des données dans un tableau nommé par rapport au login, et on met ce tableau dans le JSON
        if (!$erreurs) {
            $json = file_get_contents("./data/utilisateurs.json");
            $json = json_decode($json, true);
            $json[$loginInscription]  = [
                'login'          => $loginInscription,
                'password'       => password_hash($mdpInscription, PASSWORD_DEFAULT),
                'nom'            => $nom,
                'prenom'         => $prenom,
                'sexe'           => $sexe,
                'dateNaissance'  => $date,
                'favoris'        => array()
            ];
            file_put_contents("./data/utilisateurs.json", json_encode($json, JSON_PRETTY_PRINT));

            //On rajoute une variable user avec comme valeur le login
            $_SESSION['user'] = $loginInscription;

            //On reset le tableau des favoris
            if (isset($_SESSION['favoris'])) {
                $_SESSION['favoris'] = array();
            }

            //Et on redirige l'utilisateur vers son profil
            header("Location: index.php?p=profil");
            exit;
        }
    }
?>
