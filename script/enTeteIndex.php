<?php
    session_start(); //Démarre une session

    if (!isset($_GET['p'])) { //Si on a aucun paramètre dans l'url, on le rajoute artificiellement avec comme valeur accueil
        $_GET['p'] = 'accueil';
    }

    if (isset($_POST['submit'])) { //Lorsqu'on soumet le formulaire de connexion
        $json = file_get_contents("./data/utilisateurs.json"); //On prélève l'ensemble des données stockées dans le JSON
        $json = json_decode($json, true); //On le décode
        if (isset($json[$_POST['login']]) && password_verify($_POST['password'], $json[$_POST['login']]['password'])) { //Si le login saisi existe et que le mot de passe correspond au hash stocké lié
            $_SESSION['user'] = $_POST['login']; //Alors on applique le login à la session
            $_SESSION['favoris'] = $json[$_POST['login']]['favoris']; //Et on récolte la liste des favoris associée au login et on le rajoute à la session
        }
    }
?>