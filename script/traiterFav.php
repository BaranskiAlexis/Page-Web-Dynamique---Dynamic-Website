<?php
    session_start(); //On continue la session
    if (isset($_POST['favSelectionne'])) { //S'il y a un cocktail selectionné
        if (isset($_SESSION['favoris'][$_POST['favSelectionne']])) { //0n verifie s'il fait partie des favoris
            unset($_SESSION['favoris'][$_POST['favSelectionne']]); //Si c'est le cas, on retire de la session
            if (isset($_SESSION['user'])) {
                $json = file_get_contents("../data/utilisateurs.json"); //Ainsi que de la liste des favoris de l'utilisateur du fichier json si l'utilisateur est connecté à un compte (avec extraction et décodage du JSON)
                $json = json_decode($json, true);
                unset($json[$_SESSION['user']]['favoris'][$_POST['favSelectionne']]);
                file_put_contents("../data/utilisateurs.json", json_encode($json, JSON_PRETTY_PRINT));
            }
        }
        else {
            $_SESSION['favoris'][$_POST['favSelectionne']] = $_POST['favSelectionne']; //Sinon, on le rajoute dans la session
            if (isset($_SESSION['user'])) {
                $json = file_get_contents("../data/utilisateurs.json"); //Et si l'utilisateur est connecté, on le rajoute à la liste de favoris stockée dans le JSON
                $json = json_decode($json, true);
                $json[$_SESSION['user']]['favoris'][$_POST['favSelectionne']] = $_POST['favSelectionne'];
                file_put_contents("../data/utilisateurs.json", json_encode($json, JSON_PRETTY_PRINT));
            }
        }
    }
?>
